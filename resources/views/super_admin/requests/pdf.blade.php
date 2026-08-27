<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bureau Request Details</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 20px; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details-table th, .details-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .details-table th { background-color: #f2f2f2; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .status-approved { color: green; font-weight: bold; }
        .status-rejected { color: red; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }
        .status-completed { color: blue; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Vehicle Management System</h2>
        <h3>Bureau Request Details</h3>
    </div>

    <div class="title">Request Information</div>
    <table class="details-table">
        <tr>
            <th>Bureau Name</th>
            <td>{{ $request->company_name }}</td>
        </tr>
        <tr>
            <th>Admin Name</th>
            <td>{{ $request->admin_name }}</td>
        </tr>
        <tr>
            <th>Contact Email</th>
            <td>{{ $request->company_email }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                <span class="status-{{ strtolower($request->status) }}">
                    {{ $request->status }}
                </span>
            </td>
        </tr>
        <tr>
            <th>Date Requested</th>
            <td>{{ $request->created_at->format('d M Y, h:i A') }}</td>
        </tr>
        @if($request->rejection_reason)
        <tr>
            <th>Rejection Reason</th>
            <td>{{ $request->rejection_reason }}</td>
        </tr>
        @endif
    </table>

    <div style="font-size: 10px; text-align: center; margin-top: 30px; color: #777;">
        Generated on {{ now()->format('d M Y, h:i A') }}
    </div>

    @if(isset($print) && $print)
    <script>
        window.onload = function() { window.print(); }
    </script>
    @endif
</body>
</html>
