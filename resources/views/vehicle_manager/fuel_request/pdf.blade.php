<!DOCTYPE html>
<html>
<head>
    <title>Fuel Request Detail - #{{ $fuel_request->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1a1a2e; padding-bottom: 10px; }
        .section-title { background: #f4f4f4; padding: 5px 10px; font-weight: bold; margin-top: 20px; border-left: 4px solid #1a1a2e; }
        .info-table { width: 100%; margin-top: 10px; }
        .info-table td { padding: 8px; vertical-align: top; }
        .label { font-weight: bold; color: #666; width: 30%; }
        .value { color: #000; }
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #888; border-top: 1px solid #ddd; padding-top: 10px; }
        .status-badge { padding: 4px 8px; border-radius: 4px; font-weight: bold; text-transform: uppercase; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="header">
        <h2>FUEL REQUEST AUTHORIZATION</h2>
        <p>Reference ID: #{{ $fuel_request->id }} | Generated: {{ date('M d, Y') }}</p>
    </div>

    <div class="section-title">Request Information</div>
    <table class="info-table">
        <tr>
            <td class="label">Driver Name:</td>
            <td class="value">{{ $fuel_request->driver->name ?? 'N/A' }}</td>
            <td class="label">Vehicle Plate:</td>
            <td class="value">{{ $fuel_request->car->plate_number ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Fuel Amount:</td>
            <td class="value">{{ $fuel_request->liters_requested }} Liters</td>
            <td class="label">Current Level:</td>
            <td class="value">{{ $fuel_request->current_fuel_level ?? '0' }}%</td>
        </tr>
        <tr>
            <td class="label">Request Status:</td>
            <td class="value">
                <span class="status-badge status-{{ strtolower($fuel_request->status) }}">
                    {{ ucfirst($fuel_request->status) }}
                </span>
            </td>
            <td class="label">Requested Date:</td>
            <td class="value">{{ $fuel_request->created_at->format('M d, Y h:i A') }}</td>
        </tr>
    </table>

    <div class="section-title">Assignment & Approval</div>
    <table class="info-table">
        <tr>
            <td class="label">Assigned Fuel Manager:</td>
            <td class="value">{{ $fuel_request->fuelActorEmployee->name ?? 'Not Assigned' }}</td>
        </tr>
        @if($fuel_request->status == 'rejected')
        <tr>
            <td class="label">Rejection Reason:</td>
            <td class="value" style="color: red;">{{ $fuel_request->rejection_reason }}</td>
        </tr>
        @endif
        @if($fuel_request->reason)
        <tr>
            <td class="label">Driver's Note:</td>
            <td class="value" style="font-style: italic;">"{{ $fuel_request->reason }}"</td>
        </tr>
        @endif
    </table>

    <div class="footer">
        This is an electronically generated document authorized by the Vehicle Management System.
        <br>&copy; {{ date('Y') }} Smart City Development. All Rights Reserved.
    </div>
</body>
</html>
