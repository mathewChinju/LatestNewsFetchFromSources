<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit News Source</title>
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
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: #212529;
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
        
        .source-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .source-info h3 {
            color: #856404;
            margin-bottom: 10px;
            font-size: 18px;
        }
        
        .source-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .detail-label {
            font-weight: 600;
            color: #856404;
            font-size: 14px;
        }
        
        .detail-value {
            color: #664d03;
            font-size: 14px;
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
            border-color: #ffc107;
            box-shadow: 0 0 0 3px rgba(255,193,7,0.1);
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
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
        }
        
        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #545b62;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        .danger-zone {
            margin-top: 40px;
            padding: 20px;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            border-left: 4px solid #dc3545;
        }
        
        .danger-zone h3 {
            color: #721c24;
            margin-bottom: 10px;
        }
        
        .danger-zone p {
            color: #721c24;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            text-align: center;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: 600;
            color: #007bff;
        }
        
        .stat-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            margin-top: 5px;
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
            
            .source-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1>✏️ Edit News Source</h1>
                <p>Update source settings and configuration</p>
            </div>
            
            <div class="card-body">
                <!-- Current Source Info -->
                <div class="source-info">
                    <h3>📊 Current Source Information</h3>
                    <div class="source-details">
                        <div class="detail-item">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value">
                                {{ $source->is_active ? '✅ Active' : '⏸️ Inactive' }}
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Articles:</span>
                            <span class="detail-value">{{ $source->articles()->count() }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Created:</span>
                            <span class="detail-value">{{ $source->created_at->format('M j, Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Last Sync:</span>
                            <span class="detail-value">
                                {{ $source->articles()->latest()->first()?->created_at->diffForHumans() ?? 'Never' }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <form action="{{ route('news.sources.update', $source) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Source Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-control" 
                            value="{{ old('name', $source->name) }}"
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
                            value="{{ old('url', $source->url) }}"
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
                                {{ old('is_active', $source->is_active) ? 'checked' : '' }}
                            >
                            <label for="is_active" class="form-check-label">
                                Source is active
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
                        <button type="submit" class="btn btn-warning">
                            💾 Update Source
                        </button>
                    </div>
                </form>
                
                <!-- Danger Zone -->
                <div class="danger-zone">
                    <h3>⚠️ Danger Zone</h3>
                    <p>
                        Deleting this source will permanently remove it and all {{ $source->articles()->count() }} associated articles. 
                        This action cannot be undone.
                    </p>
                    
                    <form action="{{ route('news.sources.destroy', $source) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you absolutely sure you want to delete this source and all its articles? This cannot be undone!')">
                            🗑️ Delete Source
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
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
        
        // Confirm before deletion
        document.querySelector('.btn-danger').addEventListener('click', function(e) {
            const articleCount = {{ $source->articles()->count() }};
            const sourceName = '{{ $source->name }}';
            
            if (!confirm(`Are you absolutely sure you want to delete "${sourceName}" and all ${articleCount} articles? This action cannot be undone!`)) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
