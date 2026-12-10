<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { color: #666; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f0f0f0; text-align: left; }
        th, td { border: 1px solid #ccc; padding: 5px; vertical-align: top; }
        .num { text-align: center; }
    </style>
</head>
<body>
    <h1>ClientConnect CRM: Customer Report</h1>
    <div class="meta">
        Date range: {{ $from ?: 'Any' }} to {{ $to ?: 'Any' }}<br>
        Total customers: {{ $rows->count() }}<br>
        Generated: {{ $generatedAt->format('d M Y, h:i A') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>ID Number</th>
                <th>Phone</th>
                <th>Address</th>
                <th class="num">Interactions</th>
                <th class="num">Tickets</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->id_number }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->address }}</td>
                    <td class="num">{{ $customer->interactions_count }}</td>
                    <td class="num">{{ $customer->tickets_count }}</td>
                    <td>{{ $customer->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="9">No customers match these filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>