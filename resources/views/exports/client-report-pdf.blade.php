<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Client Report — {{ $client->fullName() }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #1f2937; line-height: 1.5; }
        h1 { font-size: 22px; margin-bottom: 4px; }
        h2 { font-size: 14px; margin: 20px 0 8px; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px; }
        .meta { color: #6b7280; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
        th { background: #f9fafb; }
        .note { margin-bottom: 10px; padding: 8px; background: #f9fafb; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>{{ $client->fullName() }}</h1>
    <p class="meta">Generated on {{ now()->format('F d, Y H:i') }}</p>

    <h2>Client Information</h2>
    <table>
        <tr><th>Phone</th><td>{{ $client->phone ?: '—' }}</td></tr>
        <tr><th>Email</th><td>{{ $client->email ?: '—' }}</td></tr>
        <tr><th>Address</th><td>{{ $client->address ?: '—' }}</td></tr>
        <tr><th>Status</th><td>{{ $client->status->value }}</td></tr>
        <tr><th>Created</th><td>{{ $client->created_at->format('M d, Y') }}</td></tr>
        @if ($client->notes)
            <tr><th>Remarks</th><td>{{ $client->notes }}</td></tr>
        @endif
    </table>

    <h2>Associated Deals</h2>
    @if ($client->deals->isEmpty())
        <p>No deals associated with this client.</p>
    @else
        <table>
            <thead>
                <tr><th>Deal</th><th>Status</th><th>Value</th></tr>
            </thead>
            <tbody>
                @foreach ($client->deals as $deal)
                    <tr>
                        <td>{{ $deal->name }}</td>
                        <td>{{ $deal->status->value }}</td>
                        <td>{{ number_format($deal->value, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Notes</h2>
    @if ($client->relatedNotes->isEmpty())
        <p>No notes recorded for this client.</p>
    @else
        @foreach ($client->relatedNotes as $note)
            <div class="note">
                <strong>{{ $note->title }}</strong>
                <span style="color:#6b7280;"> — {{ $note->created_at->format('M d, Y') }} by {{ $note->author->name }}</span>
                <p>{{ $note->content }}</p>
            </div>
        @endforeach
    @endif

    <h2>Statistics</h2>
    <table>
        <tr><th>Total Deals</th><td>{{ $client->deals->count() }}</td></tr>
        <tr><th>Won Deals</th><td>{{ $client->deals->filter(fn ($d) => $d->status->value === 'Won')->count() }}</td></tr>
        <tr><th>Total Revenue</th><td>{{ number_format($client->deals->filter(fn ($d) => $d->status->value === 'Won')->sum('value'), 2) }}</td></tr>
    </table>
</body>
</html>
