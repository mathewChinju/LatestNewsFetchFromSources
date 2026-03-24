<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add News Source</title>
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
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .card-header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .card-header p {
            opacity: 0.9;
            font-size: 16px;
        }
        
        .card-body {
            padding: 40px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        
        .form-text {
            font-size: 13px;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .form-check {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .form-check:hover {
            background: #e9ecef;
        }
        
        .form-check-input {
            margin-right: 10px;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .form-check-label {
            cursor: pointer;
            font-weight: 500;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            margin-right: 10px;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0056b3;
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #545b62;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .suggested-sources {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        
        .suggested-sources h3 {
            margin-bottom: 15px;
            color: #495057;
        }
        
        .source-suggestion {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            margin-bottom: 8px;
            background: white;
            border-radius: 6px;
            border: 1px solid #e9ecef;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .source-suggestion:hover {
            border-color: #007bff;
            transform: translateX(5px);
        }
        
        .source-info {
            flex: 1;
        }
        
        .source-name {
            font-weight: 600;
            color: #495057;
        }
        
        .source-url {
            font-size: 12px;
            color: #6c757d;
        }
        
        .add-source-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .add-source-btn:hover {
            background: #1e7e34;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .card-body {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1>➕ Add News Source</h1>
                <p>Add a new RSS feed or website to aggregate news from</p>
            </div>
            
            <div class="card-body">
                <form action="{{ route('news.sources.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Source Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-control" 
                            value="{{ old('name') }}"
                            placeholder="e.g., TechCrunch, BBC News, Reuters"
                            required
                        >
                        <div class="form-text">A descriptive name for this news source</div>
                        @if($errors->has('name'))
                            <div class="error">{{ $errors->first('name') }}</div>
                        @endif
                    </div>
                    
                    <div class="form-group">
                        <label for="url" class="form-label">Source URL *</label>
                        <input 
                            type="url" 
                            id="url" 
                            name="url" 
                            class="form-control" 
                            value="{{ old('url') }}"
                            placeholder="https://example.com/feed.xml or https://example.com"
                            required
                        >
                        <div class="form-text">
                            RSS feed URL or website URL. The system will automatically extract articles.
                        </div>
                        @if($errors->has('url'))
                            <div class="error">{{ $errors->first('url') }}</div>
                        @endif
                    </div>
                    
                    <div class="form-group">
                        <label class="form-check">
                            <input 
                                type="checkbox" 
                                id="is_active" 
                                name="is_active" 
                                class="form-check-input" 
                                value="1"
                                {{ old('is_active', '1') ? 'checked' : '' }}
                            >
                            <label for="is_active" class="form-check-label">
                                Activate immediately
                            </label>
                        </label>
                        <div class="form-text">
                            When active, this source will be included in automatic sync operations
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="{{ route('news.sources.index') }}" class="btn btn-secondary">
                            ← Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            🚀 Add Source
                        </button>
                    </div>
                </form>
                
                <!-- Suggested Sources -->
                <div class="suggested-sources">
                    <h3>💡 Popular News Sources</h3>
                    <p style="color: #6c757d; margin-bottom: 15px; font-size: 14px;">
                        Click on any source below to quickly add it:
                    </p>
                    
                    <div class="source-suggestion" onclick="fillSource('Reuters', 'https://www.reuters.com/rssFeed/worldNews')">
                        <div class="source-info">
                            <div class="source-name">Reuters</div>
                            <div class="source-url">World News RSS Feed</div>
                        </div>
                        <button class="add-source-btn">Add</button>
                    </div>
                    
                    <div class="source-suggestion" onclick="fillSource('BBC News', 'https://feeds.bbci.co.uk/news/rss.xml')">
                        <div class="source-info">
                            <div class="source-name">BBC News</div>
                            <div class="source-url">Top Stories RSS Feed</div>
                        </div>
                        <button class="add-source-btn">Add</button>
                    </div>
                    
                    <div class="source-suggestion" onclick="fillSource('TechCrunch', 'https://techcrunch.com/feed/')">
                        <div class="source-info">
                            <div class="source-name">TechCrunch</div>
                            <div class="source-url">Technology News RSS Feed</div>
                        </div>
                        <button class="add-source-btn">Add</button>
                    </div>
                    
                    <div class="source-suggestion" onclick="fillSource('CNN', 'https://rss.cnn.com/rss/edition.rss')">
                        <div class="source-info">
                            <div class="source-name">CNN</div>
                            <div class="source-url">Latest News RSS Feed</div>
                        </div>
                        <button class="add-source-btn">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function fillSource(name, url) {
            document.getElementById('name').value = name;
            document.getElementById('url').value = url;
            
            // Scroll to form
            document.querySelector('.card-body').scrollIntoView({ behavior: 'smooth' });
            
            // Highlight the form
            const form = document.querySelector('form');
            form.style.background = '#e3f2fd';
            setTimeout(() => {
                form.style.background = 'white';
            }, 1000);
        }
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const url = document.getElementById('url').value.trim();
            
            if (!name) {
                e.preventDefault();
                alert('Please enter a source name');
                return;
            }
            
            if (!url) {
                e.preventDefault();
                alert('Please enter a source URL');
                return;
            }
            
            // Basic URL validation
            try {
                new URL(url);
            } catch {
                e.preventDefault();
                alert('Please enter a valid URL');
                return;
            }
        });
    </script>
</body>
</html>
