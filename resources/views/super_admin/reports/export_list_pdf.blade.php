<!DOCTYPE html>
<html>
<head>
    <title>{{ $company_name }} - Reports List</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; line-height: 1.4; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        table th { background: #f2f2f2; font-weight: bold; }
        .status-badge { font-weight: bold; text-transform: uppercase; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ strtoupper($company_name) }} - SUBMITTED REPORTS</h2>
        <small>Generated on {{ now()->format('Y-m-d H:i:s') }}</small>
    </div>

    <table>
        <thead>
            <tr>
                <th>Reference No</th>
                <th>Report Type</th>
                <th>Submission Date</th>
                <th>Status</th>
                <th>Admin Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
            <tr>
                <td>{{ $report->reference_no }}</td>
                <td>{{ ucwords(str_replace('_', ' ', $report->report_type)) }}</td>
                <td>{{ $report->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    {{ $report->reply ? 'REPLIED' : 'PENDING' }}
                </td>
                <td>{{ \Illuminate\Support\Str::limit($report->admin_remarks, 50) ?: 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">No reports found matching criteria.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if(isset($print) && $print)
    <script>
        window.onload = function() { window.print(); }
    </script>
    @endif
</body>
</html>
