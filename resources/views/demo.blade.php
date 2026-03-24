<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Integration Demo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,123,255,0.3);
        }
        
        .header h1 {
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .nav-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            text-decoration: none;
            color: #495057;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .nav-btn:hover {
            border-color: #007bff;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.2);
        }
        
        .nav-btn .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .nav-btn .title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .nav-btn .description {
            font-size: 14px;
            color: #6c757d;
            text-align: center;
        }
        
        .code-block {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 15px 0;
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            font-size: 14px;
            overflow-x: auto;
        }
        
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        
        .feature-card {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        
        .feature-card h4 {
            color: #007bff;
            margin-bottom: 10px;
        }
        
        .feature-card p {
            color: #6c757d;
            font-size: 14px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 28px;
            }
            
            .nav-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📰 News Integration Package</h1>
            <p>Complete solution for adding news aggregation to any website</p>
        </div>
        
        <!-- Quick Navigation -->
        <div class="nav-buttons">
            <a href="/news/sources" class="nav-btn">
                <div class="icon">➕</div>
                <div class="title">Manage Sources</div>
                <div class="description">Add, edit, and sync news sources</div>
            </a>
            
            <a href="/api/news/latest" class="nav-btn" target="_blank">
                <div class="icon">📡</div>
                <div class="title">API Demo</div>
                <div class="description">View latest news API response</div>
            </a>
            
            <a href="/api/news/stats" class="nav-btn" target="_blank">
                <div class="icon">📊</div>
                <div class="title">Statistics</div>
                <div class="description">View system statistics</div>
            </a>
            
            <a href="/api/news/widget" class="nav-btn" target="_blank">
                <div class="icon">🎨</div>
                <div class="title">Widget Preview</div>
                <div class="description">See embeddable widget</div>
            </a>
        </div>
        
        <!-- Features Section -->
        <div class="section">
            <h2>🚀 Key Features</h2>
            
            <div class="feature-grid">
                <div class="feature-card">
                    <h4>🤖 AI-Powered Extraction</h4>
                    <p>Uses Google Gemini AI to intelligently extract news articles from any website or RSS feed</p>
                </div>
                
                <div class="feature-card">
                    <h4>📱 Responsive Widgets</h4>
                    <p>Drop-in JavaScript widgets that work on any website with responsive design</p>
                </div>
                
                <div class="feature-card">
                    <h4>🔄 Real-time Sync</h4>
                    <p>Automatic background synchronization with configurable intervals</p>
                </div>
                
                <div class="feature-card">
                    <h4>🎛️ Source Management</h4>
                    <p>Complete web interface for managing news sources with CRUD operations</p>
                </div>
                
                <div class="feature-card">
                    <h4>📡 RESTful API</h4>
                    <p>Complete API for integration with any frontend framework or application</p>
                </div>
                
                <div class="feature-card">
                    <h4>⚡ High Performance</h4>
                    <p>Built-in caching, rate limiting, and optimization for fast response times</p>
                </div>
            </div>
        </div>
        
        <!-- Quick Integration -->
        <div class="section">
            <h2>⚡ Quick Integration</h2>
            
            <div class="alert alert-info">
                <strong>📌 Note:</strong> Make sure you have configured your GEMINI_API_KEY in the .env file before using these features.
            </div>
            
            <h3>1. Embed Widget (Easiest)</h3>
            <div class="code-block">
&lt;!-- Add to any HTML page --&gt;
&lt;div id="news-widget" data-news-widget data-limit="5"&gt;&lt;/div&gt;
&lt;script src="/js/news-widget.js"&gt;&lt;/script&gt;
            </div>
            
            <h3>2. JavaScript Integration</h3>
            <div class="code-block">
&lt;script&gt;
const widget = new NewsWidget({
    containerId: 'my-news',
    limit: 5,
    autoRefresh: true,
    theme: 'compact'
});
&lt;/script&gt;
            </div>
            
            <h3>3. API Integration</h3>
            <div class="code-block">
// Fetch latest news
fetch('/api/news/latest?limit=10')
  .then(response => response.json())
  .then(data => console.log(data));

// Fetch statistics
fetch('/api/news/stats')
  .then(response => response.json())
  .then(data => console.log(data));
            </div>
        </div>
        
        <!-- API Endpoints -->
        <div class="section">
            <h2>📡 Available API Endpoints</h2>
            
            <div class="feature-grid">
                <div class="feature-card">
                    <h4>GET /api/news/latest</h4>
                    <p>Get latest news articles with optional filtering</p>
                </div>
                
                <div class="feature-card">
                    <h4>GET /api/news/stats</h4>
                    <p>Get system statistics and counts</p>
                </div>
                
                <div class="feature-card">
                    <h4>GET /api/news/sources</h4>
                    <p>List all configured news sources</p>
                </div>
                
                <div class="feature-card">
                    <h4>POST /api/news/sources</h4>
                    <p>Add a new news source via API</p>
                </div>
                
                <div class="feature-card">
                    <h4>GET /api/news/widget</h4>
                    <p>Get embeddable HTML widget</p>
                </div>
                
                <div class="feature-card">
                    <h4>DELETE /api/news/cleanup</h4>
                    <p>Clean up old articles</p>
                </div>
            </div>
        </div>
        
        <!-- Getting Started -->
        <div class="section">
            <h2>🚀 Getting Started</h2>
            
            <div class="alert alert-success">
                <strong>✅ Ready to Use!</strong> All files are included in the package. Follow these steps:
            </div>
            
            <ol style="color: #495057; line-height: 1.8;">
                <li><strong>Extract the package</strong> to your Laravel project</li>
                <li><strong>Install dependencies:</strong> <code>composer install</code></li>
                <li><strong>Configure environment:</strong> Copy <code>.env.example</code> to <code>.env</code></li>
                <li><strong>Set API key:</strong> Add your <code>GEMINI_API_KEY</code> to <code>.env</code></li>
                <li><strong>Run migrations:</strong> <code>php artisan migrate</code></li>
                <li><strong>Add routes:</strong> Include the package routes in your application</li>
                <li><strong>Start using:</strong> Visit <code>/news/sources</code> to add your first source!</li>
            </ol>
        </div>
    </div>
</body>
</html>
