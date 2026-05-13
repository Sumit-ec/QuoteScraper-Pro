<div wire:poll.5s="fetchQuotes" class="quotes-container">
    <style>
        .quotes-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 1rem;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 1rem;
        }
        .header h1 {
            color: #1a1a1a;
            font-size: 1.5rem;
            margin: 0;
        }
        .refresh-status {
            font-size: 0.8rem;
            color: #666;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .refresh-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
        .quote-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s;
            border: 1px solid #e5e7eb;
        }
        .quote-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .quote-text {
            font-size: 1.1rem;
            color: #374151;
            font-style: italic;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        .quote-author {
            text-align: right;
            font-weight: 600;
            color: #4f46e5;
            font-size: 0.9rem;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #9ca3af;
            background: #f9fafb;
            border-radius: 12px;
            border: 2px dashed #e5e7eb;
        }
    </style>

    <div class="header">
        <h1>Scraped Quotes</h1>
        <div class="refresh-status">
            <span class="refresh-dot"></span>
            Auto-refreshing...
        </div>
    </div>

    @if(count($quotes) > 0)
        @foreach($quotes as $quote)
            <div class="quote-card">
                <div class="quote-text">
                    &ldquo;{{ $quote->quote }}&rdquo;
                </div>
                <div class="quote-author">
                    &mdash; {{ $quote->author }}
                </div>
            </div>
        @endforeach
    @else
        <div class="empty-state">
            No quotes found. Run the scraper to populate the database.
        </div>
    @endif
</div>
