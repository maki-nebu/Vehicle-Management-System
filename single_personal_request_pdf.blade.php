<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Personal Request Details - #{{ $request->id }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: bold; color: #0f172a; text-transform: uppercase; }
        .report-title { font-size: 18px; color: #64748b; margin-top: 5px; }
        
        .section { margin-bottom: 25px; }
        .section-title { font-size: 14px; font-weight: bold; color: #0f172a; text-transform: uppercase; border-left: 4px solid #facc15; padding-left: 10px; margin-bottom: 15px; background: #f8fafc; padding-top: 5px; padding-bottom: 5px; }
        
        .info-grid { width: 100%; border-collapse: collapse; }
        .info-label { width: 30%; font-weight: bold; color: #64748b; font-size: 12px; padding: 8px 0; border-bottom: 1px solid #f1f5f9; }
        .info-value { width: 70%; color: #1e293b; font-size: 13px; padding: 8px 0; border-bottom: 1px solid #f1f5f9; }
        
        .status-box { display: inline-block; padding: 6px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .status-pending { background: #fef3c7; color: #92400e; }
        
        .purpose-box { background: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; border-radius: 8px; font-style: italic; color: #334155; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Vehicle Management System</div>
        <div class="report-title">Personal Vehicle Request Documentation</div>
    </div>

    <div class="section">
        <div class="section-title">Request Overview</div>
        <table class="info-grid">
            <tr>
                <td class="info-label">Request ID</td>
                <td class="info-value">#{{ $request->id }}</td>
            </tr>
            <tr>
                <td class="info-label">Submission Date</td>
                <td class="info-value">{{ $request->created_at->format('m/d/Y h:i A') }}</td>
            </tr>
            <tr>
                <td class="info-label">Current Status</td>
                <td class="info-value">
                    <div class="status-box status-{{ $request->status ?? 'pending' }}">
                        {{ $request->status ?? 'PENDING' }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Initiator Details (Dept Head)</div>
        <table class="info-grid">
            <tr>
                <td class="info-label">Full Name</td>
                <td class="info-value">{{ Auth::guard('department_head')->user()->name }}</td>
            </tr>
            <tr>
                <td class="info-label">Position</td>
                <td class="info-value">Department Head</td>
            </tr>
            <tr>
                <td class="info-label">Department</td>
                <td class="info-value">{{ Auth::guard('department_head')->user()->department }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Trip Logistics</div>
        <table class="info-grid">
            <tr>
                <td class="info-label">Origin (From)</td>
                <td class="info-value">{{ $request->start_location }}</td>
            </tr>
            <tr>
                <td class="info-label">Destination (To)</td>
                <td class="info-value">{{ $request->end_location ?? $request->destination }}</td>
            </tr>
            <tr>
                <td class="info-label">Scheduled Date</td>
                <td class="info-value">{{ \Carbon\Carbon::parse($request->start_at)->format('m/d/Y') }}</td>
            </tr>
            <tr>
                <td class="info-label">Time</td>
                <td class="info-value">{{ \Carbon\Carbon::parse($request->start_at)->format('h:i A') }}</td>
            </tr>
            <tr>
                <td class="info-label">Passengers</td>
                <td class="info-value">{{ $request->passengers }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Purpose of Trip</div>
        <div class="purpose-box">
            {{ $request->purpose }}
        </div>
    </div>

    @if($request->status == 'rejected')
    <div class="section">
        <div class="section-title">Admin Feedback</div>
        <div class="purpose-box" style="border-color: #fee2e2; color: #991b1b;">
            <strong>Reason:</strong> {{ $request->admin_rejection_reason ?? 'No reason provided.' }}
        </div>
    </div>
    @endif

    @if($request->status == 'approved' && $request->driver)
    <div class="section">
        <div class="section-title">Assigned Resources</div>
        <table class="info-grid">
            <tr>
                <td class="info-label">Assigned Driver</td>
                <td class="info-value">{{ $request->driver->name }}</td>
            </tr>
            <tr>
                <td class="info-label">Assigned Vehicle</td>
                <td class="info-value">{{ $request->vehicle->name ?? 'N/A' }} ({{ $request->vehicle->plate_number ?? 'N/A' }})</td>
            </tr>
        </table>
    </div>
    @endif

    <div class="footer">
        Generated by Department Head System on {{ date('m/d/Y h:i A') }} | Page 1
    </div>
</body>
</html>
