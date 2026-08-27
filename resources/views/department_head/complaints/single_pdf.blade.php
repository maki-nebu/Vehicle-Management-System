<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Complaint #{{ $complaint->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #0f172a; margin: 0; font-size: 22px; }
        .header p { margin: 5px 0 0; color: #666; font-size: 14px; }
        
        .section { margin-bottom: 25px; }
        .section-title { font-size: 14px; font-weight: bold; background: #f8fafc; padding: 8px 12px; border-left: 4px solid #facc15; margin-bottom: 15px; text-transform: uppercase; color: #0f172a; }
        
        .row { display: table; width: 100%; border-collapse: collapse; }
        .col { display: table-cell; width: 50%; padding: 5px 0; vertical-align: top; }
        
        .label { font-size: 10px; font-weight: bold; color: #94a3b8; text-transform: uppercase; margin-bottom: 3px; }
        .value { font-size: 13px; font-weight: bold; color: #1e293b; }
        
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: bold; color: #fff; text-transform: uppercase; }
        .badge-pending { background: #f59e0b; }
        .badge-in-progress { background: #3b82f6; }
        .badge-resolved { background: #10b981; }
        .badge-high { background: #ef4444; }
        .badge-medium { background: #f59e0b; }
        .badge-low { background: #64748b; }
        
        .message-box { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 20px; border-radius: 12px; font-size: 14px; color: #334155; margin-top: 10px; }
        
        .replies { margin-top: 20px; }
        .reply-item { border-left: 3px solid #cbd5e1; padding-left: 20px; margin-bottom: 20px; }
        .reply-meta { font-size: 11px; color: #64748b; margin-bottom: 8px; }
        .reply-content { font-size: 13px; color: #1e293b; background: #fff; border: 1px solid #f1f5f9; padding: 12px; border-radius: 8px; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="color: #0f172a;">Official Complaint Report</h1>
        <p>Reference: #CMP-{{ str_pad($complaint->id, 5, '0', STR_PAD_LEFT) }} | Issued on: {{ date('d M Y') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Submission Context</div>
        <div class="row">
            <div class="col">
                <div class="label">Submitted By (Dept Head):</div>
                <div class="value">{{ Auth::guard('department_head')->user()->name }}</div>
            </div>
            <div class="col">
                <div class="label">Date & Time:</div>
                <div class="value">{{ $complaint->created_at->format('d M Y, h:i A') }}</div>
            </div>
        </div>
        <div class="row" style="margin-top: 10px;">
            <div class="col">
                <div class="label">Priority Level:</div>
                <div class="value">
                    <span class="badge badge-{{ $complaint->priority }}">
                        {{ strtoupper($complaint->priority) }}
                    </span>
                </div>
            </div>
            <div class="col">
                <div class="label">Current Status:</div>
                <div class="value">
                    <span class="badge badge-{{ str_replace('_', '-', $complaint->status) }}">
                        {{ strtoupper(str_replace('_', ' ', $complaint->status)) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Complaint Statement</div>
        <div style="margin-bottom: 10px;">
            <div class="label">Subject Line:</div>
            <div class="value" style="font-size: 16px; color: #0f172a;">{{ $complaint->subject }}</div>
        </div>
        <div class="message-box">
            {{ $complaint->message }}
        </div>
    </div>

    @if($complaint->replies->count() > 0)
    <div class="section" style="page-break-before: auto;">
        <div class="section-title">Conversation Thread ({{ $complaint->replies->count() }} Responses)</div>
        <div class="replies">
            @foreach($complaint->replies as $reply)
            <div class="reply-item">
                <div class="reply-meta">
                    <strong style="color: #0f172a;">
                        {{ $reply->replier_type == 'App\Models\Admin' || $reply->replier_type == 'App\Models\SuperAdmin' ? 'Official Support' : $reply->replier->name }}
                    </strong>
                    <span style="float: right;">{{ $reply->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="reply-content">
                    {{ $reply->message }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="footer">
        Verified Digital Document | Generated by {{ config('app.name') }} on {{ date('d M Y, H:i:s') }}
    </div>
</body>
</html>
