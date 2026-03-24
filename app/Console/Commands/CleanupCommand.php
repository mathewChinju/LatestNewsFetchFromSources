<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;

class CleanupCommand extends Command
{
    protected $signature = 'news:cleanup {--hours=24 : Delete articles older than specified hours}';
    protected $description = 'Clean up old articles from the database';

    public function handle(): int
    {
        $hours = $this->option('hours');
        
        $this->info("Cleaning up articles older than {$hours} hours...");

        $deletedCount = Article::where('created_at', '<', now()->subHours($hours))->delete();

        $this->info("✓ Deleted {$deletedCount} old articles");

        return 0;
    }
}
