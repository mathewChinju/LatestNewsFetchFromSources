<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Source;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class NewsApiController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Get latest news articles with optional filtering
     */
    public function latestNews(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);
        $sourceId = $request->get('source_id');
        $search = $request->get('search');

        $query = Article::with('source')
            ->latest('published_at');

        if ($sourceId) {
            $query->where('source_id', $sourceId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        $articles = $query->take($limit)->get();

        return response()->json([
            'success' => true,
            'data' => $articles,
            'count' => $articles->count(),
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Get news statistics
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total_sources' => Source::count(),
            'active_sources' => Source::active()->count(),
            'total_articles' => Article::count(),
            'latest_article' => Article::latest('published_at')->first()?->published_at,
            'articles_today' => Article::whereDate('published_at', today())->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Get all sources
     */
    public function sources(): JsonResponse
    {
        $sources = Source::withCount('articles')->get();

        return response()->json([
            'success' => true,
            'data' => $sources,
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Add new source
     */
    public function addSource(Request $request): JsonResponse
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

        return response()->json([
            'success' => true,
            'data' => $source,
            'message' => 'Source added successfully'
        ]);
    }

    /**
     * Sync news from a specific source
     */
    public function syncSource(Request $request, Source $source): JsonResponse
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

            return response()->json([
                'success' => true,
                'message' => "Sync completed. {$createdCount} new articles added.",
                'articles_found' => count($articles),
                'articles_created' => $createdCount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get news widget HTML (for easy embedding)
     */
    public function widget(Request $request): View
    {
        $limit = $request->get('limit', 5);
        $sourceId = $request->get('source_id');

        $articles = Article::with('source')
            ->when($sourceId, function ($query, $sourceId) {
                return $query->where('source_id', $sourceId);
            })
            ->latest('published_at')
            ->take($limit)
            ->get();

        return view('news.widget', compact('articles'));
    }

    /**
     * Clean up old articles (older than 24 hours)
     */
    public function cleanup(): JsonResponse
    {
        $deletedCount = Article::where('created_at', '<', now()->subHours(24))->delete();

        return response()->json([
            'success' => true,
            'message' => "Cleanup completed. {$deletedCount} old articles removed.",
            'deleted_count' => $deletedCount
        ]);
    }
}
