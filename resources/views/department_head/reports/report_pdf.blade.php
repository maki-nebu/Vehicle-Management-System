<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('message.department_vehicle_request_report') }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #1a1a2e; line-height: 1.4; font-size: 12px; }
        
        /* Header */
        .header { margin-bottom: 30px; border-bottom: 2px solid #1a1a2e; padding-bottom: 20px; }
        .company-name { font-size: 24px; font-weight: bold; text-transform: uppercase; margin: 0; }
        .department-name { font-size: 14px; color: #666; margin: 5px 0; }
        .report-title { font-size: 18px; font-weight: bold; margin-top: 15px; }
        .meta-info { font-size: 12px; color: #555; margin-top: 5px; }

        /* Summary Section */
        .summary-section { margin-bottom: 30px; }
        .summary-title { font-size: 16px; font-weight: bold; text-transform: uppercase; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 15px; }
        
        .summary-table { width: 100%; margin-bottom: 20px; }
        .summary-table td { padding: 5px; font-size: 13px; }
        .label { font-weight: bold; color: #555; width: 140px; }
        .value { font-weight: bold; color: #000; }

        /* Stats Boxes */
        .stats-boxes { width: 100%; margin-top: 10px; border-top: 1px solid #eee; padding-top: 15px; }
        .stat-box { display: inline-block; width: 30%; background: #f8f9fa; padding: 10px; border: 1px solid #ddd; text-align: center; margin-right: 2%; }
        .stat-box:last-child { margin-right: 0; }
        .stat-label { display: block; font-size: 11px; color: #666; text-transform: uppercase; margin-bottom: 5px; }
        .stat-value { display: block; font-size: 18px; font-weight: bold; }
        
        .text-success { color: #2e7d32; }
        .text-danger { color: #c62828; }
        .text-warning { color: #f57f17; }

        /* Report Table */
        .section-title { font-size: 15px; font-weight: bold; text-transform: uppercase; border-bottom: 2px solid #ccc; padding-bottom: 5px; margin-bottom: 10px; margin-top: 30px; }
        
        .report-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .report-table th { background: #f8f9fa; color: #000; font-weight: bold; text-transform: uppercase; font-size: 11px; padding: 10px 8px; text-align: left; border-bottom: 2px solid #000; }
        .report-table td { padding: 10px 8px; font-size: 12px; border-bottom: 1px solid #ddd; vertical-align: top; }
        
        .col-id { font-family: monospace; font-weight: bold; width: 50px; }
        .col-route { font-size: 11px; }
        .route-line { margin-bottom: 2px; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="company-name">{{ __('message.vehicle_management_system') }}</h1>
        <div class="department-name">{{ __('message.department_head_office') }}</div>
        <div class="report-title">{{ __('message.department_vehicle_request_report') }}</div>
        <div class="meta-info">{{ __('message.generated_on') }}: {{ date('F d, Y') }} | {{ __('message.generated_by') }}: {{ $stats['head_name'] }}</div>
    </div>

    <div class="summary-section">
        <div class="summary-title">{{ __('message.department_summary') }}</div>
        <table class="summary-table">
            <tr>
                <td class="label">{{ __('message.department_head') }}:</td>
                <td class="value">{{ $stats['head_name'] }}</td>
                <td class="label">{{ __('message.department') }}:</td>
                <td class="value">{{ $stats['department_name'] }}</td>
            </tr>
            <tr>
                <td class="label">{{ __('message.total_employees') }}:</td>
                <td class="value">{{ $stats['total_employees'] }}</td>
                <td class="label">{{ __('message.total_requests') }}:</td>
                <td class="value">{{ $stats['total_requests'] }}</td>
            </tr>
        </table>

        <!-- We use a table for layout in PDF for stats boxes to ensure alignment -->
        <table style="width: 100%; margin-top: 15px; border-top: 1px solid #eee; padding-top: 15px;">
            <tr>
                <td style="width: 33%; padding-right: 10px;">
                    <div style="background: #f8f9fa; border: 1px solid #ddd; padding: 10px; text-align: center;">
                        <span class="stat-label">{{ __('message.approved') }}</span>
                        <div class="stat-value text-success">{{ $stats['approved'] }}</div>
                    </div>
                </td>
                <td style="width: 33%; padding-right: 10px;">
                    <div style="background: #f8f9fa; border: 1px solid #ddd; padding: 10px; text-align: center;">
                        <span class="stat-label">{{ __('message.rejected') }}</span>
                        <div class="stat-value text-danger">{{ $stats['rejected'] }}</div>
                    </div>
                </td>
                <td style="width: 33%;">
                    <div style="background: #f8f9fa; border: 1px solid #ddd; padding: 10px; text-align: center;">
                        <span class="stat-label">{{ __('message.pending') }}</span>
                        <div class="stat-value text-warning">{{ $stats['pending'] }}</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">{{ __('message.request_details') }}</div>

    <table class="report-table">
        <thead>
            <tr>
                <th>{{ __('message.id') }}</th>
                <th>{{ __('message.employee') }}</th>
                <th>{{ __('message.route_details') }}</th>
                <th>{{ __('message.date') }}</th>
                <th>{{ __('message.purpose') }}</th>
                <th>{{ __('message.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
            <tr>
                <td class="col-id">#{{ $request->id }}</td>
                <td>{{ $request->employee->name ?? 'Unknown' }}</td>
                <td class="col-route">
                    <div class="route-line">{{ __('message.to') }}: {{ $request->end_location ?? $request->destination ?? 'N/A' }}</div>
                    <div class="route-line" style="color: #666;">{{ __('message.from') }}: {{ $request->start_location ?? 'N/A' }}</div>
                </td>
                <td>{{ $request->start_at ? \Carbon\Carbon::parse($request->start_at)->format('M d, Y') : '-' }}</td>
                <td style="font-style: italic; color: #555;">{{ Str::limit($request->purpose, 60) }}</td>
                <td style="font-weight: bold; text-transform: uppercase;">
                    @if($request->dept_head_status == 'approved')
                        <span class="text-success">{{ __('message.approved') }}</span>
                    @elseif($request->dept_head_status == 'rejected')
                        <span class="text-danger">{{ __('message.rejected') }}</span>
                    @else
                        <span class="text-warning">{{ __('message.pending') }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px; color: #999;">{{ __('message.no_data_found') }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        {{ __('message.department_vehicle_request_report') }} | {{ __('message.page') }} <span class="page-number">1</span>
    </div>
</body>
</html>
