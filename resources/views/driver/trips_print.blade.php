<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Trip History</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .logo { max-height: 60px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>My Trip History</h2>
        <p>Driver: {{ Auth::guard('driver')->user()->name }}</p>
        <p>Date: {{ date('M d, Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Vehicle</th>
                <th>Plate Number</th>
                <th>Status</th>
                <th>Duration</th>
                <th>Fuel Used</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trips as $trip)
            <tr>
                <td>{{ $trip->start_at ? \Carbon\Carbon::parse($trip->start_at)->format('Y-m-d') : '-' }}</td>
                <td>{{ $trip->trip_start_time ? \Carbon\Carbon::parse($trip->trip_start_time)->format('h:i A') : '-' }}</td>
                <td>{{ $trip->trip_end_time ? \Carbon\Carbon::parse($trip->trip_end_time)->format('h:i A') : '-' }}</td>
                <td>{{ $trip->vehicle->name ?? '-' }}</td>
                <td>{{ $trip->vehicle->plate_number ?? '-' }}</td>
                <td>{{ ucfirst($trip->trip_status) }}</td>
                <td>
                    @if($trip->trip_start_time && $trip->trip_end_time)
                        @php
                            $s = \Carbon\Carbon::parse($trip->trip_start_time);
                            $e = \Carbon\Carbon::parse($trip->trip_end_time);
                            $diff = $e->diff($s);
                        @endphp
                        {{ $diff->h }}h {{ $diff->i }}m
                    @else
                        -
                    @endif
                </td>
                <td>{{ $trip->fuel_waste ? $trip->fuel_waste . ' L' : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    @if(isset($print) && $print)
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
    @endif
</body>
</html>
