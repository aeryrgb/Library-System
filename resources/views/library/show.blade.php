<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} - Library Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f8f9fa; }
        .container { max-width: 800px; margin: 0 auto; }
        .book-detail-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .book-title { font-size: 32px; font-weight: bold; color: #2c3e50; margin-bottom: 10px; }
        .book-author { font-size: 20px; color: #7f8c8d; margin-bottom: 30px; }
        .book-info { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .info-item { margin-bottom: 15px; }
        .info-label { font-weight: bold; color: #34495e; margin-bottom: 5px; }
        .info-value { color: #2c3e50; font-size: 16px; }
        .availability-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
            margin: 20px 0;
        }
        .available { background: #d4edda; color: #155724; }
        .unavailable { background: #f8d7da; color: #721c24; }
        .action-buttons { display: flex; gap: 15px; margin-top: 30px; }
        .btn {
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-warning:hover { background: #e67e22; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-danger:hover { background: #c0392b; }
        .btn-secondary { background: #95a5a6; color: white; }
        .btn-secondary:hover { background: #7f8c8d; }
        .back-link { margin-bottom: 20px; }
        .back-link a { color: #3498db; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-link">
            <a href="{{ route('library.index') }}">← Back to Library</a>
        </div>
        
        <div class="book-detail-card">
            <h1 class="book-title">{{ $book->title }}</h1>
            <div class="book-author">by {{ $book->author }}</div>
            
            <div class="book-info">
                <div>
                    <div class="info-item">
                        <div class="info-label">ISBN</div>
                        <div class="info-value">{{ $book->isbn }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Publisher</div>
                        <div class="info-value">{{ $book->publisher ?: 'Not specified' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Publication Year</div>
                        <div class="info-value">{{ $book->publicationYear ?: 'Not specified' }}</div>
                    </div>
                </div>
                <div>
                    <div class="info-item">
                        <div class="info-label">Category</div>
                        <div class="info-value">{{ $book->category ?: 'Not specified' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Added to Library</div>
                        <div class="info-value">{{ $book->created_at->format('F j, Y \a\t g:i A') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Last Updated</div>
                        <div class="info-value">{{ $book->updated_at->format('F j, Y \a\t g:i A') }}</div>
                    </div>
                </div>
            </div>
            
            <div class="availability-badge {{ $book->availability ? 'available' : 'unavailable' }}">
                {{ $book->availability ? '✅ Available for Borrowing' : '❌ Currently Unavailable' }}
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('library.edit', $book) }}" class="btn btn-warning">✏️ Edit Book</a>
                <form action="{{ route('library.destroy', $book) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this book? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">🗑️ Delete Book</button>
                </form>
                <a href="{{ route('library.index') }}" class="btn btn-secondary">📚 Back to Library</a>
            </div>
        </div>
    </div>
</body>
</html>

