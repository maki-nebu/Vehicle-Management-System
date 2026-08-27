<!DOCTYPE html>
<html>
<head>
    <title>My Complaints Report</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #777; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .bg-danger { background-color: #ff4d4d; color: white; }
        .bg-warning { background-color: #ffc107; color: black; }
        .bg-success { background-color: #28a745; color: white; }
        .bg-info { background-color: #17a2b8; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Complaints History Report</h2>
        <p>Generated on: {{ now()->format('d M Y, h:i A') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Subject</th>
                <th>Priority</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->id }}</td>
                <td>{{ $row->created_at->format('d M Y') }}</td>
                <td>{{ $row->subject }}</td>
                <td>
                    @php
                        $priorityClass = $row->priority == 'high' ? 'bg-danger' : ($row->priority == 'medium' ? 'bg-warning' : 'bg-info');
                    @endphp
                    <span class="badge {{ $priorityClass }}">{{ $row->priority }}</span>
                </td>
                <td>{{ ucfirst($row->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Vehicle Management System. All rights reserved.
    </div>
</body>
</html>
