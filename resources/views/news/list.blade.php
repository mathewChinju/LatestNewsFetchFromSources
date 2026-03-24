<!-- News List Component -->
<div class="news-list">
    @forelse($articles as $article)
        <div class="news-item" style="border-bottom: 1px solid #e5e7eb; padding: 20px 0;">
            <div class="news-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                <div class="news-source-info">
                    <span class="source-badge" style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 16px; font-size: 12px; font-weight: 600;">
                        {{ $article->source->name }}
                    </span>
                    <span class="news-time" style="color: #6b7280; font-size: 13px; margin-left: 12px;">
                        {{ $article->published_at->format('M j, Y g:i A') }}
                    </span>
                </div>
                <a href="{{ $article->link }}" target="_blank" class="external-link" style="color: #3b82f6; text-decoration: none;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </a>
            </div>
            
            <h3 class="news-title" style="margin: 0 0 12px 0; font-size: 18px; font-weight: 600; line-height: 1.4;">
                <a href="{{ $article->link }}" target="_blank" style="color: #111827; text-decoration: none;">
                    {{ $article->title }}
                </a>
            </h3>
            
            <p class="news-summary" style="margin: 0; color: #4b5563; line-height: 1.6; font-size: 14px;">
                {{ $article->summary }}
            </p>
        </div>
    @empty
        <div class="news-empty" style="text-align: center; padding: 60px 20px; color: #6b7280;">
            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 16px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
            <h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 500;">No articles found</h3>
            <p style="margin: 0; font-size: 14px;">
                @if(request('search'))
                    No articles match your search criteria.
                @else
                    No articles available. Try adding some news sources or running the sync command.
                @endif
            </p>
        </div>
    @endforelse
</div>

<style>
.news-item:hover .news-title a {
    color: #3b82f6;
}
.external-link:hover {
    color: #1d4ed8;
}
</style>
