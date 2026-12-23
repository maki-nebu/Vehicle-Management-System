<!DOCTYPE html>
<html>
<head>
    <title>{{ $report->reference_no }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 14px; line-height: 1.5; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #ddd; padding-bottom: 20px; }
        .header h2 { margin: 0; color: #333; }
        .header h3 { margin: 5px 0 0; font-size: 16px; color: #666; }
        .meta { margin-bottom: 20px; background: #f9f9f9; padding: 15px; border-radius: 5px; }
        .section { margin-bottom: 30px; }
        .section-title { font-size: 16px; font-weight: bold; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-bottom: 15px; color: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th, table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        table th { background: #f2f2f2; font-weight: bold; width: 60%; }
        .audit { font-size: 11px; text-align: center; color: #999; margin-top: 50px; border-top: 1px solid #eee; padding-top: 10px; }
        .remarks-box { border: 1px solid #ddd; background: #fffbe6; padding: 15px; border-left: 5px solid #ffcc00; }
        .reply-box { border: 1px solid #ccffcc; background: #f0fdf4; padding: 15px; border-left: 5px solid #28a745; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ strtoupper($report->company_name) }}</h2>
        <h3>Bureau of Transport & Communication</h3>
    </div>

    <div class="meta">
        <strong>Report Reference:</strong> {{ $report->reference_no }}<br>
        <strong>Report Type:</strong> {{ ucwords(str_replace('_', ' ', $report->report_type)) }}<br>
        <strong>Period:</strong> 
        @if(isset($report->filters['start_date']) && isset($report->filters['end_date']))
            {{ $report->filters['start_date'] }} to {{ $report->filters['end_date'] }}
        @else
            All Time
        @endif
        <br>
        <strong>Submission Date:</strong> {{ $report->created_at->format('F d, Y h:i A') }}
    </div>

    <div class="section">
        <div class="section-title">EXECUTIVE SUMMARY (Statistics)</div>
        <table>
            <thead>
                <tr>
                    <th>Metric</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $statsData = $report->stats;
                    if (is_string($statsData)) {
                        $statsData = json_decode($statsData, true);
                    }
                @endphp
                @if(is_array($statsData))
                    @foreach($statsData as $label => $value)
                        @if(\Illuminate\Support\Str::contains(strtolower($label), 'completed')) @continue @endif
                        <tr>
                            <td>{{ ucwords(str_replace('_', ' ', $label)) }}</td>
                            <td>{{ is_numeric($value) ? number_format($value) : $value }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr><td colspan="2">No statistics available.</td></tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">ADMIN REMARKS</div>
        <div class="remarks-box">
            {{ $report->admin_remarks ?: 'No additional remarks provided by the administrator.' }}
        </div>
    </div>

    <div class="section">
        <div class="section-title">REPORT DESCRIPTION</div>
        <p>{{ $report->description }}</p>
    </div>

    @if($report->reply)
    <div class="section">
        <div class="section-title">SUPER ADMIN RESPONSE</div>
        <div class="reply-box">
            <p><strong>Response:</strong><br> {!! nl2br(e($report->reply)) !!}</p>
            <hr style="border:0; border-top:1px dashed #ccc;">
            <small>Replied on: {{ $report->replied_at->format('F d, Y h:i A') }}</small>
        </div>
    </div>
    @endif

    <div class="audit">
        System Generated Report • Authenticated by {{ config('app.name') }} Secure System • Generated on {{ now()->format('Y-m-d H:i:s') }}
        <br>User: {{ \Illuminate\Support\Facades\Auth::guard('super_admin')->user()->name }}
    </div>
    @if(isset($print) && $print)
    <script>
        window.onload = function() { window.print(); }
    </script>
    @endif
</body>
</html>
