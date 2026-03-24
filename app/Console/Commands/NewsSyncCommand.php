<?php

namespace App\Console\Commands;

use App\Models\Source;
use App\Services\AIService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class NewsSyncCommand extends Command
{
    protected $signature = 'news:sync {--source-id= : Sync specific source ID}';
    protected $description = 'Sync news articles from all active sources or specific source';

    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        parent::__construct();
        $this->aiService = app(AIService::class);
    }

    public function handle(): int
    {
        $this->info('Starting news synchronization...');

        $sourceId = $this->option('source-id');
        
        if ($sourceId) {
            $sources = Source::where('id', $sourceId)->get();
            if ($sources->isEmpty()) {
                $this->error("Source with ID {$sourceId} not found.");
                return 1;
            }
        } else {
            $sources = Source::active()->get();
        }

        $totalArticles = 0;
        $totalCreated = 0;
        $errors = [];

        foreach ($sources as $source) {
            $this->line("Processing: {$source->name}");
            
            try {
                $articles = $this->aiService->getNewsFromUrl($source->url);
                $createdCount = 0;

                foreach ($articles as $articleData) {
                    $existingArticle = \App\Models\Article::where('source_id', $source->id)
                        ->where('link', $articleData['link'])
                        ->first();

                    if (!$existingArticle) {
                        \App\Models\Article::create([
                            'source_id' => $source->id,
                            'title' => $articleData['title'],
                            'link' => $articleData['link'],
                            'summary' => $articleData['summary'],
                            'published_at' => now(),
                        ]);
                        $createdCount++;
                    }
                }

                $totalArticles += count($articles);
                $totalCreated += $createdCount;

                $this->info("✓ {$source->name}: " . count($articles) . " articles found, {$createdCount} new");

            } catch (\Exception $e) {
                $error = "✗ {$source->name}: " . $e->getMessage();
                $this->error($error);
                $errors[] = $error;
                Log::error("News sync failed for source {$source->name}", [
                    'source_id' => $source->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->newLine();
        $this->info('=== Sync Summary ===');
        $this->info("Total sources processed: " . $sources->count());
        $this->info("Total articles found: {$totalArticles}");
        $this->info("Total new articles created: {$totalCreated}");

        if (!empty($errors)) {
            $this->newLine();
            $this->error('Errors encountered:');
            foreach ($errors as $error) {
                $this->error($error);
            }
        }

        $this->info('News synchronization completed!');
        return 0;
    }
}
