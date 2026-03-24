/**
 * News Widget JavaScript SDK
 * Easy integration for displaying latest news in any website
 */

class NewsWidget {
    constructor(options = {}) {
        this.apiUrl = options.apiUrl || '/api';
        this.limit = options.limit || 5;
        this.sourceId = options.sourceId || null;
        this.autoRefresh = options.autoRefresh || false;
        this.refreshInterval = options.refreshInterval || 300000; // 5 minutes
        this.containerId = options.containerId || 'news-widget';
        this.theme = options.theme || 'default';
        
        this.init();
    }

    init() {
        this.container = document.getElementById(this.containerId);
        if (!this.container) {
            console.error(`News Widget: Container with ID '${this.containerId}' not found`);
            return;
        }

        this.loadNews();
        
        if (this.autoRefresh) {
            this.startAutoRefresh();
        }
    }

    async loadNews() {
        try {
            this.showLoading();
            
            const params = new URLSearchParams({
                limit: this.limit,
                ...(this.sourceId && { source_id: this.sourceId })
            });

            const response = await fetch(`${this.apiUrl}/news/latest?${params}`);
            const data = await response.json();

            if (data.success) {
                this.renderNews(data.data);
            } else {
                this.showError('Failed to load news');
            }
        } catch (error) {
            console.error('News Widget Error:', error);
            this.showError('Network error while loading news');
        }
    }

    renderNews(articles) {
        if (!articles || articles.length === 0) {
            this.renderEmptyState();
            return;
        }

        const html = articles.map(article => this.createArticleHTML(article)).join('');
        this.container.innerHTML = `
            <div class="news-widget-${this.theme}">
                <div class="news-widget-header">
                    <h3>📰 Latest News</h3>
                    <span class="news-time">Updated ${new Date().toLocaleTimeString()}</span>
                </div>
                <div class="news-widget-content">
                    ${html}
                </div>
                <div class="news-widget-footer">
                    <a href="${this.apiUrl}/news/latest" target="_blank">View All Articles →</a>
                </div>
            </div>
        `;

        this.addStyles();
    }

    createArticleHTML(article) {
        const publishedTime = new Date(article.published_at).toLocaleString();
        const sourceName = article.source?.name || 'Unknown Source';
        
        return `
            <div class="news-item">
                <div class="news-meta">
                    <span class="news-source">${sourceName}</span>
                    <span class="news-time">${publishedTime}</span>
                </div>
                <h4 class="news-title">
                    <a href="${article.link}" target="_blank">${article.title}</a>
                </h4>
                <p class="news-summary">${this.truncateText(article.summary, 150)}</p>
            </div>
        `;
    }

    renderEmptyState() {
        this.container.innerHTML = `
            <div class="news-widget-${this.theme}">
                <div class="news-empty">
                    <div class="news-empty-icon">📰</div>
                    <h3>No articles available</h3>
                    <p>Check back later for updates.</p>
                </div>
            </div>
        `;
        this.addStyles();
    }

    showLoading() {
        this.container.innerHTML = `
            <div class="news-widget-${this.theme}">
                <div class="news-loading">
                    <div class="spinner"></div>
                    <p>Loading news...</p>
                </div>
            </div>
        `;
        this.addStyles();
    }

    showError(message) {
        this.container.innerHTML = `
            <div class="news-widget-${this.theme}">
                <div class="news-error">
                    <div class="news-error-icon">⚠️</div>
                    <h3>Error</h3>
                    <p>${message}</p>
                    <button onclick="window.location.reload()">Retry</button>
                </div>
            </div>
        `;
        this.addStyles();
    }

    addStyles() {
        if (document.getElementById('news-widget-styles')) {
            return; // Styles already added
        }

        const styles = `
            .news-widget-default, .news-widget-compact, .news-widget-minimal {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                max-width: 600px;
                margin: 0 auto;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }
            
            .news-widget-default {
                background: white;
                border: 1px solid #e5e7eb;
            }
            
            .news-widget-compact {
                background: #f9fafb;
                border: 1px solid #d1d5db;
            }
            
            .news-widget-minimal {
                background: transparent;
                border: none;
                box-shadow: none;
            }
            
            .news-widget-header {
                padding: 15px 20px;
                border-bottom: 1px solid #e5e7eb;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .news-widget-header h3 {
                margin: 0;
                font-size: 18px;
                font-weight: 600;
                color: #111827;
            }
            
            .news-time {
                font-size: 12px;
                color: #6b7280;
            }
            
            .news-item {
                padding: 15px 20px;
                border-bottom: 1px solid #f3f4f6;
            }
            
            .news-item:last-child {
                border-bottom: none;
            }
            
            .news-meta {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 8px;
            }
            
            .news-source {
                background: #dbeafe;
                color: #1e40af;
                padding: 2px 8px;
                border-radius: 12px;
                font-size: 11px;
                font-weight: 600;
            }
            
            .news-title {
                margin: 0 0 8px 0;
                font-size: 16px;
                font-weight: 600;
                line-height: 1.4;
            }
            
            .news-title a {
                color: #111827;
                text-decoration: none;
            }
            
            .news-title a:hover {
                color: #3b82f6;
            }
            
            .news-summary {
                margin: 0;
                color: #6b7280;
                font-size: 14px;
                line-height: 1.5;
            }
            
            .news-widget-footer {
                padding: 12px 20px;
                background: #f9fafb;
                text-align: center;
                border-top: 1px solid #e5e7eb;
            }
            
            .news-widget-footer a {
                color: #3b82f6;
                text-decoration: none;
                font-size: 14px;
                font-weight: 500;
            }
            
            .news-widget-footer a:hover {
                text-decoration: underline;
            }
            
            .news-empty, .news-loading, .news-error {
                padding: 40px 20px;
                text-align: center;
                color: #6b7280;
            }
            
            .news-empty-icon, .news-error-icon {
                font-size: 48px;
                margin-bottom: 16px;
            }
            
            .news-empty h3, .news-error h3 {
                margin: 0 0 8px 0;
                font-size: 18px;
                font-weight: 500;
            }
            
            .news-empty p, .news-error p, .news-loading p {
                margin: 0;
                font-size: 14px;
            }
            
            .news-error button {
                margin-top: 12px;
                padding: 8px 16px;
                background: #3b82f6;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 14px;
            }
            
            .news-error button:hover {
                background: #2563eb;
            }
            
            .spinner {
                width: 24px;
                height: 24px;
                border: 2px solid #e5e7eb;
                border-top: 2px solid #3b82f6;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 0 auto 12px;
            }
            
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            @media (max-width: 640px) {
                .news-widget-default, .news-widget-compact, .news-widget-minimal {
                    margin: 0 10px;
                }
                
                .news-item {
                    padding: 12px 15px;
                }
                
                .news-widget-header {
                    padding: 12px 15px;
                }
            }
        `;

        const styleElement = document.createElement('style');
        styleElement.id = 'news-widget-styles';
        styleElement.textContent = styles;
        document.head.appendChild(styleElement);
    }

    truncateText(text, maxLength) {
        if (text.length <= maxLength) return text;
        return text.substr(0, maxLength) + '...';
    }

    startAutoRefresh() {
        if (this.refreshTimer) {
            clearInterval(this.refreshTimer);
        }

        this.refreshTimer = setInterval(() => {
            this.loadNews();
        }, this.refreshInterval);
    }

    stopAutoRefresh() {
        if (this.refreshTimer) {
            clearInterval(this.refreshTimer);
            this.refreshTimer = null;
        }
    }

    destroy() {
        this.stopAutoRefresh();
        if (this.container) {
            this.container.innerHTML = '';
        }
    }
}

// Auto-initialize for data attributes
document.addEventListener('DOMContentLoaded', function() {
    const widgets = document.querySelectorAll('[data-news-widget]');
    
    widgets.forEach(element => {
        const options = {
            containerId: element.id || `news-widget-${Date.now()}`,
            apiUrl: element.dataset.apiUrl || '/api',
            limit: parseInt(element.dataset.limit) || 5,
            sourceId: element.dataset.sourceId || null,
            autoRefresh: element.dataset.autoRefresh === 'true',
            refreshInterval: parseInt(element.dataset.refreshInterval) || 300000,
            theme: element.dataset.theme || 'default'
        };
        
        // Set container ID if not present
        if (!element.id) {
            element.id = options.containerId;
        }
        
        new NewsWidget(options);
    });
});

// Global access
window.NewsWidget = NewsWidget;
