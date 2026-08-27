<!DOCTYPE html>
<html>
<head>
    <title>Fuel Card Request Details</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #1a1a2e; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #1a1a2e; margin: 0; text-transform: uppercase; font-size: 24px; }
        .section { margin-bottom: 20px; }
        .section-title { background: #f8f9fa; padding: 8px; border-left: 4px solid #f1c40f; font-weight: bold; text-transform: uppercase; font-size: 14px; margin-bottom: 10px; }
        .row { width: 100%; clear: both; }
        .col { float: left; width: 50%; }
        .label { color: #666; font-size: 12px; font-weight: bold; }
        .value { font-size: 14px; font-weight: bold; margin-bottom: 10px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 4px; color: white; font-size: 12px; }
        .badge-warning { background-color: #f1c40f; color: #000; }
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #dc3545; }
        .badge-info { background-color: #17a2b8; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 5px; }
        .clear { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Fuel Card Pickup Request</h1>
        <p>Reference: #{{ $fuelCard->code }} | Date: {{ $fuelCard->created_at->format('d M Y') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Status Overview</div>
        <div class="row">
            <div class="col">
                <div class="label">Current Status:</div>
                <div class="value">
                    @if($fuelCard->status === 'pending')
                        <span class="badge badge-warning">PENDING</span>
                    @elseif($fuelCard->status === 'approved')
                        <span class="badge badge-success">APPROVED</span>
                    @else
                        <span class="badge badge-danger">REJECTED</span>
                    @endif
                </div>
            </div>
            <div class="col">
                <div class="label">Amount:</div>
                <div class="value">{{ number_format($fuelCard->card_amount, 2) }} Birr</div>
            </div>
        </div>
        <div class="clear"></div>
    </div>

    <div class="section">
        <div class="section-title">Request Information</div>
        <div class="row">
            <div class="col">
                <div class="label">Request Code:</div>
                <div class="value">{{ $fuelCard->code }}</div>
            </div>
            <div class="col">
                <div class="label">Submitter Name:</div>
                <div class="value">{{ $fuelCard->submitter_name }}</div>
            </div>
        </div>
        <div class="clear"></div>

        <div class="row">
             <div class="col">
                <div class="label">Company / Bureau Name:</div>
                <div class="value">{{ $fuelCard->company_name ?? 'N/A' }}</div>
            </div>
            <div class="col">
                <div class="label">Confirmation:</div>
                <div class="value">{{ $fuelCard->received_confirmation ? 'CONFIRMED' : 'NOT CONFIRMED' }}</div>
            </div>
        </div>
        <div class="clear"></div>

        <div class="row">
            <div class="col">
                <div class="label">Created Date:</div>
                <div class="value">{{ $fuelCard->created_at->format('d M Y, h:i A') }}</div>
            </div>
        </div>
        <div class="clear"></div>
    </div>

    <div class="section">
        <div class="section-title">Personnel involved</div>
        <div class="row">
            <div class="col">
                <div class="label">Created By:</div>
                <div class="value">
                    @if($fuelCard->vehicleManager)
                        {{ $fuelCard->vehicleManager->name }} (Vehicle Manager)
                    @else
                        {{ $fuelCard->admin->name ?? 'N/A' }} (Admin)
                    @endif
                </div>
            </div>

            <div class="col">
                <div class="label">Assigned Director:</div>
                <div class="value">{{ $fuelCard->director->director_name ?? 'N/A' }}</div>
            </div>
        </div>
        <div class="clear"></div>
    </div>

    @if($fuelCard->director_notes)
    <div class="section">
        <div class="section-title">Processing Notes</div>
        <p style="font-style: italic;">"{{ $fuelCard->director_notes }}"</p>
    </div>
    @endif

    <div class="footer">
        Generated on {{ date('d M Y, h:i A') }} | Vehicle Management System
    </div>
</body>
</html>
