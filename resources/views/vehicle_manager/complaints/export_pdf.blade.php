<!DOCTYPE html>
<html>
<head>
    <title>Complaints List Report</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; font-size: 11px; text-align: left; }
        th { background-color: #0f172a; color: #facc15; }
        h2 { text-align: center; color: #0f172a; }
        .meta { font-size: 12px; margin-bottom: 20px; text-align: right; color: #666; }
    </style>
</head>
<body>
    <h2>Complaints List Report</h2>
    <div class="meta">
        Generated on: {{ date('Y-m-d H:i') }}
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>From</th>
                <th>Role</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->id }}</td>
                <td>{{ $row->subject }}</td>
                <td>{{ $row->complainer->name ?? 'Unknown' }}</td>
                <td>{{ class_basename($row->complainer_type) }}</td>
                <td>{{ strtoupper($row->priority) }}</td>
                <td>{{ strtoupper(str_replace('_', ' ', $row->status)) }}</td>
                <td>{{ $row->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if(isset($print) && $print)
    <script>
        window.onload = function() { window.print(); }
    </script>
    @endif
</body>
</html>
