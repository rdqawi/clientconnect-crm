<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ticket Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { color: #666; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f0f0f0; text-align: left; }
        th, td { border: 1px solid #ccc; padding: 5px; vertical-align: top; }
    </style>
</head>
<body>
    <h1>ClientConnect CRM: Ticket Report</h1>
    <div class="meta">
        Date range: {{ $from ?: 'Any' }} to {{ $to ?: 'Any' }}<br>
        Status: {{ $status ? \App\Models\Ticket::STATUSES[$status] : 'All' }} |
        Priority: {{ $priority ? \App\Models\Ticket::PRIORITIES[$priority] : 'All' }}<br>
        Total tickets: {{ $rows->count() }}<br>
        Generated: {{ $generatedAt->format('d M Y, h:i A') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Assigned To</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ $ticket->title }}</td>
                    <td>{{ $ticket->customer->name }}</td>
                    <td>{{ \App\Models\Ticket::STATUSES[$ticket->status] ?? $ticket->status }}</td>
                    <td>{{ \App\Models\Ticket::PRIORITIES[$ticket->priority] ?? $ticket->priority }}</td>
                    <td>{{ $ticket->assignee?->name ?? 'Unassigned' }}</td>
                    <td>{{ $ticket->created_at->format('d M Y, h:i A') }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No tickets match these filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>