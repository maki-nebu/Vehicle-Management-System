<!DOCTYPE html>
<html>
<head>
    <title>My Complaints Export</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #334155; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #0f172a; padding-bottom: 15px; }
        .header h1 { margin: 0; color: #0f172a; font-size: 20px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #0f172a; color: #facc15; text-align: left; padding: 12px 10px; text-transform: uppercase; font-size: 10px; }
        td { padding: 10px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        .priority-high { color: #ef4444; font-weight: bold; }
        .priority-medium { color: #f59e0b; font-weight: bold; }
        .priority-low { color: #64748b; font-weight: bold; }
        .status-badge { font-weight: bold; font-size: 9px; text-transform: uppercase; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>My Complaints Report</h1>
        <p>Generated on: {{ date('F d, Y H:i A') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="5%">ID</th>
                <th width="15%">Date</th>
                <th width="40%">Subject</th>
                <th width="15%">Priority</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $complaint)
            <tr>
                <td>#{{ $complaint->id }}</td>
                <td>{{ $complaint->created_at->format('M d, Y') }}</td>
                <td>
                    <strong>{{ $complaint->subject }}</strong><br>
                    <small style="color: #64748b;">{{ Str::limit($complaint->message, 80) }}</small>
                </td>
                <td class="priority-{{ $complaint->priority }}">{{ ucfirst($complaint->priority) }}</td>
                <td class="status-badge">{{ str_replace('_', ' ', $complaint->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        Vehicle Management System | Official Feedback Export
    </div>
</body>
</html>
