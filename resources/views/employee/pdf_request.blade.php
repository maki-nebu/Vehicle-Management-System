<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .row { margin-bottom: 15px; }
        .label { font-weight: bold; width: 150px; display: inline-block; }
        .value { display: inline-block; }
        .footer { margin-top: 50px; font-size: 11px; color: #777; border-top: 1px solid #ccc; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Vehicle Request Form</h1>
        <p>Request #{{ $request->id }}</p>
    </div>
    <div class="row">
        <span class="label">Date:</span>
        <span class="value">{{ $request->created_at->format('M d, Y') }}</span>
    </div>
    <div class="row">
        <span class="label">From:</span>
        <span class="value">{{ $request->start_location }}</span>
    </div>
    <div class="row">
        <span class="label">To:</span>
        <span class="value">{{ $request->end_location }}</span>
    </div>
    <div class="row">
        <span class="label">Schedule:</span>
        <span class="value">{{ \Carbon\Carbon::parse($request->start_at)->format('M d, Y h:i A') }}</span>
    </div>
    <div class="row">
        <span class="label">Purpose:</span>
        <span class="value">{{ $request->purpose }}</span>
    </div>
    <div class="row">
        <span class="label">Status:</span>
        <span class="value" style="text-transform: uppercase;">{{ $request->status }}</span>
    </div>
    @if($request->dept_head_rejection_reason)
    <div class="row">
        <span class="label">Dept Head Rejection:</span>
        <span class="value" style="color: #991b1b;">{{ $request->dept_head_rejection_reason }}</span>
    </div>
    @endif
    @if($request->admin_rejection_reason)
    <div class="row">
        <span class="label">Admin Rejection:</span>
        <span class="value" style="color: #991b1b;">{{ $request->admin_rejection_reason }}</span>
    </div>
    @endif
    <div class="footer">
        Generated automatically by Vehicle Management System.
    </div>
</body>
</html>
