<?php

namespace App\Http\Controllers;

use App\Models\Source;
use App\Models\Article;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SourceManagementController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Display sources management page
     */
    public function index(): View
    {
        $sources = Source::withCount('articles')->latest()->get();
        
        return view('news.sources.index', compact('sources'));
    }

    /**
     * Show form to create new source
     */
    public function create(): View
    {
        return view('news.sources.create');
    }

    /**
     * Store new source
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|unique:sources',
            'is_active' => 'boolean'
        ]);

        $source = Source::create([
            'name' => $request->name,
            'url' => $request->url,
            'is_active' => $request->get('is_active', true)
        ]);

        return redirect()->route('news.sources.index')
            ->with('success', "Source '{$source->name}' added successfully!");
    }

    /**
     * Show form to edit source
     */
    public function edit(Source $source): View
    {
        return view('news.sources.edit', compact('source'));
    }

    /**
     * Update source
     */
    public function update(Request $request, Source $source)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|unique:sources,url,' . $source->id,
            'is_active' => 'boolean'
        ]);

        $source->update([
            'name' => $request->name,
            'url' => $request->url,
            'is_active' => $request->get('is_active', $source->is_active)
        ]);

        return redirect()->route('news.sources.index')
            ->with('success', "Source '{$source->name}' updated successfully!");
    }

    /**
     * Delete source
     */
    public function destroy(Source $source)
    {
        $articleCount = $source->articles()->count();
        $sourceName = $source->name;
        
        $source->delete();

        return redirect()->route('news.sources.index')
            ->with('success', "Source '{$sourceName}' deleted along with {$articleCount} articles!");
    }

    /**
     * Toggle source active status
     */
    public function toggle(Source $source)
    {
        $source->update(['is_active' => !$source->is_active]);
        
        $status = $source->is_active ? 'activated' : 'deactivated';
        
        return redirect()->route('news.sources.index')
            ->with('success', "Source '{$source->name}' {$status}!");
    }

    /**
     * Sync news from specific source
     */
    public function sync(Source $source)
    {
        try {
            $articles = $this->aiService->getNewsFromUrl($source->url);
            
            $createdCount = 0;
            foreach ($articles as $articleData) {
                $existingArticle = Article::where('source_id', $source->id)
                    ->where('link', $articleData['link'])
                    ->first();

                if (!$existingArticle) {
                    Article::create([
                        'source_id' => $source->id,
                        'title' => $articleData['title'],
                        'link' => $articleData['link'],
                        'summary' => $articleData['summary'],
                        'published_at' => now(),
                    ]);
                    $createdCount++;
                }
            }

            return redirect()->route('news.sources.index')
                ->with('success', "Sync completed for '{$source->name}'. {$createdCount} new articles added.");

        } catch (\Exception $e) {
            return redirect()->route('news.sources.index')
                ->with('error', "Sync failed for '{$source->name}': " . $e->getMessage());
        }
    }
}
