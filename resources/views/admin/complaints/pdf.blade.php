<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Complaint #{{ $complaint->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #1a1a2e; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #1a1a2e; margin: 0; font-size: 22px; }
        .header p { margin: 5px 0 0; color: #666; font-size: 14px; }
        
        .section { margin-bottom: 25px; }
        .section-title { font-size: 14px; font-weight: bold; background: #f4f4f4; padding: 5px 10px; border-left: 4px solid #f1c40f; margin-bottom: 10px; text-transform: uppercase; }
        
        .row { display: table; width: 100%; border-collapse: collapse; }
        .col { display: table-cell; width: 50%; padding: 5px 0; vertical-align: top; }
        
        .label { font-size: 11px; font-weight: bold; color: #888; text-transform: uppercase; }
        .value { font-size: 13px; font-weight: bold; }
        
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; color: #fff; }
        .badge-pending { background: #FF9800; }
        .badge-in-progress { background: #2196F3; }
        .badge-resolved { background: #4CAF50; }
        .badge-high { background: #f44336; }
        
        .message-box { background: #f9f9f9; border: 1px solid #eee; padding: 15px; border-radius: 8px; font-size: 13px; margin-top: 10px; }
        
        .replies { margin-top: 20px; }
        .reply-item { border-left: 2px solid #ddd; padding-left: 15px; margin-bottom: 15px; }
        .reply-meta { font-size: 11px; color: #666; margin-bottom: 5px; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #aaa; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Complaint Report</h1>
        <p>ID: #{{ $complaint->id }} | Submitted: {{ $complaint->created_at->format('d M Y, h:i A') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Complainant Information</div>
        <div class="row">
            <div class="col">
                <div class="label">Name:</div>
                <div class="value">{{ $complaint->complainer->name ?? 'Unknown' }}</div>
            </div>
            <div class="col">
                <div class="label">Role:</div>
                <div class="value">{{ str_replace('App\\Models\\', '', $complaint->complainer_type) }}</div>
            </div>
        </div>
        @if($complaint->department)
        <div class="row">
            <div class="col">
                <div class="label">Department:</div>
                <div class="value">{{ $complaint->department->name }}</div>
            </div>
        </div>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Complaint Details</div>
        <div class="row">
            <div class="col">
                <div class="label">Priority:</div>
                <div class="value">
                    <span class="badge {{ $complaint->priority == 'high' ? 'badge-high' : '' }}" style="color: {{ $complaint->priority == 'high' ? '#fff' : '#333' }}; background: {{ $complaint->priority == 'high' ? '#f44336' : '#eee' }};">
                        {{ strtoupper($complaint->priority) }}
                    </span>
                </div>
            </div>
            <div class="col">
                <div class="label">Status:</div>
                <div class="value">
                    <span class="badge badge-{{ str_replace('_', '-', $complaint->status) }}">
                        {{ strtoupper(str_replace('_', ' ', $complaint->status)) }}
                    </span>
                </div>
            </div>
        </div>
        <div style="margin-top: 15px;">
            <div class="label">Subject:</div>
            <div class="value" style="font-size: 15px; color: #1a1a2e;">{{ $complaint->subject }}</div>
        </div>
        <div class="message-box">
            {{ $complaint->message }}
        </div>
    </div>

    @if($complaint->replies->count() > 0)
    <div class="section">
        <div class="section-title">Conversation History ({{ $complaint->replies->count() }} Replies)</div>
        <div class="replies">
            @foreach($complaint->replies as $reply)
            <div class="reply-item">
                <div class="reply-meta">
                    <strong>{{ $reply->replier->name ?? 'User' }}</strong> ({{ str_replace('App\\Models\\', '', $reply->replier_type) }})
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
        Generated by Vehicle Management System on {{ date('d M Y, H:i') }} | Page 1
    </div>
</body>
</html>
