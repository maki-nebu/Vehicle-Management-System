<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Complaints Record</title>
    <style>
        @page { margin: 1.5cm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.4; font-size: 11px; }
        .header { text-align: left; border-bottom: 2px solid #ef4444; padding-bottom: 15px; margin-bottom: 25px; display: table; width: 100%; }
        .logo-box { display: table-cell; vertical-align: middle; }
        .info-box { display: table-cell; text-align: right; vertical-align: middle; }
        .logo { font-size: 20px; font-weight: bold; color: #0f172a; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #f1f5f9; color: #0f172a; font-weight: bold; text-align: left; padding: 10px; border: 1px solid #cbd5e1; text-transform: uppercase; font-size: 9px; }
        td { padding: 10px; border: 1px solid #cbd5e1; vertical-align: top; }
        
        .priority { font-weight: bold; }
        .priority-high { color: #ef4444; }
        .priority-medium { color: #f59e0b; }
        .priority-low { color: #10b981; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 9px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        
        @if(isset($print) && $print)
        @media print {
            .no-print { display: none; }
        }
        @endif
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-box">
            <div class="logo">FEEDBACK RECORD</div>
            <div style="color: #64748b;">Vehicle Management System - Driver Portal</div>
        </div>
        <div class="info-box">
            <strong>Driver:</strong> {{ Auth::guard('driver')->user()->name }}<br>
            <strong>Date:</strong> {{ date('M d, Y') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Subject & Message</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Submitted Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>#{{ $row->id }}</td>
                <td>
                    <strong>{{ $row->subject }}</strong><br>
                    <div style="color: #475569; margin-top: 5px;">{{ Str::limit($row->message, 150) }}</div>
                </td>
                <td><span class="priority priority-{{ $row->priority }}">{{ strtoupper($row->priority) }}</span></td>
                <td>{{ strtoupper($row->status) }}</td>
                <td>{{ $row->created_at->format('Y-m-d') }}<br><small>{{ $row->created_at->format('h:i A') }}</small></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Official Record Document &copy; {{ date('Y') }} Support Team
    </div>

    @if(isset($print) && $print)
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
    @endif
</body>
</html>
