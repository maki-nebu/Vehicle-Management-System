<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $companyName }} - Bureau Numeric Report</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 13px; margin: 0; padding: 24px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 26px; border-bottom: 2px solid #1e293b; padding-bottom: 14px; }
        .header h1 { color: #0f172a; margin: 0; font-size: 22px; text-transform: uppercase; }
        .header p { margin: 5px 0; color: #64748b; }
        .status-box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px 16px; margin-bottom: 22px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px 14px; text-align: left; }
        th { background-color: #1e293b; color: #facc15; font-weight: bold; text-transform: uppercase; font-size: 11.5px; }
        tr:nth-child(even) td { background-color: #f8fafc; }
        .num-cell { font-weight: bold; font-size: 15px; color: #0f172a; text-align: center; width: 110px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 18px; text-align: right;">
        <button onclick="window.close()" style="padding: 8px 18px; cursor: pointer; background: #475569; color: white; border: none; border-radius: 6px;">Close</button>
    </div>

    <div class="header">
        <h1>{{ $companyName }}</h1>
        <p>Bureau Numeric Information Report</p>
        <p>Generated on: {{ date('F d, Y h:i A') }}</p>
    </div>

    <div class="status-box">
        <strong>System Activity:</strong>
        @if($daysInactive >= 21 || ($inactivityAlert && $inactivityAlert->status === 'pending'))
            Inactive ({{ $daysInactive }} days)
        @else
            Active
        @endif
        &bull; <strong>Last Used:</strong> {{ $lastActivity ? $lastActivity->format('d M Y, h:i A') : 'No activity recorded' }}
        @if($inactivityAlert && $inactivityAlert->status === 'responded' && $inactivityAlert->response_reason)
            <div style="margin-top: 6px;"><strong>Bureau Reason:</strong> {{ $inactivityAlert->response_reason }}</div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th>Category</th>
                <th style="text-align: center;">Total Number</th>
                <th>Breakdown</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>1</td><td>Departments</td><td class="num-cell">{{ $stats['departments'] }}</td><td>Registered bureau departments</td></tr>
            <tr><td>2</td><td>Department Heads</td><td class="num-cell">{{ $stats['heads'] }}</td><td>Assigned department heads</td></tr>
            <tr><td>3</td><td>Directors</td><td class="num-cell">{{ $stats['directors'] }}</td><td>Registered directors</td></tr>
            <tr><td>4</td><td>Employees</td><td class="num-cell">{{ $stats['employees'] }}</td><td>Total employees</td></tr>
            <tr><td>5</td><td>Drivers</td><td class="num-cell">{{ $stats['drivers'] }}</td><td>{{ $stats['drivers_available'] }} Available / {{ $stats['drivers_busy'] }} Busy</td></tr>
            <tr><td>6</td><td>Vehicles</td><td class="num-cell">{{ $stats['vehicles'] }}</td><td>{{ $stats['vehicles_active'] }} Active / {{ $stats['vehicles_available'] }} Available</td></tr>
            <tr><td>7</td><td>Total Trips</td><td class="num-cell">{{ $stats['trips'] }}</td><td>{{ $stats['trips_completed'] }} Completed / {{ $stats['trips_ongoing'] }} Ongoing / {{ $stats['trips_pending'] }} Scheduled or Pending</td></tr>
            <tr><td>8</td><td>Fuel Requests</td><td class="num-cell">{{ $stats['fuel_requests'] }}</td><td>Total logged fuel requests</td></tr>
        </tbody>
    </table>
</body>
</html>
