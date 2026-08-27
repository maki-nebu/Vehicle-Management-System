<!DOCTYPE html>
<html>
<head>
    <title>Fuel Actor Complaints List</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #0f172a; color: #facc15; }
        .header { text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>My Complaints Export</h2>
        <p>Generated on: {{ date('F d, Y H:i') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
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
                <td>{{ $row->subject }}</td>
                <td>{{ strtoupper($row->priority) }}</td>
                <td>{{ strtoupper($row->status) }}</td>
                <td>{{ $row->created_at->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if(isset($print) && $print)
    <script>window.onload = function() { window.print(); }</script>
    @endif
</body>
</html>
