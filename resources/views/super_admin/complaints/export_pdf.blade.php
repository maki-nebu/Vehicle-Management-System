<!DOCTYPE html>
<html>
<head>
    <title>{{ __('message.complaints_messages') }}</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; font-size: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>{{ __('message.system_complaints_report') ?? 'System Complaints Report' }}</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Company</th>
                <th>Admin</th>
                <th>Subject</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->id }}</td>
                <td>{{ $row->complainer->company_name ?? 'N/A' }}</td>
                <td>{{ $row->complainer->name ?? 'Unknown' }}</td>
                <td>{{ $row->subject }}</td>
                <td>{{ ucfirst($row->priority) }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $row->status)) }}</td>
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
