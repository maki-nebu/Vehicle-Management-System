<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $reference_no }}</title>
    <style>
        @font-face {
            font-family: 'Ebrima';
            font-style: normal;
            font-weight: normal;
            src: url("{{ str_replace('\\', '/', public_path('fonts/ebrima.ttf')) }}") format('truetype');
        }
        @font-face {
            font-family: 'Ebrima';
            font-style: normal;
            font-weight: bold;
            src: url("{{ str_replace('\\', '/', public_path('fonts/ebrimabd.ttf')) }}") format('truetype');
        }
        body { font-family: 'Ebrima', 'DejaVu Sans', sans-serif; font-size: 11.5px; color: #0f172a; line-height: 1.55; margin: 18px; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; border-bottom: 2px solid #1e293b; padding-bottom: 10px; }
        .header-table td { border: none; vertical-align: top; padding: 4px 0; }
        .title { font-size: 17px; font-weight: bold; text-transform: uppercase; margin: 0 0 3px 0; color: #0f172a; }
        .subtitle { font-size: 11.5px; color: #475569; margin: 0; }
        .letter-top { border-bottom: 2px solid #1e293b; padding-bottom: 10px; margin-bottom: 14px; }
        .letter-meta-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .letter-meta-table td { border: none; vertical-align: top; font-size: 11.5px; padding: 2px 0; }
        h4.sec-heading { font-size: 12.5px; font-weight: bold; margin: 12px 0 4px 0; color: #0f172a; }
        h3.sec-title { font-size: 12.5px; font-weight: bold; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; padding-bottom: 5px; margin: 16px 0 10px 0; color: #0f172a; }
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.data-table th, table.data-table td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; font-size: 10.5px; }
        table.data-table th { background: #1e293b; color: #facc15; text-transform: uppercase; font-size: 9.5px; }
        table.data-table tr:nth-child(even) td { background: #f8fafc; }
        table.summary-grid { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.summary-grid td { border: 1px solid #e2e8f0; padding: 7px 10px; font-size: 11px; width: 25%; }
        .label-cell { background: #f8fafc; font-weight: bold; color: #334155; }
        .letter-wrap p { margin: 0 0 8px 0; text-align: justify; }
        .remarks-box { background: #fffbeb; border-left: 4px solid #facc15; padding: 10px 14px; margin-top: 12px; }
        .signoff-grid { width: 100%; border-collapse: collapse; margin-top: 24px; border-top: 1px solid #cbd5e1; padding-top: 12px; }
        .signoff-grid td { padding: 10px 6px; vertical-align: middle; border: none; font-size: 11px; }
        .stamp-img { max-height: 75px; max-width: 110px; }
        .stamp-placeholder { display: inline-block; border: 2px dashed #94a3b8; padding: 10px 14px; border-radius: 50%; font-size: 9.5px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    @php
        $isLetter = ($presentationFormat ?? 'table') === 'letter';
        $isAm = ($reportLanguage ?? 'en') === 'am';
        $isEc = ($calendarMode ?? 'gc') === 'ec';
        $dStart = $isEc ? ($startEc ?? $start) : $start;
        $dEnd = $isEc ? ($endEc ?? $end) : $end;
        $dGenDate = $isEc ? (($generatedDateEc ?? \App\Helpers\EthiopianDateHelper::toEthiopian(now(), false)) . ' (EC)') : ($generatedDateGc ?? ($generatedDate ?? date('F d, Y')));
        $periodText = ($dStart && $dEnd) ? ($dStart . ' - ' . $dEnd . ($isEc ? ' (EC)' : ' (GC)')) : (($dStart ?: ($isAm ? 'ሁሉም ጊዜ' : 'All Time')) . ($dEnd ? ' - ' . $dEnd : ''));
        if (!empty($periodLabel) && ($dStart && $dEnd)) {
            $periodText = $periodLabel . ' (' . $dStart . ' - ' . $dEnd . ($isEc ? ' EC' : ' GC') . ')';
        }
        $scopeLabel = !empty($companyFilter) ? $companyFilter : ($isAm ? 'ሁሉም የተመዘገቡ ቢሮዎች' : 'all registered bureaus');
        $reportHeading = ucwords(str_replace('_', ' ', $reportType ?? 'comprehensive'));

        $totalVehicles = (int) ($stats['total_vehicles'] ?? 0);
        $availVehicles = (int) ($stats['active_vehicles'] ?? 0);
        $maintVehicles = (int) ($stats['maintenance_vehicles'] ?? 0);
        $unavailVehicles = max(0, $totalVehicles - $availVehicles - $maintVehicles);

        $totalReq = (int) ($stats['total_requests'] ?? 0);
        $completedReq = (int) ($stats['total_completed'] ?? 0);
        $approvedReq = (int) ($stats['total_approved'] ?? 0);
        $pendingReq = (int) ($stats['total_pending'] ?? 0);
        $rejectedReq = (int) ($stats['total_rejected'] ?? 0);

        $fuelTotal = (int) ($stats['fuel_requests_count'] ?? 0);
        $fuelApproved = (int) ($stats['approved_fuel_requests'] ?? 0);

        $srvFleet = (int) ($stats['service_total_fleet'] ?? $totalVehicles);
        $srvSched = (int) ($stats['service_scheduled'] ?? 0);
        $srvInProg = (int) ($stats['service_in_progress'] ?? 0);
        $srvOverdue = (int) ($stats['service_overdue'] ?? 0);

        $accTotal = (int) ($stats['accident_total'] ?? 0);
        $accPending = (int) ($stats['accident_pending'] ?? 0);
        $accResolved = (int) ($stats['accident_resolved'] ?? 0);

        $totalDrivers = (int) ($stats['total_drivers'] ?? 0);
        $availDrivers = (int) ($stats['active_drivers'] ?? 0);
        $busyDrivers = (int) ($stats['busy_drivers'] ?? 0);
    @endphp

    @if($isLetter && $isAm)
        <div class="letter-top">
            <div class="title">የተሽከርካሪ አስተዳደር የአፈጻጸም ሪፖርት</div>
            <table class="letter-meta-table">
                <tr>
                    <td>
                        <strong>ጉዳዩ፡</strong> የ{{ $periodLabel ? $periodLabel : 'ወርሃዊ' }} የተሽከርካሪ አስተዳደር የአፈጻጸም ሪፖርት ስለማቅረብ።<br>
                        <strong>የሪፖርት ዘመን፡</strong> {{ $periodText }}
                    </td>
                    <td style="text-align: right;">
                        <strong>መለያ ቁጥር፡</strong> #{{ $reference_no }}<br>
                        <strong>ቀን፡</strong> {{ $dGenDate }}
                    </td>
                </tr>
            </table>
        </div>

        <div class="letter-wrap">
            <h4 class="sec-heading">1. መግቢያ</h4>
            <p>
                ይህ ሪፖርት በ<strong>{{ $scopeLabel }}</strong> ውስጥ በሪፖርት ዘመኑ (<strong>{{ $periodText }}</strong>) የተከናወኑ አጠቃላይ የተሽከርካሪ አስተዳደር ሥራዎችንና የአፈጻጸም ሁኔታን ለማቅረብ ተዘጋጅቷል። ሪፖርቱ የተሽከርካሪዎችን አጠቃቀም፣ የጉዞ አገልግሎት፣ የነዳጅ ፍጆታ፣ የጥገናና አገልግሎት ሥራዎች፣ አጠቃላይ የአሽከርካሪዎች ዝግጁነት እንዲሁም ከተሽከርካሪ ጋር የተያያዙ የአደጋ ክስተቶችን በጥቅል መረጃ ያካትታል።
            </p>

            <h4 class="sec-heading">2. የተሽከርካሪዎች አጠቃላይ ሁኔታ</h4>
            <p>
                በሪፖርት ዘመኑ በ<strong>{{ $scopeLabel }}</strong> ሥር በአጠቃላይ <strong>{{ $totalVehicles }}</strong> ተሽከርካሪዎች የተመዘገቡ ሲሆን ከእነዚህም ውስጥ <strong>{{ $availVehicles }}</strong> ለአገልግሎት ዝግጁ፣ <strong>{{ $maintVehicles }}</strong> በጥገና ላይ እና <strong>{{ $unavailVehicles }}</strong> ለጊዜው አገልግሎት መስጠት ያልቻሉ ተብለው ተለይተዋል።
            </p>

            <h4 class="sec-heading">3. የጉዞና የተሽከርካሪ አጠቃቀም አፈጻጸም</h4>
            <p>
                በሪፖርት ዘመኑ በአጠቃላይ <strong>{{ $totalReq }}</strong> የጉዞ ጥያቄዎች የቀረቡ ሲሆን <strong>{{ $completedReq }}</strong> ተጠናቀዋል፣ <strong>{{ $approvedReq }}</strong> ጸድቀዋል፣ <strong>{{ $pendingReq }}</strong> በሂደት ላይ እና <strong>{{ $rejectedReq }}</strong> ውድቅ ተደርገዋል። ለእነዚህም ሥራዎች <strong>{{ $totalDrivers }}</strong> አሽከርካሪዎች (<strong>{{ $availDrivers }}</strong> ዝግጁ እና <strong>{{ $busyDrivers }}</strong> በሥራ ላይ) ተሳትፈዋል።
            </p>

            <h4 class="sec-heading">4. የነዳጅ ፍጆታና አስተዳደር</h4>
            <p>
                @if(isset($stats['fuel_requests_count']))
                    የተሽከርካሪዎች የነዳጅ ፍጆታ ተከታትሎ <strong>{{ $fuelTotal }}</strong> የነዳጅ ጥያቄዎች የቀረቡ ሲሆን <strong>{{ $fuelApproved }}</strong> ጸድቀው አገልግሎት ላይ ውለዋል።
                @else
                    የተሽከርካሪዎች የነዳጅ ፍጆታና ወጪ ቁጥጥር በተገቢው ሁኔታ ተከታትሏል።
                @endif
            </p>

            <h4 class="sec-heading">5. የተሽከርካሪ ጥገናና አገልግሎት</h4>
            <p>
                ከ<strong>{{ $srvFleet }}</strong> ተሽከርካሪዎች ውስጥ <strong>{{ $srvSched }}</strong> ለጥገና ቀጠሮ የተያዘላቸው፣ <strong>{{ $srvInProg }}</strong> በጥገና ላይ የሚገኙ እና <strong>{{ $srvOverdue }}</strong> ከ5,000 ኪ.ሜ በላይ በመጓዛቸው ቅድሚያ ጥገና የሚያስፈልጋቸው ናቸው።
            </p>

            <h4 class="sec-heading">6. የአደጋና የክስተት ሪፖርት</h4>
            <p>
                @if($accTotal > 0)
                    በአጠቃላይ <strong>{{ $accTotal }}</strong> የአደጋና የደህንነት ክስተቶች ተመዝግበው <strong>{{ $accResolved }}</strong> እልባት ያገኙ ሲሆን <strong>{{ $accPending }}</strong> በክትትል ላይ ይገኛሉ።
                @else
                    በሪፖርት ዘመኑ ምንም ዓይነት የአደጋ ወይም የደህንነት ክስተት (<strong>0</strong>) አልተመዘገበም።
                @endif
            </p>

            <h4 class="sec-heading">7. ያጋጠሙ ችግሮች</h4>
            <p>
                @if($srvOverdue > 0 || $accPending > 0 || $pendingReq > 0)
                    ከዋና ዋና ችግሮች መካከል <strong>{{ $srvOverdue }}</strong> ተሽከርካሪዎች ከ5,000 ኪ.ሜ በላይ የጥገና ጊዜ ማለፋቸው፣ <strong>{{ $accPending }}</strong> ክስተቶች በክትትል ላይ መሆናቸው እና <strong>{{ $pendingReq }}</strong> የጉዞ ጥያቄዎች ምላሽ መጠበቃቸው ይጠቀሳሉ።
                @else
                    ድንገተኛ የተሽከርካሪ ብልሽት፣ የጥገና መዘግየትና የነዳጅ አቅርቦት ችግሮች ሊያጋጥሙ ስለሚችሉ ቀጣይነት ያለው ክትትል ያስፈልጋል።
                @endif
            </p>

            <h4 class="sec-heading">8. የመፍትሔ ሀሳቦችና ምክረ ሀሳቦች</h4>
            <p>
                መደበኛ ጥገና እንዲጠናከር፣ የነዳጅ ፍጆታ ቁጥጥር እንዲሻሻል፣ የተሽከርካሪ ምደባ በግልጽ መመሪያ እንዲመራና መረጃዎች በትክክል እንዲመዘገቡ ይመከራል።
            </p>

            <h4 class="sec-heading">9. ማጠቃለያ</h4>
            <p>
                የተሽከርካሪ አጠቃቀም፣ የነዳጅ ፍጆታ፣ የጥገና ሥራዎችና የጉዞ አገልግሎቶች በቀጣይነት መከታተል የተቋሙን የሥራ ብቃት፣ የሀብት ቁጠባና ተጠያቂነት ያሻሽላል።
            </p>

            @if(!empty($adminRemarks))
                <div class="remarks-box">
                    <strong>ተጨማሪ አስተያየት፡</strong><br>{{ $adminRemarks }}
                </div>
            @endif
        </div>
    @elseif($isLetter)
        <div class="letter-top">
            <div class="title">VEHICLE MANAGEMENT PERFORMANCE REPORT</div>
            <table class="letter-meta-table">
                <tr>
                    <td>
                        <strong>Subject:</strong> {{ $periodLabel ? ($periodLabel . ' ') : '' }}{{ $reportHeading }} &mdash; {{ ucfirst($scopeLabel) }}<br>
                        <strong>Reporting Period:</strong> {{ $periodText }}
                    </td>
                    <td style="text-align: right;">
                        <strong>Reference No:</strong> #{{ $reference_no }}<br>
                        <strong>Date:</strong> {{ $dGenDate }}
                    </td>
                </tr>
            </table>
        </div>

        <div class="letter-wrap">
            <h4 class="sec-heading">1. Introduction</h4>
            <p>
                This report presents overall vehicle management activities and operational performance across <strong>{{ $scopeLabel }}</strong> during <strong>{{ $periodText }}</strong>, covering fleet utilization, trip volume, fuel management, maintenance servicing, aggregate driver readiness, and safety incident tracking.
            </p>

            <h4 class="sec-heading">2. Vehicle Utilization and Operational Status</h4>
            <p>
                A total of <strong>{{ $totalVehicles }}</strong> registered vehicles were managed across <strong>{{ $scopeLabel }}</strong>: <strong>{{ $availVehicles }}</strong> available for dispatch, <strong>{{ $maintVehicles }}</strong> under maintenance, and <strong>{{ $unavailVehicles }}</strong> temporarily unavailable.
            </p>

            <h4 class="sec-heading">3. Trip and Transportation Activities</h4>
            <p>
                A total of <strong>{{ $totalReq }}</strong> official trip requests were processed: <strong>{{ $completedReq }}</strong> completed, <strong>{{ $approvedReq }}</strong> approved, <strong>{{ $pendingReq }}</strong> pending, and <strong>{{ $rejectedReq }}</strong> declined
                @if(isset($stats['completion_rate']))
                    (completion rate: <strong>{{ $stats['completion_rate'] }}%</strong>)
                @endif
                , supported by <strong>{{ $totalDrivers }}</strong> total drivers (<strong>{{ $availDrivers }}</strong> available, <strong>{{ $busyDrivers }}</strong> assigned).
            </p>

            <h4 class="sec-heading">4. Fuel Consumption and Management</h4>
            <p>
                @if(isset($stats['fuel_requests_count']))
                    A total of <strong>{{ $fuelTotal }}</strong> fuel requests were submitted across <strong>{{ $scopeLabel }}</strong>, with <strong>{{ $fuelApproved }}</strong> approved.
                @else
                    Fuel usage records were monitored according to vehicle assignments and operational requirements.
                @endif
            </p>

            <h4 class="sec-heading">5. Vehicle Maintenance and Servicing</h4>
            <p>
                Across <strong>{{ $srvFleet }}</strong> monitored vehicles, <strong>{{ $srvSched }}</strong> have scheduled maintenance, <strong>{{ $srvInProg }}</strong> are undergoing servicing, and <strong>{{ $srvOverdue }}</strong> exceed the 5,000 km service threshold.
            </p>

            <h4 class="sec-heading">6. Accident and Incident Management</h4>
            <p>
                @if($accTotal > 0)
                    A total of <strong>{{ $accTotal }}</strong> incidents were documented (<strong>{{ $accResolved }}</strong> resolved, <strong>{{ $accPending }}</strong> pending review).
                @else
                    Zero (<strong>0</strong>) vehicle-related accidents or critical incidents were recorded across <strong>{{ $scopeLabel }}</strong>.
                @endif
            </p>

            <h4 class="sec-heading">7. Challenges Encountered</h4>
            <p>
                Operational focus areas include <strong>{{ $srvOverdue }}</strong> vehicles overdue for servicing, <strong>{{ $accPending }}</strong> pending incident reviews, and <strong>{{ $pendingReq }}</strong> pending dispatch requests alongside potential workshop delays.
            </p>

            <h4 class="sec-heading">8. Recommendations</h4>
            <p>
                Strengthen preventive servicing (especially for <strong>{{ $srvOverdue }}</strong> overdue vehicles), maintain strict fuel consumption oversight, enforce clear dispatch allocation rules, and resolve open safety incidents promptly.
            </p>

            <h4 class="sec-heading">9. Conclusion</h4>
            <p>
                Continuous monitoring of fleet utilization, servicing, fuel management, and incident reporting strengthens efficiency, transparency, and accountability across <strong>{{ $scopeLabel }}</strong>.
            </p>

            @if(!empty($adminRemarks))
                <div class="remarks-box">
                    <strong>Super Admin Directives &amp; Remarks:</strong><br>{{ $adminRemarks }}
                </div>
            @endif
        </div>
    @else
        <table class="header-table">
            <tr>
                <td>
                    <div class="title">{{ $isAm ? 'የተሽከርካሪ አስተዳደር ሥርዓት' : 'Vehicle Management System' }}</div>
                    <p class="subtitle">{{ $isAm ? 'የሱፐር አድሚን ማዕከላዊ አመራር' : 'Super Admin Central Authority' }} &bull; {{ $isAm ? 'አጠቃላይ የአፈጻጸም ሪፖርት' : $reportHeading }}</p>
                </td>
                <td style="text-align: right;">
                    <strong>{{ $isAm ? 'አጠቃላይ የአፈጻጸም ሪፖርት' : 'General System Performance Report' }}</strong><br>
                    <span>{{ $isAm ? 'ቀን፡' : 'Generated On:' }} {{ $dGenDate }}</span><br>
                    <span>{{ $isAm ? 'መለያ፡' : 'Reference:' }} #{{ $reference_no }}</span><br>
                    <span>{{ $isAm ? 'ዘመን፡' : 'Period:' }} {{ $periodText }}</span>
                </td>
            </tr>
        </table>

        <h3 class="sec-title">{{ $isAm ? 'አጠቃላይ ማጠቃለያ' : 'General Executive Summary' }}</h3>
        <table class="summary-grid">
            <tr>
                <td class="label-cell">{{ $isAm ? 'ጠቅላላ ጥያቄዎች' : 'Total Requests' }}</td>
                <td>{{ $totalReq }}</td>
                <td class="label-cell">{{ $isAm ? 'የተጠናቀቁ ጉዞዎች' : 'Completed Trips' }}</td>
                <td>{{ $completedReq }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ $isAm ? 'የጸደቁ / በሂደት' : 'Approved / Pending' }}</td>
                <td>{{ $approvedReq }} / {{ $pendingReq }}</td>
                <td class="label-cell">{{ $isAm ? 'ማጠናቀቂያ መጠን' : 'Completion Rate' }}</td>
                <td>{{ $stats['completion_rate'] ?? 0 }}%</td>
            </tr>
            @if(isset($stats['total_vehicles']) || isset($stats['total_drivers']))
            <tr>
                <td class="label-cell">{{ $isAm ? 'ተሽከርካሪ (ጠቅላላ/ዝግጁ)' : 'Vehicles (Tot/Avl)' }}</td>
                <td>{{ $totalVehicles }} / {{ $availVehicles }}</td>
                <td class="label-cell">{{ $isAm ? 'አሽከርካሪ (ጠቅላላ/ዝግጁ)' : 'Drivers (Tot/Avl)' }}</td>
                <td>{{ $totalDrivers }} / {{ $availDrivers }}</td>
            </tr>
            @endif
            @if(isset($stats['accident_total']) || isset($stats['service_total_fleet']))
            <tr>
                <td class="label-cell">{{ $isAm ? 'አደጋዎች (ጠቅላላ/በሂደት)' : 'Accidents (Tot/Pend)' }}</td>
                <td>{{ $accTotal }} / {{ $accPending }}</td>
                <td class="label-cell">{{ $isAm ? 'ጥገና የሚያስፈልጋቸው' : 'Service Due / Active' }}</td>
                <td>{{ $srvOverdue }} / {{ $srvSched + $srvInProg }}</td>
            </tr>
            @endif
        </table>

        @if(!empty($bureauBreakdown))
            <h3 class="sec-title">{{ $isAm ? 'የቢሮዎች አፈጻጸም ማጠቃለያ' : 'Bureau-Level General Summary' }}</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ $isAm ? 'ቢሮ' : 'Bureau' }}</th>
                        <th>{{ $isAm ? 'ጠቅላላ ጉዞ' : 'Total Trips' }}</th>
                        <th>{{ $isAm ? 'የተጠናቀቁ' : 'Completed' }}</th>
                        <th>{{ $isAm ? 'በሂደት' : 'Pending' }}</th>
                        <th>{{ $isAm ? 'ተሽከርካሪ' : 'Vehicles' }}</th>
                        <th>{{ $isAm ? 'አሽከርካሪ' : 'Drivers' }}</th>
                        <th>{{ $isAm ? 'ጥገና' : 'Service Due' }}</th>
                        <th>{{ $isAm ? 'አደጋ' : 'Accidents' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bureauBreakdown as $b)
                        <tr>
                            <td><strong>{{ $b['company_name'] }}</strong></td>
                            <td>{{ $b['total_requests'] }}</td>
                            <td>{{ $b['completed_trips'] }}</td>
                            <td>{{ $b['pending_requests'] }}</td>
                            <td>{{ $b['vehicles_total'] }} / {{ $b['vehicles_available'] }}</td>
                            <td>{{ $b['drivers_total'] }} / {{ $b['drivers_available'] }}</td>
                            <td>{{ $b['service_attention'] }}</td>
                            <td>{{ $b['accidents_total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if(!empty($serviceRecords) || isset($stats['service_total_fleet']))
            <h3 class="sec-title">{{ $isAm ? 'የጥገናና አገልግሎት ማጠቃለያ' : 'Service & Maintenance Summary (By Bureau)' }}</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ $isAm ? 'ቢሮ' : 'Bureau' }}</th>
                        <th>{{ $isAm ? 'ጠቅላላ ተሽከርካሪ' : 'Total Fleet' }}</th>
                        <th>{{ $isAm ? 'ቀጠሮ የተያዘ' : 'Scheduled' }}</th>
                        <th>{{ $isAm ? 'በጥገና ላይ' : 'In Progress' }}</th>
                        <th>{{ $isAm ? 'ጊዜው ያለፈ (5,000+ ኪ.ሜ)' : 'Overdue (5,000+ km)' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceRecords ?? [] as $srv)
                        <tr>
                            <td><strong>{{ $srv['company_name'] }}</strong></td>
                            <td>{{ $srv['total_fleet'] }}</td>
                            <td>{{ $srv['scheduled'] }}</td>
                            <td>{{ $srv['in_progress'] }}</td>
                            <td>{{ $srv['overdue'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align: center;">{{ $isAm ? 'ምንም መረጃ አልተገኘም።' : 'No fleet service records found.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        @if(!empty($accidentRecords) || isset($stats['accident_total']))
            <h3 class="sec-title">{{ $isAm ? 'የአደጋና ደህንነት ክስተቶች ማጠቃለያ' : 'Accident & Safety Incident Summary (By Category)' }}</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ $isAm ? 'ቢሮ' : 'Bureau' }}</th>
                        <th>{{ $isAm ? 'የክስተት ዓይነት' : 'Incident Category' }}</th>
                        <th>{{ $isAm ? 'ጠቅላላ' : 'Total' }}</th>
                        <th>{{ $isAm ? 'በሂደት' : 'Pending' }}</th>
                        <th>{{ $isAm ? 'የተፈቱ' : 'Resolved' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accidentRecords ?? [] as $acc)
                        <tr>
                            <td><strong>{{ $acc['company_name'] }}</strong></td>
                            <td>{{ $acc['category'] }}</td>
                            <td>{{ $acc['total'] }}</td>
                            <td>{{ $acc['pending'] }}</td>
                            <td>{{ $acc['resolved'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align: center;">{{ $isAm ? 'ምንም የአደጋ መረጃ አልተገኘም።' : 'No accident records found.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        @if(!empty($adminRemarks))
            <div class="remarks-box">
                <strong>{{ $isAm ? 'የአመራር አስተያየት፡' : 'Super Admin Remarks:' }}</strong><br>{{ $adminRemarks }}
            </div>
        @endif
    @endif

    <table class="signoff-grid">
        <tr>
            <td style="width: 38%;">
                <strong>{{ $isAm ? 'አዘጋጅ፡' : 'Prepared by:' }}</strong> {{ $generatedBy ?? '__________________' }}<br><br>
                <strong>{{ $isAm ? 'ገምጋሚ፡' : 'Reviewed by:' }}</strong> __________________
            </td>
            <td style="width: 34%;">
                <strong>{{ $isAm ? 'አጽዳቂ፡' : 'Approved by:' }}</strong> __________________<br><br>
                <strong>{{ $isAm ? 'ቀን፡' : 'Date:' }}</strong> {{ $dGenDate }}
            </td>
            <td style="width: 28%; text-align: center;">
                @if(!empty($stampDataUri))
                    <img src="{{ $stampDataUri }}" alt="Official Stamp" class="stamp-img"><br>
                    <span style="font-size: 9px; color: #64748b;">{{ $isAm ? 'የተቋሙ ማኅተም' : 'Official Stamp' }}</span>
                @else
                    <div class="stamp-placeholder">{{ $isAm ? 'የተቋሙ ማኅተም' : 'Official Stamp' }}</div>
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
