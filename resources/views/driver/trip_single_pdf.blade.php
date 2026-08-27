<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Trip Report - {{ $trip->vehicle->name ?? 'N/A' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #1e293b;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #1e293b;
            font-size: 28px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        .info-table td:first-child {
            background: #f8f9fa;
            font-weight: bold;
            width: 30%;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }
        .status-progress {
            background: #fef3c7;
            color: #92400e;
        }
        .status-pending {
            background: #dbeafe;
            color: #1e40af;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>TRIP REPORT</h1>
        <p>{{ date('F d, Y - h:i A') }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td>Trip ID</td>
            <td>#{{ $trip->id }}</td>
        </tr>
        <tr>
            <td>Vehicle</td>
            <td>{{ $trip->vehicle->name ?? 'N/A' }} ({{ $trip->vehicle->plate_number ?? 'N/A' }})</td>
        </tr>
        <tr>
            <td>Driver</td>
            <td>{{ Auth::guard('driver')->user()->name }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>
                @if($trip->trip_status == 'finished' || $trip->trip_status == 'completed')
                    <span class="status-badge status-completed">COMPLETED</span>
                @elseif($trip->trip_status == 'started')
                    <span class="status-badge status-progress">IN PROGRESS</span>
                @else
                    <span class="status-badge status-pending">PENDING</span>
                @endif
            </td>
        </tr>
        <tr>
            <td>Start Location</td>
            <td>{{ $trip->start_location ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td>Destination</td>
            <td>{{ $trip->end_location ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td>Start Time</td>
            <td>{{ $trip->trip_start_time ? \Carbon\Carbon::parse($trip->trip_start_time)->format('M d, Y h:i A') : '-' }}</td>
        </tr>
        <tr>
            <td>End Time</td>
            <td>{{ $trip->trip_end_time ? \Carbon\Carbon::parse($trip->trip_end_time)->format('M d, Y h:i A') : '-' }}</td>
        </tr>
        <tr>
            <td>Duration</td>
            <td>
                @if($trip->trip_start_time && $trip->trip_end_time)
                    @php
                        $start = \Carbon\Carbon::parse($trip->trip_start_time);
                        $end = \Carbon\Carbon::parse($trip->trip_end_time);
                        $diff = $end->diff($start);
                    @endphp
                    {{ $diff->h }} hours {{ $diff->i }} minutes
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td>Fuel Used</td>
            <td>{{ $trip->fuel_waste ? $trip->fuel_waste . ' Liters' : '-' }}</td>
        </tr>
        <tr>
            <td>Purpose</td>
            <td>{{ $trip->purpose ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
        <p>Vehicle Management System - Generated on {{ date('F d, Y') }}</p>
    </div>
</body>
</html>
