<!-- News Widget - Embeddable Component -->
<div class="news-widget" style="max-width: 600px; margin: 0 auto; font-family: Arial, sans-serif;">
    <div class="news-widget-header" style="background: #f8f9fa; padding: 15px; border-radius: 8px 8px 0 0; border-bottom: 1px solid #dee2e6;">
        <h3 style="margin: 0; color: #495057; font-size: 18px;">📰 Latest News</h3>
        <p style="margin: 5px 0 0 0; color: #6c757d; font-size: 14px;">
            Updated {{ now()->format('M j, Y g:i A') }}
        </p>
    </div>
    
    <div class="news-widget-content" style="background: white; border: 1px solid #dee2e6; border-top: none;">
        @forelse($articles as $article)
            <div class="news-item" style="padding: 15px; border-bottom: 1px solid #f1f3f4;">
                <div class="news-source" style="margin-bottom: 8px;">
                    <span class="source-badge" style="background: #e3f2fd; color: #1976d2; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                        {{ $article->source->name }}
                    </span>
                    <span class="news-time" style="color: #6c757d; font-size: 12px; margin-left: 8px;">
                        {{ $article->published_at->diffForHumans() }}
                    </span>
                </div>
                
                <h4 class="news-title" style="margin: 0 0 8px 0; font-size: 16px; line-height: 1.4;">
                    <a href="{{ $article->link }}" target="_blank" style="color: #495057; text-decoration: none; font-weight: 600;">
                        {{ $article->title }}
                    </a>
                </h4>
                
                <p class="news-summary" style="margin: 0; color: #6c757d; font-size: 14px; line-height: 1.5;">
                    {{ Str::limit($article->summary, 150) }}
                </p>
            </div>
        @empty
            <div class="news-empty" style="padding: 30px; text-align: center; color: #6c757d;">
                <div style="font-size: 24px; margin-bottom: 10px;">📰</div>
                <p style="margin: 0;">No articles available at the moment.</p>
                <p style="margin: 5px 0 0 0; font-size: 14px;">Check back later for updates.</p>
            </div>
        @endforelse
    </div>
    
    <div class="news-widget-footer" style="background: #f8f9fa; padding: 10px 15px; border-radius: 0 0 8px 8px; border-top: 1px solid #dee2e6; text-align: center;">
        <a href="/news-feed" style="color: #007bff; text-decoration: none; font-size: 14px;">
            View All Articles →
        </a>
    </div>
</div>

<style>
.news-widget a:hover {
    text-decoration: underline !important;
}
.news-item:last-child {
    border-bottom: none !important;
}
</style>
