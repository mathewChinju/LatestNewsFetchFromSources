# News Integration Package - User Manual

## 📖 Table of Contents

1. [Overview](#overview)
2. [Installation](#installation)
3. [Credentials & Configuration](#credentials--configuration)
4. [Database Structure](#database-structure)
5. [API Token Limitations](#api-token-limitations)
6. [Project Workflow](#project-workflow)
7. [Functions & Features](#functions--features)
8. [Quick Start Guide](#quick-start-guide)
9. [Troubleshooting](#troubleshooting)

---

## 🎯 Overview

The News Integration Package is a Laravel-based solution that enables you to:
- **Aggregate news** from multiple RSS feeds and websites
- **Display news** using embeddable widgets or API endpoints
- **Manage sources** through a user-friendly web interface
- **Extract articles** using AI-powered content analysis
- **Integrate seamlessly** into existing websites and applications

### **Key Components**
- **AI Service**: Google Gemini AI for intelligent article extraction
- **RESTful API**: Complete endpoints for news management
- **JavaScript Widget**: Drop-in integration for any website
- **Source Management**: Web interface for CRUD operations
- **Background Sync**: Automated news fetching and cleanup

---

## 🚀 Installation

### **Step 1: Extract Package**
```bash
# Extract to your Laravel project root
unzip news-integration-package.zip
```

### **Step 2: Install Dependencies**
```bash
# Install required packages
composer install

# If using npm for frontend assets
npm install && npm run build
```

### **Step 3: Environment Setup**
```bash
# Copy environment template
cp .env.example .env

# Generate application key
php artisan key:generate
```

### **Step 4: Database Setup**
```bash
# Run migrations
php artisan migrate

# Optional: Seed with sample data
php artisan db:seed
```

### **Step 5: Configure Routes**
Add to your `routes/web.php`:
```php
// Include news package routes
require base_path('routes/api.php');
```

### **Step 6: Clear Cache**
```bash
# Clear all caches
php artisan optimize:clear
```

---

## 🔐 Credentials & Configuration

### **Required Credentials**

#### **1. Gemini AI API Key (Essential)**
```env
# In your .env file
GEMINI_API_KEY=your_actual_gemini_api_key_here
```

**How to Get Gemini API Key:**
1. Visit [Google AI Studio](https://aistudio.google.com/app/apikey)
2. Sign in with your Google account
3. Click "Create API Key"
4. Copy the key and add to `.env`

#### **2. Database Credentials**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=news_integration
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password
```

### **Optional Configuration**

#### **Cache Settings**
```env
CACHE_DRIVER=file
CACHE_PREFIX=news_integration
```

#### **News Package Settings**
```env
# API endpoint prefix
NEWS_API_PREFIX=api/news

# Cache duration (5 minutes)
NEWS_CACHE_TTL=300

# Sync timeout (60 seconds)
NEWS_SYNC_TIMEOUT=60

# Maximum articles per source
NEWS_MAX_ARTICLES_PER_SOURCE=10

# Auto-cleanup after hours
NEWS_AUTO_CLEANUP_HOURS=24

# Rate limiting (requests per minute)
NEWS_API_RATE_LIMIT=60
```

### **Configuration File**
The package uses `config/news.php` for all settings:

```php
return [
    'api' => [
        'prefix' => env('NEWS_API_PREFIX', 'api/news'),
        'middleware' => ['api', 'throttle:' . env('NEWS_API_RATE_LIMIT', 60) . ',1'],
    ],
    'sync' => [
        'default_limit' => 5,
        'max_articles_per_source' => env('NEWS_MAX_ARTICLES_PER_SOURCE', 10),
        'auto_cleanup_hours' => env('NEWS_AUTO_CLEANUP_HOURS', 24),
        'timeout' => env('NEWS_SYNC_TIMEOUT', 60),
    ],
    'cache' => [
        'enabled' => true,
        'ttl' => env('NEWS_CACHE_TTL', 300),
        'prefix' => 'news_integration',
    ],
    'ai' => [
        'service' => 'gemini',
        'model' => 'gemini-3.1-flash-lite-preview',
        'max_tokens' => 2048,
        'temperature' => 0.1,
    ],
];
```

---

## 🗄️ Database Structure

### **Sources Table**
```sql
CREATE TABLE `sources` (
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `url` varchar(2048) NOT NULL,
    `is_active` tinyint(1) NOT NULL DEFAULT '1',
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `sources_url_unique` (`url`),
    KEY `sources_is_active_index` (`is_active`)
);
```

**Fields:**
- `id`: Primary key
- `name`: Human-readable source name
- `url`: RSS feed or website URL
- `is_active`: Whether source is used for sync
- `created_at`: When source was added
- `updated_at`: Last modification time

### **Articles Table**
```sql
CREATE TABLE `articles` (
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `source_id` bigint(20) unsigned NOT NULL,
    `title` varchar(255) NOT NULL,
    `link` varchar(2048) NOT NULL,
    `summary` text NOT NULL,
    `published_at` timestamp NOT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `articles_source_link_unique` (`source_id`,`link`),
    KEY `articles_source_id_foreign` (`source_id`),
    KEY `articles_published_at_index` (`published_at`),
    CONSTRAINT `articles_source_id_foreign` FOREIGN KEY (`source_id`) REFERENCES `sources` (`id`) ON DELETE CASCADE
);
```

**Fields:**
- `id`: Primary key
- `source_id`: Foreign key to sources table
- `title`: Article headline
- `link`: Original article URL
- `summary`: AI-generated summary
- `published_at`: Original publication date
- `created_at`: When article was added to database
- `updated_at`: Last modification time

### **Relationships**
- **Source → Articles**: One-to-Many (One source can have many articles)
- **Article → Source**: Many-to-One (Each article belongs to one source)

---

## 🚫 API Token Limitations

### **Google Gemini API Limitations**

#### **Free Tier (Default)**
- **Requests per minute**: 60 requests
- **Requests per day**: 1,500 requests
- **Tokens per minute**: 32,000 tokens
- **Tokens per day**: 500,000 tokens

#### **Rate Limits**
```php
// Current package configuration
'rate_limit' => 60, // requests per minute
'max_tokens' => 2048, // tokens per request
```

#### **Impact on Usage**
- **Source Sync**: Each sync uses ~1-3 requests
- **Multiple Sources**: 20 sources = 20-60 requests per sync
- **Article Extraction**: Each article uses ~200-500 tokens
- **Daily Capacity**: ~500-1,000 articles with free tier

### **Managing Limitations**

#### **1. Sync Frequency**
```env
# Recommended settings for free tier
NEWS_SYNC_INTERVAL=300  # 5 minutes
MAX_SOURCES_PER_SYNC=10  # Limit concurrent syncs
```

#### **2. Token Optimization**
```php
// In config/news.php
'ai' => [
    'max_tokens' => 1024, // Reduced from 2048
    'temperature' => 0.1, // More deterministic output
],
```

 ##### Start:- Gemini API Token Limitations Analysis. ##### 
Based on the codebase analysis, here are the API token limitations for the Gemini API key:

Current Configuration:
API Key: AIzaSyCPhzse51XhYCExsSKiUitaGe81PTHLfho
Model: gemini-3.1-flash-lite-preview
Max Output Tokens: 2048 per request
Rate Limits & Quotas:
✅ No Explicit Rate Limiting in Code

The application doesn't implement any custom rate limiting
Auto-sync runs every 5 minutes (12 requests/hour)
Each source triggers 1 API call per sync
⚠️ Potential Google Gemini API Limits: Google's standard Gemini API limits include:

60 requests per minute for free tier
15,000 requests per day for free tier
32,768 tokens per minute input + output
1,000,000 tokens per day for free tier
Current Usage Estimation:
With 4 active sources syncing every 5 minutes:

Requests per hour: 48 (4 sources × 12 syncs)
Requests per day: 1,152 (48 × 24 hours)
Well within free tier limits ✅
Token Usage:
Input tokens: ~10,000 characters of content per request
Output tokens: Limited to 2,048 tokens
Estimated usage: ~50,000 tokens/day (very conservative)
Jina Reader Limits:
HTTP 429 errors handled (rate limiting)
30-second timeout per request
No authentication required
Recommendations:
Current usage is safe - well under free tier limits
Monitor API usage in Google Cloud Console
Consider error handling for rate limits (429 errors)
Upgrade to paid tier if adding many more sources
The current setup with 4 sources and 5-minute sync intervals should not hit any API limitations.

##### End;- Gemini API Token Limitations Analysis. ##### 

#### **3. Caching Strategy**
```env
# Increase cache to reduce API calls
NEWS_CACHE_TTL=600  # 10 minutes instead of 5
```

#### **4. Upgrade Options**
- **Pay-as-you-go**: $0.00025 per 1,000 tokens
- **Pro tier**: Higher limits and priority access
- **Enterprise**: Custom limits and SLA

### **Monitoring Usage**
```bash
# Check API usage
php artisan tinker
>>> app('App\Services\AIService')->getUsageStats();
```

---

## 🔄 Project Workflow

### **1. Source Management Workflow**

```mermaid
graph TD
    A[User Accesses /news/sources] --> B{Action?}
    B -->|Add New| C[Fill Form]
    B -->|Edit Existing| D[Load Source Data]
    B -->|Delete| E[Confirm Delete]
    C --> F[Validate Input]
    D --> G[Edit Form]
    E --> H[Remove Source & Articles]
    F --> I[Save to Database]
    G --> J[Update Database]
    H --> K[Redirect with Message]
    I --> K
    J --> K
```

### **2. News Sync Workflow**

```mermaid
graph TD
    A[Scheduler/Manual Trigger] --> B[Get Active Sources]
    B --> C[For Each Source]
    C --> D[Fetch Content via AI Service]
    D --> E{Success?}
    E -->|Yes| F[Extract Articles]
    E -->|No| G[Log Error]
    F --> H[Deduplicate Articles]
    H --> I[Save New Articles]
    I --> J[Update Source Stats]
    G --> K[Continue to Next Source]
    J --> K
    K --> L{More Sources?}
    L -->|Yes| C
    L -->|No| M[Complete Sync]
```

### **3. API Request Workflow**

```mermaid
graph TD
    A[Client Request] --> B[Rate Limit Check]
    B --> C{Within Limit?}
    C -->|No| D[Return 429 Error]
    C -->|Yes| E[Check Cache]
    E --> F{Cache Hit?}
    F -->|Yes| G[Return Cached Data]
    F -->|No| H[Fetch from Database]
    H --> I[Apply Filters]
    I --> J[Cache Result]
    J --> K[Return JSON Response]
    D --> L[Log Rate Limit]
```

### **4. Widget Integration Workflow**

```mermaid
graph TD
    A[Page Loads] --> B[Initialize Widget]
    B --> C[Check Configuration]
    C --> D[Fetch News via API]
    D --> E[Render HTML]
    E --> F[Apply Styles]
    F --> G[Display Widget]
    G --> H{Auto-Refresh?}
    H -->|Yes| I[Set Timer]
    H -->|No| J[Complete]
    I --> K[Timer Expires]
    K --> D
```

---

## ⚙️ Functions & Features

### **Core Functions**

#### **1. News Extraction**
```php
// AIService::getNewsFromUrl($url)
- Fetches content from URL using Jina Reader
- Extracts articles using Gemini AI
- Validates and formats article data
- Returns array of structured articles
```

#### **2. Source Management**
```php
// SourceManagementController
- index(): Display all sources with stats
- create(): Show add source form
- store(): Validate and save new source
- edit(): Show edit form for existing source
- update(): Update source information
- destroy(): Delete source and articles
- toggle(): Activate/deactivate source
- sync(): Manual sync of specific source
```

#### **3. API Endpoints**
```php
// NewsApiController
- latestNews(): Get latest articles with filtering
- stats(): Get system statistics
- sources(): List all sources
- addSource(): Add source via API
- syncSource(): Sync specific source
- widget(): Return embeddable HTML
- cleanup(): Remove old articles
```

#### **4. Background Processing**
```php
// Artisan Commands
- news:sync: Sync all or specific sources
- news:cleanup: Remove old articles
```

### **JavaScript Widget Functions**

```javascript
// NewsWidget Class
- constructor(options): Initialize widget
- loadNews(): Fetch articles from API
- renderNews(): Display articles in container
- showLoading(): Show loading indicator
- showError(): Display error message
- startAutoRefresh(): Enable periodic updates
- stopAutoRefresh(): Disable periodic updates
- destroy(): Clean up widget
```

### **Data Validation Functions**

```php
// Article Validation
- validateTitle(): Check title format and length
- validateLink(): Verify URL format and accessibility
- validateSummary(): Ensure summary quality
- validatePublishedAt(): Check date format
```

### **Caching Functions**

```php
// Cache Management
- remember(): Store data with TTL
- forget(): Remove specific cache
- clear(): Clear all news cache
- tags(): Use cache tags for invalidation
```

---

## 🚀 Quick Start Guide

### **1. Immediate Setup (5 Minutes)**

```bash
# 1. Extract and install
unzip news-integration-package.zip
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Add your API key
# Edit .env and add:
GEMINI_API_KEY=your_gemini_key_here

# 4. Setup database
php artisan migrate

# 5. Test installation
php artisan serve
```

### **2. Add Your First Source**

1. **Visit**: `http://localhost:8000/news/sources`
2. **Click**: "Add Source" button
3. **Fill Form**:
   - Name: "Tech News"
   - URL: "https://techcrunch.com/feed/"
   - Activate: ✅
4. **Click**: "Add Source"

### **3. Sync News**

```bash
# Manual sync
php artisan news:sync

# Or use web interface
# Visit /news/sources and click "Sync" button
```

### **4. Display News**

#### **Option A: JavaScript Widget**
```html
<!-- Add to any page -->
<div id="news-widget" data-news-widget data-limit="5"></div>
<script src="/js/news-widget.js"></script>
```

#### **Option B: API Integration**
```javascript
// Fetch latest news
fetch('/api/news/latest?limit=10')
  .then(response => response.json())
  .then(data => {
    console.log('Latest news:', data.data);
  });
```

#### **Option C: Direct PHP**
```php
// In your Blade template
@php
    $articles = \App\Models\Article::with('source')->latest()->take(5)->get();
@endphp

@foreach($articles as $article)
    <div>
        <h3>{{ $article->title }}</h3>
        <p>{{ $article->summary }}</p>
        <small>{{ $article->source->name }}</small>
    </div>
@endforeach
```

### **5. Schedule Automatic Sync**

Add to `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule): void
{
    // Sync every 5 minutes
    $schedule->command('news:sync')->everyFiveMinutes();
    
    // Cleanup every hour
    $schedule->command('news:cleanup')->hourly();
}
```

---

## 🔧 Troubleshooting

### **Common Issues**

#### **1. API Key Not Working**
```
Error: "Invalid API key"
Solution: 
- Verify GEMINI_API_KEY in .env
- Check key is copied correctly (no spaces)
- Ensure key is active in Google AI Studio
```

#### **2. No Articles Showing**
```
Error: Empty news widget
Solution:
- Check sources are active in database
- Run manual sync: php artisan news:sync
- Verify source URLs are accessible
- Check logs for sync errors
```

#### **3. Sync Timeout**
```
Error: "Sync operation timed out"
Solution:
- Increase NEWS_SYNC_TIMEOUT in .env
- Check network connectivity
- Verify source URLs respond quickly
- Reduce max articles per source
```

#### **4. Database Connection**
```
Error: "Database connection failed"
Solution:
- Verify DB credentials in .env
- Ensure database exists
- Check database server is running
- Run: php artisan migrate:status
```

#### **5. Widget Not Loading**
```
Error: JavaScript widget not displaying
Solution:
- Check container element exists
- Verify script path is correct
- Check browser console for errors
- Ensure API endpoints are accessible
```

### **Debug Commands**

```bash
# Check package status
php artisan news:sync --dry-run

# Test specific source
php artisan news:sync --source-id=1

# Check database
php artisan tinker
>>> \App\Models\Source::count();
>>> \App\Models\Article::count();

# Clear specific cache
php artisan cache:clear --tags=news_integration

# View logs
tail -f storage/logs/laravel.log | grep "news"
```

### **Performance Optimization**

#### **Database Indexes**
```sql
-- Add indexes for better performance
CREATE INDEX idx_articles_published_at ON articles(published_at);
CREATE INDEX idx_articles_source_published ON articles(source_id, published_at);
```

#### **Cache Configuration**
```env
# Optimize cache settings
CACHE_DRIVER=redis  # Faster than file cache
NEWS_CACHE_TTL=600  # 10 minutes
```

#### **Sync Optimization**
```env
# Reduce server load
NEWS_MAX_ARTICLES_PER_SOURCE=5
NEWS_SYNC_TIMEOUT=30
```

---

## 📞 Support & Resources

### **Documentation**
- **README.md**: Basic installation guide
- **INTEGRATION_EXAMPLES.md**: Framework-specific examples
- **INSTALLATION_CHECKLIST.md**: Verification checklist

### **API Documentation**
- **Endpoints**: `/api/news/latest`, `/api/news/stats`, etc.
- **Parameters**: `limit`, `source_id`, `search`
- **Response Format**: JSON with success/data structure

### **Useful Commands**
```bash
# Package management
composer dump-autoload
php artisan optimize:clear

# Database operations
php artisan migrate:fresh --seed
php artisan db:show

# Debugging
php artisan route:list --name=news
php artisan tinker
```

---

**🎉 Congratulations!** You now have a complete news integration system ready to use. For additional help, refer to the documentation files included in the package.
