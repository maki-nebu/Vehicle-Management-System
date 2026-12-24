<!DOCTYPE html>
<html>
<head>
    <title>Employee Requests Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; }
        .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .status-approved { background-color: #d1fae5; color: #065f46; }
        .status-rejected { background-color: #fee2e2; color: #991b1b; }
        .status-pending { background-color: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Employee Requests Report</h1>
        <p>Generated on: {{ date('Y-m-d H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Employee</th>
                <th>From</th>
                <th>To</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->id }}</td>
                <td>{{ $row->employee->name ?? 'N/A' }}</td>
                <td>{{ $row->start_location }}</td>
                <td>{{ $row->destination ?? $row->end_location }}</td>
                <td>{{ $row->purpose }}</td>
                <td>
                    <span class="status-badge status-{{ $row->dept_head_status ?? 'pending' }}">
                        {{ $row->dept_head_status ?? 'PENDING' }}
                    </span>
                </td>
                <td>{{ \Carbon\Carbon::parse($row->start_at)->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Page <script type="text/php">echo $PAGE_NUM . " of " . $PAGE_COUNT;</script>
    </div>
</body>
</html>
