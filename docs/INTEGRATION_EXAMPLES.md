# Integration Examples

This document provides practical examples of integrating the news package into different types of websites and applications.

## 🌐 HTML/JavaScript Integration

### Basic Website Integration

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website - Latest News</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 40px; }
        .news-section { margin: 40px 0; }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>My Website</h1>
            <p>Latest news from our trusted sources</p>
        </header>

        <!-- News Widget -->
        <section class="news-section">
            <h2>Latest News</h2>
            <div id="news-widget" data-news-widget data-limit="5" data-theme="compact"></div>
        </section>

        <!-- Custom News Display -->
        <section class="news-section">
            <h2>Technology News</h2>
            <div id="tech-news"></div>
        </section>
    </div>

    <!-- Load News Widget -->
    <script src="/js/news-widget.js"></script>
    
    <!-- Custom News Integration -->
    <script>
        async function loadTechNews() {
            try {
                const response = await fetch('/api/news/latest?limit=3');
                const data = await response.json();
                
                const container = document.getElementById('tech-news');
                container.innerHTML = data.data.map(article => `
                    <div style="border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;">
                        <div style="background: #f0f0f0; padding: 5px 10px; border-radius: 3px; display: inline-block; margin-bottom: 10px; font-size: 12px;">
                            ${article.source.name}
                        </div>
                        <h3 style="margin: 0 0 10px 0;">
                            <a href="${article.link}" target="_blank" style="color: #333; text-decoration: none;">
                                ${article.title}
                            </a>
                        </h3>
                        <p style="color: #666; margin: 0;">${article.summary}</p>
                        <small style="color: #999;">${new Date(article.published_at).toLocaleString()}</small>
                    </div>
                `).join('');
            } catch (error) {
                console.error('Failed to load tech news:', error);
            }
        }

        // Load news when page loads
        document.addEventListener('DOMContentLoaded', loadTechNews);
        
        // Refresh every 5 minutes
        setInterval(loadTechNews, 300000);
    </script>
</body>
</html>
```

## ⚛️ React Integration

### React Component

```jsx
// components/NewsWidget.jsx
import React, { useState, useEffect } from 'react';

const NewsWidget = ({ limit = 5, sourceId = null, autoRefresh = false }) => {
    const [articles, setArticles] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    const fetchNews = async () => {
        try {
            setLoading(true);
            const params = new URLSearchParams({ limit });
            if (sourceId) params.append('source_id', sourceId);
            
            const response = await fetch(`/api/news/latest?${params}`);
            const data = await response.json();
            
            if (data.success) {
                setArticles(data.data);
                setError(null);
            } else {
                setError('Failed to load news');
            }
        } catch (err) {
            setError('Network error');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchNews();
        
        if (autoRefresh) {
            const interval = setInterval(fetchNews, 300000); // 5 minutes
            return () => clearInterval(interval);
        }
    }, [limit, sourceId, autoRefresh]);

    if (loading) {
        return <div className="news-loading">Loading news...</div>;
    }

    if (error) {
        return <div className="news-error">Error: {error}</div>;
    }

    return (
        <div className="news-widget">
            <div className="news-header">
                <h3>Latest News</h3>
                <small>Updated {new Date().toLocaleTimeString()}</small>
            </div>
            <div className="news-content">
                {articles.length === 0 ? (
                    <div className="news-empty">No articles available</div>
                ) : (
                    articles.map(article => (
                        <div key={article.id} className="news-item">
                            <div className="news-meta">
                                <span className="news-source">{article.source.name}</span>
                                <span className="news-time">
                                    {new Date(article.published_at).toLocaleString()}
                                </span>
                            </div>
                            <h4 className="news-title">
                                <a href={article.link} target="_blank" rel="noopener noreferrer">
                                    {article.title}
                                </a>
                            </h4>
                            <p className="news-summary">{article.summary}</p>
                        </div>
                    ))
                )}
            </div>
        </div>
    );
};

export default NewsWidget;
```

### React Hooks

```jsx
// hooks/useNews.js
import { useState, useEffect } from 'react';

export const useNews = (options = {}) => {
    const [articles, setArticles] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);

    const fetchNews = async (params = {}) => {
        try {
            setLoading(true);
            const queryParams = new URLSearchParams({ ...options, ...params });
            const response = await fetch(`/api/news/latest?${queryParams}`);
            const data = await response.json();
            
            if (data.success) {
                setArticles(data.data);
                setError(null);
            } else {
                setError(data.message || 'Failed to fetch news');
            }
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchNews();
    }, [JSON.stringify(options)]);

    return { articles, loading, error, refetch: fetchNews };
};
```

## 🟦 Vue.js Integration

### Vue Component

```vue
<!-- components/NewsWidget.vue -->
<template>
    <div class="news-widget">
        <div v-if="loading" class="news-loading">
            <div class="spinner"></div>
            <p>Loading news...</p>
        </div>
        
        <div v-else-if="error" class="news-error">
            <h3>Error loading news</h3>
            <p>{{ error }}</p>
            <button @click="fetchNews">Retry</button>
        </div>
        
        <div v-else>
            <div class="news-header">
                <h3>Latest News</h3>
                <small>Updated {{ lastUpdated }}</small>
            </div>
            
            <div v-if="articles.length === 0" class="news-empty">
                <p>No articles available</p>
            </div>
            
            <div v-else class="news-content">
                <div v-for="article in articles" :key="article.id" class="news-item">
                    <div class="news-meta">
                        <span class="news-source">{{ article.source.name }}</span>
                        <span class="news-time">{{ formatDate(article.published_at) }}</span>
                    </div>
                    <h4 class="news-title">
                        <a :href="article.link" target="_blank">{{ article.title }}</a>
                    </h4>
                    <p class="news-summary">{{ article.summary }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'NewsWidget',
    props: {
        limit: { type: Number, default: 5 },
        sourceId: { type: Number, default: null },
        autoRefresh: { type: Boolean, default: false }
    },
    data() {
        return {
            articles: [],
            loading: false,
            error: null,
            refreshInterval: null
        };
    },
    computed: {
        lastUpdated() {
            return new Date().toLocaleTimeString();
        }
    },
    methods: {
        async fetchNews() {
            try {
                this.loading = true;
                const params = new URLSearchParams({ limit: this.limit });
                if (this.sourceId) params.append('source_id', this.sourceId);
                
                const response = await fetch(`/api/news/latest?${params}`);
                const data = await response.json();
                
                if (data.success) {
                    this.articles = data.data;
                    this.error = null;
                } else {
                    this.error = data.message || 'Failed to load news';
                }
            } catch (err) {
                this.error = err.message;
            } finally {
                this.loading = false;
            }
        },
        formatDate(dateString) {
            return new Date(dateString).toLocaleString();
        }
    },
    mounted() {
        this.fetchNews();
        
        if (this.autoRefresh) {
            this.refreshInterval = setInterval(this.fetchNews, 300000);
        }
    },
    beforeUnmount() {
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }
    }
};
</script>

<style scoped>
.news-widget {
    max-width: 600px;
    margin: 0 auto;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
}

.news-header {
    padding: 15px;
    background: #f8f9fa;
    border-bottom: 1px solid #ddd;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.news-content {
    background: white;
}

.news-item {
    padding: 15px;
    border-bottom: 1px solid #f1f3f4;
}

.news-item:last-child {
    border-bottom: none;
}

.news-meta {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
}

.news-source {
    background: #e3f2fd;
    color: #1976d2;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
}

.news-time {
    color: #666;
    font-size: 12px;
}

.news-title {
    margin: 0 0 8px 0;
}

.news-title a {
    color: #333;
    text-decoration: none;
    font-weight: 600;
}

.news-title a:hover {
    color: #1976d2;
}

.news-summary {
    margin: 0;
    color: #666;
    font-size: 14px;
    line-height: 1.5;
}

.news-loading, .news-error {
    padding: 40px;
    text-align: center;
}

.spinner {
    width: 24px;
    height: 24px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #3498db;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 15px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
```

## 📱 Mobile App Integration

### React Native Example

```jsx
// components/NewsList.js
import React, { useState, useEffect } from 'react';
import { View, Text, FlatList, TouchableOpacity, Linking, ActivityIndicator } from 'react-native';

const NewsList = ({ limit = 10 }) => {
    const [articles, setArticles] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetchNews();
    }, []);

    const fetchNews = async () => {
        try {
            const response = await fetch(`http://your-api-url.com/api/news/latest?limit=${limit}`);
            const data = await response.json();
            
            if (data.success) {
                setArticles(data.data);
            }
        } catch (error) {
            console.error('Failed to fetch news:', error);
        } finally {
            setLoading(false);
        }
    };

    const renderItem = ({ item }) => (
        <View style={styles.articleContainer}>
            <View style={styles.metaContainer}>
                <Text style={styles.sourceText}>{item.source.name}</Text>
                <Text style={styles.timeText}>
                    {new Date(item.published_at).toLocaleDateString()}
                </Text>
            </View>
            <TouchableOpacity 
                onPress={() => Linking.openURL(item.link)}
                style={styles.titleContainer}
            >
                <Text style={styles.titleText}>{item.title}</Text>
            </TouchableOpacity>
            <Text style={styles.summaryText}>{item.summary}</Text>
        </View>
    );

    if (loading) {
        return <ActivityIndicator size="large" style={styles.loading} />;
    }

    return (
        <FlatList
            data={articles}
            renderItem={renderItem}
            keyExtractor={item => item.id.toString()}
            style={styles.container}
        />
    );
};

const styles = {
    container: {
        flex: 1,
        backgroundColor: '#f8f9fa',
    },
    loading: {
        flex: 1,
        justifyContent: 'center',
        alignItems: 'center',
    },
    articleContainer: {
        backgroundColor: 'white',
        margin: 8,
        padding: 16,
        borderRadius: 8,
        shadowColor: '#000',
        shadowOffset: { width: 0, height: 2 },
        shadowOpacity: 0.1,
        shadowRadius: 4,
        elevation: 3,
    },
    metaContainer: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        marginBottom: 8,
    },
    sourceText: {
        backgroundColor: '#e3f2fd',
        color: '#1976d2',
        paddingHorizontal: 8,
        paddingVertical: 2,
        borderRadius: 12,
        fontSize: 11,
        fontWeight: '600',
    },
    timeText: {
        color: '#666',
        fontSize: 12,
    },
    titleContainer: {
        marginBottom: 8,
    },
    titleText: {
        fontSize: 16,
        fontWeight: '600',
        color: '#333',
    },
    summaryText: {
        fontSize: 14,
        color: '#666',
        lineHeight: 20,
    },
};

export default NewsList;
```

## 🎨 WordPress Integration

### WordPress Shortcode

```php
// functions.php
function news_widget_shortcode($atts) {
    $atts = shortcode_atts([
        'limit' => 5,
        'source_id' => null,
        'theme' => 'default'
    ], $atts);

    $api_url = home_url('/api/news/latest');
    $params = http_build_query([
        'limit' => $atts['limit'],
        'source_id' => $atts['source_id']
    ]);

    $response = wp_remote_get($api_url . '?' . $params);
    
    if (is_wp_error($response)) {
        return '<p>Error loading news</p>';
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (!$data['success']) {
        return '<p>No news available</p>';
    }

    $html = '<div class="news-widget news-widget-' . esc_attr($atts['theme']) . '">';
    $html .= '<div class="news-header"><h3>Latest News</h3></div>';
    $html .= '<div class="news-content">';

    foreach ($data['data'] as $article) {
        $html .= '<div class="news-item">';
        $html .= '<div class="news-meta">';
        $html .= '<span class="news-source">' . esc_html($article['source']['name']) . '</span>';
        $html .= '<span class="news-time">' . esc_html(date('M j, Y', strtotime($article['published_at']))) . '</span>';
        $html .= '</div>';
        $html .= '<h4 class="news-title">';
        $html .= '<a href="' . esc_url($article['link']) . '" target="_blank">' . esc_html($article['title']) . '</a>';
        $html .= '</h4>';
        $html .= '<p class="news-summary">' . esc_html($article['summary']) . '</p>';
        $html .= '</div>';
    }

    $html .= '</div></div>';

    return $html;
}
add_shortcode('news_widget', 'news_widget_shortcode');

// Enqueue styles
function news_widget_styles() {
    echo '<style>
        .news-widget { max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
        .news-header { padding: 15px; background: #f8f9fa; border-bottom: 1px solid #ddd; }
        .news-content { background: white; }
        .news-item { padding: 15px; border-bottom: 1px solid #f1f3f4; }
        .news-item:last-child { border-bottom: none; }
        .news-meta { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .news-source { background: #e3f2fd; color: #1976d2; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
        .news-time { color: #666; font-size: 12px; }
        .news-title { margin: 0 0 8px 0; }
        .news-title a { color: #333; text-decoration: none; font-weight: 600; }
        .news-title a:hover { color: #1976d2; }
        .news-summary { margin: 0; color: #666; font-size: 14px; line-height: 1.5; }
    </style>';
}
add_action('wp_head', 'news_widget_styles');
```

### Usage in WordPress

```html
<!-- In WordPress editor -->
[news_widget limit="5" theme="default"]

<!-- With specific source -->
[news_widget limit="3" source_id="1" theme="compact"]
```

## 🔧 Custom Framework Integration

### Generic PHP Integration

```php
<?php
class NewsIntegration {
    private $apiUrl;
    private $cacheDir;
    
    public function __construct($apiUrl, $cacheDir = null) {
        $this->apiUrl = rtrim($apiUrl, '/');
        $this->cacheDir = $cacheDir ?: sys_get_temp_dir() . '/news_cache';
    }
    
    public function getLatestNews($limit = 10, $sourceId = null) {
        $cacheKey = "news_{$limit}_{$sourceId}";
        $cacheFile = $this->cacheDir . '/' . $cacheKey;
        
        // Check cache (5 minutes)
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 300) {
            $cached = file_get_contents($cacheFile);
            return json_decode($cached, true);
        }
        
        // Fetch from API
        $params = http_build_query([
            'limit' => $limit,
            'source_id' => $sourceId
        ]);
        
        $response = file_get_contents($this->apiUrl . '/latest?' . $params);
        $data = json_decode($response, true);
        
        // Cache result
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
        file_put_contents($cacheFile, $response);
        
        return $data;
    }
    
    public function renderNewsWidget($options = []) {
        $defaultOptions = [
            'limit' => 5,
            'source_id' => null,
            'show_source' => true,
            'show_time' => true,
            'max_summary_length' => 150
        ];
        
        $options = array_merge($defaultOptions, $options);
        $news = $this->getLatestNews($options['limit'], $options['source_id']);
        
        if (!$news['success'] || empty($news['data'])) {
            return '<div class="news-widget"><p>No news available</p></div>';
        }
        
        $html = '<div class="news-widget">';
        $html .= '<div class="news-header"><h3>Latest News</h3></div>';
        $html .= '<div class="news-content">';
        
        foreach ($news['data'] as $article) {
            $html .= '<div class="news-item">';
            
            if ($options['show_source']) {
                $html .= '<div class="news-source">' . htmlspecialchars($article['source']['name']) . '</div>';
            }
            
            $html .= '<h4 class="news-title">';
            $html .= '<a href="' . htmlspecialchars($article['link']) . '" target="_blank">';
            $html .= htmlspecialchars($article['title']);
            $html .= '</a></h4>';
            
            $summary = $article['summary'];
            if ($options['max_summary_length'] && strlen($summary) > $options['max_summary_length']) {
                $summary = substr($summary, 0, $options['max_summary_length']) . '...';
            }
            $html .= '<p class="news-summary">' . htmlspecialchars($summary) . '</p>';
            
            if ($options['show_time']) {
                $html .= '<div class="news-time">' . date('M j, Y g:i A', strtotime($article['published_at'])) . '</div>';
            }
            
            $html .= '</div>';
        }
        
        $html .= '</div></div>';
        
        return $html;
    }
}

// Usage example
$news = new NewsIntegration('http://your-laravel-app.com/api/news');
echo $news->renderNewsWidget(['limit' => 3, 'show_source' => true]);
?>
```

These examples demonstrate how to integrate the news package into various environments and frameworks. Choose the approach that best fits your technology stack and requirements.
