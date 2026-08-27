<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Roles List</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    @if(isset($type) && $type == 'html')
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #0f172a; color: #fff; border: none; cursor: pointer; border-radius: 5px;">Print Document</button>
        <a href="{{ url()->previous() }}" style="padding: 10px 20px; background: #e2e8f0; color: #1e293b; text-decoration: none; border-radius: 5px; margin-left: 10px;">Back</a>
    </div>
    @endif

    <h2>System Roles</h2>
    <p><strong>Generated On:</strong> {{ \Carbon\Carbon::now()->format('Y-m-d H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Role Name</th>
                <th>Guard</th>
                <th>Permissions Count</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $role)
            <tr>
                <td>{{ $role->id }}</td>
                <td>{{ $role->name }}</td>
                <td>{{ $role->guard_name }}</td>
                <td>{{ $role->permissions->count() }}</td>
                <td>{{ \Carbon\Carbon::parse($role->created_at)->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
