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
        .section-title { font-size: 14px; font-weight: bold; background: #f8fafc; padding: 8px 12px; border-left: 4px solid #facc15; margin-bottom: 10px; text-transform: uppercase; color: #0f172a; }
        
        .row { display: table; width: 100%; border-collapse: collapse; }
        .col { display: table-cell; width: 50%; padding: 5px 0; vertical-align: top; }
        
        .label { font-size: 11px; font-weight: bold; color: #64748b; text-transform: uppercase; }
        .value { font-size: 13px; font-weight: bold; color: #1e293b; }
        
        .badge { display: inline-block; padding: 3px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; color: #fff; text-transform: uppercase; }
        .badge-pending { background: #f59e0b; }
        .badge-in-progress { background: #0ea5e9; }
        .badge-resolved { background: #10b981; }
        .badge-high { background: #ef4444; }
        
        .message-box { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 15px; border-radius: 8px; font-size: 13px; margin-top: 10px; color: #334155; }
        
        .replies { margin-top: 20px; }
        .reply-item { border-left: 2px solid #e2e8f0; padding-left: 15px; margin-bottom: 15px; }
        .reply-meta { font-size: 11px; color: #64748b; margin-bottom: 5px; }
        .reply-author { font-weight: bold; color: #0f172a; }
        
        .footer { position: fixed; bottom: -30px; left: 0; right: 0; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }

        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Complaint Detail Report</h1>
        <p>Reference: #COMP-{{ str_pad($complaint->id, 5, '0', STR_PAD_LEFT) }} | Date: {{ $complaint->created_at->format('d M Y, h:i A') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Admin Information (Complainant)</div>
        <div class="row">
            <div class="col">
                <div class="label">Admin Name:</div>
                <div class="value">{{ $complaint->complainer->name ?? 'N/A' }}</div>
            </div>
            <div class="col">
                <div class="label">Company Name:</div>
                <div class="value">{{ $complaint->complainer->company_name ?? 'N/A' }}</div>
            </div>
        </div>
        <div class="row" style="margin-top: 10px;">
            <div class="col">
                <div class="label">Email:</div>
                <div class="value">{{ $complaint->complainer->email ?? 'N/A' }}</div>
            </div>
            <div class="col">
                <div class="label">Phone:</div>
                <div class="value">{{ $complaint->complainer->phone ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Ticket Status</div>
        <div class="row">
            <div class="col">
                <div class="label">Priority Level:</div>
                <div class="value">
                    <span class="badge {{ $complaint->priority == 'high' ? 'badge-high' : '' }}" style="background: {{ $complaint->priority == 'high' ? '#ef4444' : '#cbd5e1' }}; color: {{ $complaint->priority == 'high' ? '#fff' : '#475569' }};">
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
        <div class="section-title">Complaint Content</div>
        <div style="margin-bottom: 10px;">
            <div class="label">Subject:</div>
            <div class="value" style="font-size: 16px; color: #0f172a;">{{ $complaint->subject }}</div>
        </div>
        <div class="label">Message:</div>
        <div class="message-box">
            {{ $complaint->message }}
        </div>
    </div>

    @if($complaint->replies->count() > 0)
    <div class="section">
        <div class="section-title">Communication thread ({{ $complaint->replies->count() }} Replies)</div>
        <div class="replies">
            @foreach($complaint->replies as $reply)
            <div class="reply-item">
                <div class="reply-meta">
                    <span class="reply-author">{{ $reply->replier->name ?? 'System User' }}</span> 
                    <span style="color: #94a3b8; margin-left: 5px;">({{ str_replace('App\\Models\\', '', $reply->replier_type) }})</span>
                    <span style="float: right;">{{ $reply->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div style="color: #334155; margin-top: 5px;">
                    {{ $reply->message }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="footer">
        Generated by Smart City Vehicle Management System | {{ date('d M Y, H:i') }} | Page 1 of 1
    </div>

    @if(isset($print) && $print)
    <script class="no-print">
        window.onload = function() { window.print(); }
    </script>
    @endif
</body>
</html>
