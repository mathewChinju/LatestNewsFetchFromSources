# News Integration Package

A Laravel package for integrating news display functionality into existing websites. Features AI-powered news extraction from RSS sources with customizable widgets and API endpoints.

## 🚀 Features

- **AI-Powered News Extraction**: Uses Google Gemini AI to extract articles from web sources
- **RESTful API**: Complete API for news management and display
- **Embeddable Widgets**: JavaScript widgets for easy website integration
- **Real-time Updates**: Auto-refresh and background synchronization
- **Source Management**: Add/remove news sources via API
- **Responsive Design**: Mobile-friendly components
- **Caching**: Built-in caching for performance
- **Rate Limiting**: API protection against abuse

## 📦 Installation

### 1. Package Setup

Copy the package files to your Laravel project:

```bash
# Copy all files to your project root
cp -r news-integration-package/* /path/to/your/laravel-project/
```

### 2. Dependencies

Install required packages:

```bash
composer require guzzlehttp/guzzle
```

### 3. Environment Configuration

Add to your `.env` file:

```env
# Gemini AI API Key (Required)
GEMINI_API_KEY=your_gemini_api_key_here

# News Integration Settings
NEWS_API_PREFIX=api/news
NEWS_CACHE_TTL=300
NEWS_SYNC_TIMEOUT=60
```

### 4. Database Setup

Run migrations:

```bash
php artisan migrate
```

### 5. Register Routes

Add to your `routes/api.php`:

```php
require base_path('routes/news-api.php');
```

Or copy the contents of `routes/api.php` to your existing API routes.

## 🎯 Quick Start

### 1. Add News Sources

```bash
php artisan news:sync --source-id=1
```

Or via API:

```bash
curl -X POST http://your-app.com/api/news/sources \
  -H "Content-Type: application/json" \
  -d '{"name": "Tech News", "url": "https://techcrunch.com/feed/"}'
```

### 2. Embed Widget

Add this HTML to any page:

```html
<div id="news-widget" data-news-widget data-limit="5"></div>
<script src="/js/news-widget.js"></script>
```

### 3. Use API

```javascript
// Fetch latest news
fetch('/api/news/latest?limit=10')
  .then(response => response.json())
  .then(data => console.log(data));
```

## 📡 API Endpoints

### News Articles
- `GET /api/news/latest` - Get latest articles
- `GET /api/news/stats` - Get statistics
- `GET /api/news/sources` - Get all sources

### Source Management
- `POST /api/news/sources` - Add new source
- `POST /api/news/sources/{id}/sync` - Sync specific source
- `DELETE /api/news/cleanup` - Clean old articles

### Widget
- `GET /api/news/widget` - Get embeddable widget HTML

## 🎨 Widget Options

### Data Attributes
```html
<div id="my-widget" 
     data-news-widget 
     data-api-url="/api" 
     data-limit="5" 
     data-source-id="1" 
     data-auto-refresh="true" 
     data-refresh-interval="300000"
     data-theme="default">
</div>
```

### JavaScript Options
```javascript
const widget = new NewsWidget({
    containerId: 'my-widget',
    apiUrl: '/api',
    limit: 5,
    sourceId: 1,
    autoRefresh: true,
    refreshInterval: 300000,
    theme: 'default' // default, compact, minimal
});
```

## 🛠️ Configuration

### Config File (`config/news.php`)

```php
return [
    'api' => [
        'prefix' => 'api/news',
        'middleware' => ['api', 'throttle:60,1'],
    ],
    'sync' => [
        'default_limit' => 5,
        'max_articles_per_source' => 10,
        'auto_cleanup_hours' => 24,
    ],
    'cache' => [
        'enabled' => true,
        'ttl' => 300,
    ],
    'widget' => [
        'default_limit' => 5,
        'max_limit' => 20,
        'auto_refresh' => false,
    ],
];
```

## 🔄 Background Tasks

### Manual Sync

```bash
# Sync all sources
php artisan news:sync

# Sync specific source
php artisan news:sync --source-id=1
```

### Cleanup

```bash
# Clean articles older than 24 hours
php artisan news:cleanup

# Custom cleanup period
php artisan news:cleanup --hours=48
```

### Schedule Tasks

Add to `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule): void
{
    $schedule->command('news:sync')->everyFiveMinutes();
    $schedule->command('news:cleanup')->hourly();
}
```

## 📱 Examples

### Basic Widget

```html
<!DOCTYPE html>
<html>
<head>
    <title>News Widget Demo</title>
</head>
<body>
    <h1>Latest News</h1>
    <div id="news-widget" data-news-widget></div>
    <script src="/js/news-widget.js"></script>
</body>
</html>
```

### Custom Integration

```javascript
class MyNewsApp {
    constructor() {
        this.apiUrl = '/api/news';
        this.init();
    }

    async init() {
        const stats = await this.getStats();
        const articles = await this.getLatestNews();
        
        this.renderStats(stats.data);
        this.renderArticles(articles.data);
    }

    async getStats() {
        const response = await fetch(`${this.apiUrl}/stats`);
        return response.json();
    }

    async getLatestNews(limit = 10) {
        const response = await fetch(`${this.apiUrl}/latest?limit=${limit}`);
        return response.json();
    }

    renderStats(stats) {
        document.getElementById('total-sources').textContent = stats.total_sources;
        document.getElementById('total-articles').textContent = stats.total_articles;
    }

    renderArticles(articles) {
        const container = document.getElementById('articles');
        container.innerHTML = articles.map(article => `
            <div class="article">
                <h3><a href="${article.link}">${article.title}</a></h3>
                <p>${article.summary}</p>
                <small>${article.source.name} - ${article.published_at}</small>
            </div>
        `).join('');
    }
}

new MyNewsApp();
```

## 🔧 Customization

### Custom Widget Theme

```css
.news-widget-custom {
    background: #1a1a1a;
    color: white;
    border-radius: 12px;
}

.news-widget-custom .news-source {
    background: #333;
    color: #fff;
}
```

### Custom API Controller

```php
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\NewsApiController;
use Illuminate\Http\Request;

class CustomNewsController extends NewsApiController
{
    public function latestNews(Request $request)
    {
        // Custom logic here
        return parent::latestNews($request);
    }
}
```

## 📊 Database Schema

### Sources Table
- `id` - Primary key
- `name` - Source name
- `url` - RSS/Website URL
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

### Articles Table
- `id` - Primary key
- `source_id` - Foreign key to sources
- `title` - Article title
- `link` - Article URL
- `summary` - Article summary
- `published_at` - Publication date
- `created_at`, `updated_at` - Timestamps

## 🔒 Security

### API Authentication

Add authentication middleware:

```php
Route::middleware('auth:api')->group(function () {
    Route::prefix('news')->group(function () {
        Route::get('/latest', [NewsApiController::class, 'latestNews']);
        Route::post('/sources', [NewsApiController::class, 'addSource']);
    });
});
```

### Rate Limiting

Configure in `config/news.php`:

```php
'api' => [
    'middleware' => ['api', 'throttle:30,1'], // 30 requests per minute
],
```

## 🐛 Troubleshooting

### Common Issues

1. **Gemini API Key Error**
   - Ensure `GEMINI_API_KEY` is set in `.env`
   - Check API key is valid and has quota

2. **No Articles Showing**
   - Verify sources are active in database
   - Run manual sync: `php artisan news:sync`
   - Check logs for sync errors

3. **Widget Not Loading**
   - Ensure container element exists
   - Check browser console for errors
   - Verify API endpoints are accessible

### Debug Mode

Enable debug logging:

```env
LOG_LEVEL=debug
NEWS_SYNC_TIMEOUT=120
```

## 📄 License

MIT License - feel free to use in commercial projects.

## 🤝 Contributing

1. Fork the repository
2. Create feature branch
3. Submit pull request

## 📞 Support

For issues and questions:
- Check the troubleshooting section
- Review the API documentation
- Enable debug logging for detailed error information
# LatestNewsFetchFromSources
