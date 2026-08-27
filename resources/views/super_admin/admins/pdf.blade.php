<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Details</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 20px; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details-table th, .details-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .details-table th { background-color: #f2f2f2; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Vehicle Management System</h2>
        <h3>Admin Details</h3>
    </div>

    <div class="title">Personal Information</div>
    <table class="details-table">
        <tr>
            <th>Name</th>
            <td>{{ $admin->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $admin->email }}</td>
        </tr>
        <tr>
            <th>Company Name</th>
            <td>{{ $admin->company_name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Registered Date</th>
            <td>{{ $admin->created_at->format('d M Y, h:i A') }}</td>
        </tr>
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
