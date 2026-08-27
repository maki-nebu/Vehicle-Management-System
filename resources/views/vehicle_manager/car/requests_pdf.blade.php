<!DOCTYPE html>
<html>
<head>
    <title>Car Request Details - {{ $car->plate_number }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .vehicle-info { margin-bottom: 20px; padding: 10px; border: 1px solid #ddd; background: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #1a1a2e; color: white; }
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Vehicle Request History</h1>
        <p>Report Generated on {{ date('d M Y, H:i') }}</p>
    </div>

    <div class="vehicle-info">
        <strong>Vehicle:</strong> {{ $car->name }} ({{ $car->plate_number }}) | 
        <strong>Type:</strong> {{ $car->type }} | 
        <strong>Driver:</strong> {{ $car->driver->name ?? 'N/A' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Requester</th>
                <th>Purpose</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $index => $req)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $req->departmentHead->name ?? $req->employee->name ?? 'N/A' }}</td>
                <td>{{ $req->purpose }}</td>
                <td>{{ $req->end_location }}</td>
                <td>{{ $req->start_at->format('d M Y') }}</td>
                <td>{{ ucfirst($req->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
