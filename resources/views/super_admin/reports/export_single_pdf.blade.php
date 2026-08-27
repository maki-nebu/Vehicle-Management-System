<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Report - {{ $report->reference_no }}</title>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 13px; line-height: 1.6; color: #1e293b; margin: 0; padding: 0; }
        .container { padding: 30px; }
        
        /* Header Styling */
        .header-table { width: 100%; border-bottom: 2px solid #0f172a; padding-bottom: 20px; margin-bottom: 30px; }
        .logo-text { font-size: 28px; font-weight: bold; color: #0f172a; margin: 0; }
        .sub-logo-text { font-size: 14px; color: #64748b; margin-top: 5px; text-transform: uppercase; letter-spacing: 1px; }
        .reference-box { text-align: right; }
        .ref-label { font-size: 10px; color: #94a3b8; text-transform: uppercase; font-weight: bold; }
        .ref-value { font-size: 18px; font-weight: bold; color: #0f172a; }

        /* Meta Information Grid */
        .info-grid { width: 100%; margin-bottom: 40px; }
        .info-cell { width: 50%; vertical-align: top; padding: 10px; background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 8px; }
        .info-label { font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: bold; margin-bottom: 4px; }
        .info-value { font-size: 14px; color: #0f172a; font-weight: bold; }

        /* Section Styling */
        .section-header { background: #0f172a; color: #ffffff; padding: 10px 15px; font-size: 14px; font-weight: bold; border-radius: 6px; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px; }
        .section-body { margin-bottom: 35px; padding: 0 5px; }

        /* Stats Blocks (Grid Simulation) */
        .stats-table { width: 100%; margin-bottom: 25px; border-collapse: separate; border-spacing: 10px; margin: -10px; }
        .stat-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 15px; text-align: center; }
        .stat-card-label { font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: bold; margin-bottom: 8px; }
        .stat-card-value { font-size: 18px; color: #1e293b; font-weight: bold; }

        /* General Table */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .data-table th { background: #f1f5f9; color: #475569; font-size: 11px; text-transform: uppercase; padding: 12px 15px; text-align: left; border-bottom: 2px solid #e2e8f0; }
        .data-table td { padding: 12px 15px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }

        /* Bubbles & Papers */
        .paper { background: #ffffff; border: 1px solid #e2e8f0; padding: 20px; border-radius: 12px; line-height: 1.8; color: #334155; }
        .remarks-bubble { background: #f0f9ff; border-left: 4px solid #0ea5e9; padding: 15px 20px; border-radius: 0 12px 12px 0; font-size: 14px; font-style: italic; color: #0369a1; }
        
        /* Reply Section */
        .reply-container { background: #f0fdf4; border: 1px solid #dcfce7; border-radius: 15px; padding: 25px; margin-top: 20px; }
        .reply-title { color: #166534; font-size: 16px; font-weight: bold; margin-bottom: 10px; display: block; }
        .reply-text { font-size: 15px; color: #14532d; line-height: 1.8; }
        
        /* Footer/Signatures */
        .signatures { margin-top: 60px; width: 100%; }
        .signature-line { border-top: 1px solid #cbd5e1; width: 220px; margin-bottom: 10px; }
        .signature-text { font-size: 12px; color: #64748b; font-weight: bold; }

        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 10px; color: #94a3b8; padding: 20px; border-top: 1px solid #f1f5f9; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td>
                    <h1 class="logo-text">{{ strtoupper($report->company_name) }}</h1>
                    <div class="sub-logo-text">Bureau of Transport & Communication • Official Performance Report</div>
                </td>
                <td class="reference-box">
                    <div class="ref-label">Reference ID</div>
                    <div class="ref-value">#{{ $report->reference_no }}</div>
                </td>
            </tr>
        </table>

        <!-- Metadata Section -->
        <table class="info-grid" cellpadding="0" cellspacing="10">
            <tr>
                <td class="info-cell">
                    <div class="info-label">Report Category</div>
                    <div class="info-value">{{ ucwords(str_replace('_', ' ', $report->report_type)) }} Report</div>
                </td>
                <td class="info-cell">
                    <div class="info-label">Period Covered</div>
                    <div class="info-value">
                        @if(isset($report->filters['start_date']) && isset($report->filters['end_date']))
                            {{ $report->filters['start_date'] }} to {{ $report->filters['end_date'] }}
                        @else
                            Full Operations Cycle (All Time)
                        @endif
                    </div>
                </td>
            </tr>
            <tr>
                <td class="info-cell">
                    <div class="info-label">Report Lead / Submitter</div>
                    <div class="info-value">{{ $report->created_by }}</div>
                </td>
                <td class="info-cell">
                    <div class="info-label">Generated Date</div>
                    <div class="info-value">{{ $report->created_at->format('F d, Y • h:i A') }}</div>
                </td>
            </tr>
        </table>

        <!-- Statistics Section -->
        <div class="section-header">Performance Analytics Summary</div>
        <div class="section-body">
            @php
                $statsData = $report->stats;
                if (is_string($statsData)) $statsData = json_decode($statsData, true);
            @endphp
            @if(is_array($statsData))
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Data Indicator</th>
                            <th style="text-align: right;">Metric Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statsData as $label => $value)
                            @if(\Illuminate\Support\Str::contains(strtolower($label), ['completed', 'resolved', 'awaiting'])) @continue @endif
                            <tr>
                                <td style="font-weight: bold; color: #1e293b;">{{ ucwords(str_replace('_', ' ', $label)) }}</td>
                                <td style="text-align: right; font-size: 15px; font-weight: bold; color: #2563eb;">
                                    {{ is_numeric($value) ? number_format($value) : $value }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="text-align: center; padding: 20px; color: #94a3b8;">Analytics data is not available for this report type.</div>
            @endif
        </div>

        <!-- Description Section -->
        <div class="section-header">Executive Description & Context</div>
        <div class="section-body">
            <div class="paper">
                {{ $report->description }}
            </div>
        </div>

        <!-- Admin Remarks -->
        <div class="section-header">Internal Administrative Remarks</div>
        <div class="section-body">
            <div class="remarks-bubble">
                "{{ $report->admin_remarks ?: 'No additional administrative remarks were documented for this report.' }}"
            </div>
        </div>

        <!-- Response Section (If exists) -->
        @if($report->reply)
        <div class="section-header" style="background: #166534;">Official Super Admin Final Assessment</div>
        <div class="section-body">
            <div class="reply-container">
                <span class="reply-title">Authorized Response</span>
                <div class="reply-text">
                    {!! nl2br(e($report->reply)) !!}
                </div>
                <div style="margin-top: 15px; font-size: 11px; text-align: right; color: #166534; font-weight: bold;">
                    Response Authenticated on: {{ $report->replied_at->format('F d, Y') }}
                </div>
            </div>
        </div>
        @endif

        <!-- Footer / Signatures -->
        <table class="signatures">
            <tr>
                <td style="width: 50%;">
                    <div class="signature-line"></div>
                    <div class="signature-text">PREPARED BY (Bureau Admin)</div>
                    <div style="font-size: 11px;">{{ $report->created_by }}</div>
                </td>
                <td style="width: 50%; text-align: right;">
                    <div class="signature-line" style="margin-left: auto;"></div>
                    <div class="signature-text">AUTHORIZED BY (Super Admin)</div>
                    <div style="font-size: 11px;">ITDB Central Administration</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Digital Signature Verified • Generated by {{ config('app.name') }} Secure System • Page 1 of 1
        <br>Auth Print ID: SEC-{{ strtoupper(hash('crc32', $report->id . now())) }} • Time: {{ now()->format('Y-m-d H:i:s') }}
    </div>

    @if(isset($print) && $print)
    <script>window.onload = function() { window.print(); }</script>
    @endif
</body>
</html>
