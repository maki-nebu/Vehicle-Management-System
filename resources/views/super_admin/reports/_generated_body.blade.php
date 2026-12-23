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
    {{-- AMHARIC 9-SECTION DYNAMIC REPORT LETTER --}}
    <div class="pb-3 mb-4" style="border-bottom: 2px solid #1e293b;">
        <h3 class="mb-3 font-weight-bold" style="font-size: 20px; color: #0f172a;">
            የተሽከርካሪ አስተዳደር የአፈጻጸም ሪፖርት
        </h3>
        <div class="row" style="font-size: 14px; line-height: 1.75;">
            <div class="col-md-7">
                <p class="mb-1"><strong>ጉዳዩ፡</strong> የ{{ $periodLabel ? $periodLabel : 'ወርሃዊ' }} የተሽከርካሪ አስተዳደር የአፈጻጸም ሪፖርት ስለማቅረብ።</p>
                <p class="mb-0"><strong>የሪፖርት ዘመን፡</strong> {{ $periodText }}</p>
            </div>
            <div class="col-md-5 text-md-right">
                <p class="mb-1"><strong>መለያ ቁጥር፡</strong> #{{ $reference_no }}</p>
                <p class="mb-0"><strong>ቀን፡</strong> {{ $dGenDate }}</p>
            </div>
        </div>
    </div>

    <div class="letter-body" style="font-size: 14.5px; line-height: 1.9; color: #1e293b;">
        <h5 class="font-weight-bold text-dark mt-3 mb-2">1. መግቢያ</h5>
        <p class="mb-3">
            ይህ ሪፖርት በ<strong>{{ $scopeLabel }}</strong> ውስጥ በሪፖርት ዘመኑ (<strong>{{ $periodText }}</strong>) የተከናወኑ አጠቃላይ የተሽከርካሪ አስተዳደር ሥራዎችንና የአፈጻጸም ሁኔታን ለማቅረብ ተዘጋጅቷል። ሪፖርቱ የተሽከርካሪዎችን አጠቃቀም፣ የጉዞ አገልግሎት፣ የነዳጅ ፍጆታ፣ የጥገናና አገልግሎት ሥራዎች፣ አጠቃላይ የአሽከርካሪዎች ዝግጁነት እንዲሁም ከተሽከርካሪ ጋር የተያያዙ የአደጋ ክስተቶችን በጥቅል መረጃ ያካትታል። ዋና ዓላማውም ለአመራሩ ትክክለኛ መረጃ በማቅረብ የሥራ አፈጻጸምን፣ የሀብት አጠቃቀምንና ተጠያቂነትን ለማሻሻል ነው።
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">2. የተሽከርካሪዎች አጠቃላይ ሁኔታ</h5>
        <p class="mb-3">
            በሪፖርት ዘመኑ በ<strong>{{ $scopeLabel }}</strong> ሥር በአጠቃላይ <strong>{{ $totalVehicles }}</strong> ተሽከርካሪዎች የተመዘገቡ ሲሆን አጠቃላይ ሁኔታቸው ተገምግሟል። ከእነዚህም ውስጥ <strong>{{ $availVehicles }}</strong> ተሽከርካሪዎች በሥራ ላይና ለአገልግሎት ዝግጁ ሆነው ሲገኙ፣ <strong>{{ $maintVehicles }}</strong> በጥገና ላይ የሚገኙ እና <strong>{{ $unavailVehicles }}</strong> ለጊዜው በተለያየ ምክንያት አገልግሎት መስጠት ያልቻሉ ተብለው ተለይተው ተመዝግበዋል። ይህም የተቋሙን የመጓጓዣ ፍላጎት በተገቢው ሁኔታ ለማሟላት ያስችላል።
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">3. የጉዞና የተሽከርካሪ አጠቃቀም አፈጻጸም</h5>
        <p class="mb-3">
            በሪፖርት ዘመኑ የተቋሙን የሥራ እንቅስቃሴ ለማስፈጸም ተሽከርካሪዎች በተለያዩ የሥራ ክፍሎች ጥያቄና ፍላጎት መሠረት ተመድበዋል። በአጠቃላይ <strong>{{ $totalReq }}</strong> የጉዞ ጥያቄዎች የቀረቡ ሲሆን ከእነዚህ ውስጥ <strong>{{ $completedReq }}</strong> ጉዞዎች በተሳካ ሁኔታ ተጠናቀዋል፣ <strong>{{ $approvedReq }}</strong> ጸድቀዋል፣ <strong>{{ $pendingReq }}</strong> በሂደት ላይ ይገኛሉ እንዲሁም <strong>{{ $rejectedReq }}</strong> ውድቅ ተደርገዋል
            @if(isset($stats['completion_rate']))
                (የጉዞ ማጠናቀቂያ መጠን <strong>{{ $stats['completion_rate'] }}%</strong>)
            @endif
            ። ለእነዚህም ሥራዎች በጥቅል <strong>{{ $totalDrivers }}</strong> አሽከርካሪዎች (<strong>{{ $availDrivers }}</strong> ዝግጁ እና <strong>{{ $busyDrivers }}</strong> በሥራ ላይ) ተሳትፈዋል።
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">4. የነዳጅ ፍጆታና አስተዳደር</h5>
        <p class="mb-3">
            @if(isset($stats['fuel_requests_count']))
                የተሽከርካሪዎች የነዳጅ ፍጆታ በሪፖርት ዘመኑ በተገቢው ሁኔታ ተከታትሏል። በአጠቃላይ <strong>{{ $fuelTotal }}</strong> የነዳጅ ጥያቄዎች የቀረቡ ሲሆን ከእነዚህ ውስጥ <strong>{{ $fuelApproved }}</strong> ጥያቄዎች ጸድቀው አገልግሎት ላይ ውለዋል። ይህም የነዳጅ አጠቃቀምን በቁጥጥር ሥር ለማዋልና የተቋሙን ሀብት በቁጠባ ለመጠቀም አግዟል።
            @else
                የተሽከርካሪዎች የነዳጅ ፍጆታ በሪፖርት ዘመኑ በተገቢው ሁኔታ ተከታትሎ የነዳጅ አጠቃቀምን በቁጥጥር ሥር ለማዋልና የወጪ ቁጥጥርን ለማጠናከር በመዝገብ ተይዟል።
            @endif
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">5. የተሽከርካሪ ጥገናና አገልግሎት</h5>
        <p class="mb-3">
            በሪፖርት ዘመኑ ከ<strong>{{ $srvFleet }}</strong> የተመዘገቡ ተሽከርካሪዎች ውስጥ የሥራ ብቃትና ደህንነትን ለመጠበቅ መደበኛ የጥገናና የአገልግሎት ክትትል ተከናውኗል። በአሁኑ ጊዜ <strong>{{ $srvSched }}</strong> ተሽከርካሪዎች ለጥገና ቀጠሮ የተያዘላቸው ሲሆን <strong>{{ $srvInProg }}</strong> በጥገና ሂደት ላይ ይገኛሉ፤ እንዲሁም <strong>{{ $srvOverdue }}</strong> ተሽከርካሪዎች ከ5,000 ኪሎ ሜትር የአገልግሎት ገደብ በላይ ስለተጓዙ ቅድሚያ ጥገና ያስፈልጋቸዋል።
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">6. የአደጋና የክስተት ሪፖርት</h5>
        <p class="mb-3">
            @if($accTotal > 0)
                በሪፖርት ዘመኑ በ<strong>{{ $scopeLabel }}</strong> ውስጥ ከተሽከርካሪ ጋር የተያያዙ በአጠቃላይ <strong>{{ $accTotal }}</strong> የአደጋና የደህንነት ክስተቶች ተመዝግበዋል። ከእነዚህ ውስጥ <strong>{{ $accResolved }}</strong> እልባት ያገኙ ሲሆን <strong>{{ $accPending }}</strong> በመጣራትና በክትትል ላይ ይገኛሉ። ተመሳሳይ አደጋዎች ወደፊት እንዳይከሰቱ ተገቢ የመከላከያ እርምጃዎች እንዲወሰዱ ተመክሯል።
            @else
                በሪፖርት ዘመኑ በ<strong>{{ $scopeLabel }}</strong> ውስጥ ከተሽከርካሪ ጋር የተያያዘ ምንም ዓይነት የአደጋ ወይም የደህንነት ክስተት (<strong>0</strong>) አልተመዘገበም። ይሁን እንጂ ወደፊትም የጥንቃቄና የመከላከያ ክትትል ተጠናክሮ ይቀጥላል።
            @endif
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">7. ያጋጠሙ ችግሮች</h5>
        <p class="mb-3">
            @if($srvOverdue > 0 || $accPending > 0 || $pendingReq > 0)
                በዚህ የሪፖርት ዘመን ከታዩት ዋና ዋና ችግሮች መካከል
                @if($srvOverdue > 0)
                    <strong>{{ $srvOverdue }}</strong> ተሽከርካሪዎች ከ5,000 ኪ.ሜ በላይ የጥገና ጊዜያቸው ማለፉ
                @endif
                @if($srvOverdue > 0 && ($accPending > 0 || $pendingReq > 0))
                    ፣
                @endif
                @if($accPending > 0)
                    <strong>{{ $accPending }}</strong> የደህንነት ክስተቶች ገና በክትትል ላይ መሆናቸው
                @endif
                @if(($srvOverdue > 0 || $accPending > 0) && $pendingReq > 0)
                    እና
                @endif
                @if($pendingReq > 0)
                    <strong>{{ $pendingReq }}</strong> የጉዞ ጥያቄዎች ምላሽ በመጠባበቅ ላይ መሆናቸው
                @endif
                ይጠቀሳሉ። በተጨማሪም ድንገተኛ የተሽከርካሪ ብልሽት፣ የጥገና አገልግሎት መዘግየትና የተሽከርካሪ እጥረት በሥራ አፈጻጸም ላይ ተጽዕኖ ሊያሳድሩ ይችላሉ።
            @else
                በተሽከርካሪ አስተዳደር ሥራዎች አፈጻጸም ወቅት ድንገተኛ የተሽከርካሪ ብልሽት፣ የጥገና አገልግሎት መዘግየት፣ የነዳጅ አቅርቦት ችግርና የተሽከርካሪ እጥረት ሊያጋጥሙ ይችላሉ። እነዚህን ችግሮች ለመቅረፍ የተቀናጀ እቅድና ቀጣይነት ያለው ክትትል ያስፈልጋል።
            @endif
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">8. የመፍትሔ ሀሳቦችና ምክረ ሀሳቦች</h5>
        <p class="mb-3">
            በሪፖርት ዘመኑ በተለዩት መረጃዎች መሠረት
            @if($srvOverdue > 0)
                ጊዜያቸው ያለፈባቸው <strong>{{ $srvOverdue }}</strong> ተሽከርካሪዎች በአስቸኳይ መደበኛ ጥገና እንዲያገኙ፣
            @else
                የተሽከርካሪዎች መደበኛ ጥገና እንዲጠናከር፣
            @endif
            የነዳጅ ፍጆታ ቁጥጥር እንዲሻሻል፣ የተሽከርካሪ ምደባ በግልጽ መመሪያ እንዲመራና የጉዞና የጥገና መረጃዎች በትክክል እንዲመዘገቡ ይመከራል።
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">9. ማጠቃለያ</h5>
        <p class="mb-4">
            በአጠቃላይ የተሽከርካሪ አስተዳደር ሥራ በ<strong>{{ $scopeLabel }}</strong> ውስጥ ዕለታዊ የሥራ እንቅስቃሴንና የአገልግሎት አፈጻጸምን ለማሳለጥ ወሳኝ ሚና አለው። ስለሆነም የተሽከርካሪ አጠቃቀም፣ የነዳጅ ፍጆታ፣ የጥገና ሥራዎችና የጉዞ አገልግሎቶች በቀጣይነት መከታተል የተቋሙን የሥራ ብቃት፣ የሀብት ቁጠባና ተጠያቂነት ለማሻሻል ያግዛል።
        </p>

        @if(!empty($adminRemarks))
            <div class="p-3 mb-4 rounded" style="background: #f8fafc; border-left: 4px solid #facc15;">
                <strong>ተጨማሪ የአመራር መመሪያና አስተያየት፡</strong><br>
                {{ $adminRemarks }}
            </div>
        @endif
    </div>
@elseif($isLetter)
    {{-- ENGLISH 9-SECTION VEHICLE MANAGEMENT PERFORMANCE REPORT --}}
    <div class="pb-3 mb-4" style="border-bottom: 2px solid #1e293b;">
        <h3 class="mb-3 font-weight-bold text-uppercase" style="font-size: 20px; letter-spacing: 0.6px; color: #0f172a;">
            VEHICLE MANAGEMENT PERFORMANCE REPORT
        </h3>
        <div class="row" style="font-size: 14px; line-height: 1.7;">
            <div class="col-md-7">
                <p class="mb-1"><strong>Subject:</strong> {{ $periodLabel ? ($periodLabel . ' ') : '' }}{{ $reportHeading }} &mdash; {{ ucfirst($scopeLabel) }}</p>
                <p class="mb-0"><strong>Reporting Period:</strong> {{ $periodText }}</p>
            </div>
            <div class="col-md-5 text-md-right">
                <p class="mb-1"><strong>Reference No:</strong> #{{ $reference_no }}</p>
                <p class="mb-0"><strong>Report Date:</strong> {{ $dGenDate }}</p>
            </div>
        </div>
    </div>

    <div class="letter-body" style="font-size: 14.5px; line-height: 1.8; color: #1e293b;">
        <h5 class="font-weight-bold text-dark mt-3 mb-2">1. Introduction</h5>
        <p class="mb-3">
            This report is prepared to present the overall vehicle management activities and operational performance across <strong>{{ $scopeLabel }}</strong> during the reporting period (<strong>{{ $periodText }}</strong>). It provides a general overview of vehicle utilization, transportation trip volumes, fuel management, preventive maintenance and servicing, aggregate driver availability, and reported safety or accident incidents to support executive monitoring, accountability, and administrative decision-making without exposing personal staff records.
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">2. Vehicle Utilization and Operational Status</h5>
        <p class="mb-3">
            During the reporting period, the organization managed a total of <strong>{{ $totalVehicles }}</strong> registered vehicles across <strong>{{ $scopeLabel }}</strong>. Of the monitored fleet, <strong>{{ $availVehicles }}</strong> vehicles were operational and available for official dispatch, <strong>{{ $maintVehicles }}</strong> were undergoing scheduled or corrective maintenance, and <strong>{{ $unavailVehicles }}</strong> were temporarily assigned or unavailable.
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">3. Trip and Transportation Activities</h5>
        <p class="mb-3">
            Transportation services were coordinated in response to authorized official requests across participating departments. During this period, a total of <strong>{{ $totalReq }}</strong> official trip requests were processed, resulting in <strong>{{ $completedReq }}</strong> completed trips, <strong>{{ $approvedReq }}</strong> approved dispatches, <strong>{{ $pendingReq }}</strong> pending requests, and <strong>{{ $rejectedReq }}</strong> declined requests
            @if(isset($stats['completion_rate']))
                (representing a trip completion rate of <strong>{{ $stats['completion_rate'] }}%</strong>)
            @endif
            . Dispatch operations were supported by an aggregate pool of <strong>{{ $totalDrivers }}</strong> drivers (<strong>{{ $availDrivers }}</strong> available and <strong>{{ $busyDrivers }}</strong> assigned).
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">4. Fuel Consumption and Management</h5>
        <p class="mb-3">
            @if(isset($stats['fuel_requests_count']))
                Fuel distribution and requests were actively monitored throughout the reporting period. A total of <strong>{{ $fuelTotal }}</strong> fuel requests were submitted across <strong>{{ $scopeLabel }}</strong>, of which <strong>{{ $fuelApproved }}</strong> requests were approved and processed according to operational assignments.
            @else
                Fuel consumption and allocation records were monitored according to vehicle assignments and operational requirements throughout the reporting period to strengthen resource accountability.
            @endif
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">5. Vehicle Maintenance and Servicing</h5>
        <p class="mb-3">
            Regular preventive and corrective servicing activities were tracked across <strong>{{ $srvFleet }}</strong> monitored fleet vehicles. Currently, <strong>{{ $srvSched }}</strong> vehicles are scheduled for maintenance, <strong>{{ $srvInProg }}</strong> vehicles are undergoing active servicing, and <strong>{{ $srvOverdue }}</strong> vehicles have exceeded the standard 5,000 km major service interval and require priority maintenance.
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">6. Accident and Incident Management</h5>
        <p class="mb-3">
            @if($accTotal > 0)
                During the reporting period, a total of <strong>{{ $accTotal }}</strong> vehicle safety or accident-related incident reports were documented across <strong>{{ $scopeLabel }}</strong>. Of these cases, <strong>{{ $accResolved }}</strong> have been resolved and <strong>{{ $accPending }}</strong> remain pending investigation and administrative follow-up.
            @else
                During the reporting period, zero (<strong>0</strong>) vehicle-related accidents or critical safety incidents were recorded across <strong>{{ $scopeLabel }}</strong>. Standard safety monitoring and incident reporting channels remain active across all bureaus.
            @endif
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">7. Challenges Encountered</h5>
        <p class="mb-3">
            @if($srvOverdue > 0 || $accPending > 0 || $pendingReq > 0)
                Key operational challenges identified from current system metrics include
                @if($srvOverdue > 0)
                    <strong>{{ $srvOverdue }}</strong> vehicles exceeding the 5,000 km servicing threshold
                @endif
                @if($srvOverdue > 0 && ($accPending > 0 || $pendingReq > 0))
                    ,
                @endif
                @if($accPending > 0)
                    <strong>{{ $accPending }}</strong> pending safety reviews awaiting closure
                @endif
                @if(($srvOverdue > 0 || $accPending > 0) && $pendingReq > 0)
                    , and
                @endif
                @if($pendingReq > 0)
                    <strong>{{ $pendingReq }}</strong> pending trip requests requiring dispatch scheduling
                @endif
                , alongside potential workshop delays and peak transportation demand.
            @else
                Operational challenges may include unexpected vehicle breakdowns, workshop delays, fuel supply fluctuations, and competing peak-hour requests, requiring proactive planning and continuous fleet monitoring.
            @endif
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">8. Recommendations</h5>
        <p class="mb-3">
            Based on the recorded performance data, it is recommended that management
            @if($srvOverdue > 0)
                prioritize immediate preventive servicing for the <strong>{{ $srvOverdue }}</strong> overdue vehicles,
            @else
                maintain strict adherence to preventive maintenance schedules,
            @endif
            strengthen fuel consumption monitoring, enforce transparent dispatch authorization workflows, and
            @if($accPending > 0)
                expedite resolution of the <strong>{{ $accPending }}</strong> open safety incidents
            @else
                continue periodic fleet safety audits across all bureaus
            @endif
            to improve transportation effectiveness and cost control.
        </p>

        <h5 class="font-weight-bold text-dark mt-3 mb-2">9. Conclusion</h5>
        <p class="mb-4">
            In conclusion, structured fleet management remains essential to supporting daily operations and administrative duties across <strong>{{ $scopeLabel }}</strong>. Consistent tracking of vehicle utilization, fuel usage, maintenance compliance, trip execution, and incident reporting will further enhance efficiency, transparency, and accountability.
        </p>

        @if(!empty($adminRemarks))
            <div class="p-3 mb-4 rounded" style="background: #f8fafc; border-left: 4px solid #facc15;">
                <strong>Additional Administrative Directives / Notes:</strong><br>
                {{ $adminRemarks }}
            </div>
        @endif
    </div>
@else
    {{-- GENERALIZED TABLE REPORT FORMAT (ENGLISH OR AMHARIC, NO PERSONAL / DRIVER NAMES) --}}
    <div class="d-flex justify-content-between align-items-start flex-wrap mb-4" style="gap: 16px;">
        <div>
            <h2 class="mb-1" style="font-size: 21px; font-weight: 800; text-transform: uppercase; color: #0f172a;">
                {{ $isAm ? 'የተሽከርካሪ አስተዳደር ሥርዓት' : 'Vehicle Management System' }}
            </h2>
            <p class="mb-0" style="font-size: 13.5px; color: #475569; font-weight: 600;">
                {{ $isAm ? 'የሱፐር አድሚን ማዕከላዊ አመራር' : 'Super Admin Central Authority' }} &bull; {{ $isAm ? 'አጠቃላይ የአፈጻጸም ሪፖርት' : $reportHeading }}
            </p>
        </div>
        <div class="text-md-right">
            <h5 class="mb-1 font-weight-bold" style="color: #0f172a;">{{ $isAm ? 'አጠቃላይ የሥርዓት አፈጻጸም ሪፖርት' : 'General System Performance Report' }}</h5>
            <p class="mb-0 small text-muted">{{ $isAm ? 'ቀን፡' : 'Generated On:' }} {{ $dGenDate }}</p>
            <p class="mb-0 small text-muted">{{ $isAm ? 'መለያ፡' : 'Reference:' }} #{{ $reference_no }}</p>
            <p class="mb-0 small text-muted">{{ $isAm ? 'ዘመን፡' : 'Period:' }} {{ $periodText }}</p>
        </div>
    </div>

    <hr style="border-top: 2px solid #1e293b; margin-bottom: 24px;">

    <div class="mb-4">
        <h5 class="font-weight-bold mb-3 pb-2" style="border-bottom: 1px solid #cbd5e1; color: #0f172a;">
            {{ $isAm ? 'አጠቃላይ ማጠቃለያ' : 'General Executive Summary' }}
        </h5>
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm no-border">
                    <tr>
                        <td class="font-weight-bold" style="width: 220px;">{{ $isAm ? 'ጠቅላላ የጉዞ ጥያቄዎች፡' : 'Total Requests Logged:' }}</td>
                        <td>{{ $totalReq }}</td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">{{ $isAm ? 'የተጠናቀቁ ጉዞዎች፡' : 'Completed Trips:' }}</td>
                        <td>{{ $completedReq }}</td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">{{ $isAm ? 'የጸደቁ / በሂደት ላይ፡' : 'Approved / Pending Requests:' }}</td>
                        <td>{{ $approvedReq }} / {{ $pendingReq }}</td>
                    </tr>
                    @if(isset($stats['accident_total']))
                        <tr>
                            <td class="font-weight-bold text-danger">{{ $isAm ? 'የአደጋና ክስተት ብዛት፡' : 'Accident / Safety Incidents:' }}</td>
                            <td class="text-danger font-weight-bold">{{ $accTotal }} ({{ $accPending }} {{ $isAm ? 'በሂደት' : 'Pending' }})</td>
                        </tr>
                    @endif
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm no-border">
                    @if(isset($stats['total_vehicles']))
                        <tr>
                            <td class="font-weight-bold" style="width: 220px;">{{ $isAm ? 'ተሽከርካሪዎች (ጠቅላላ / ዝግጁ)፡' : 'Vehicles (Total / Available):' }}</td>
                            <td class="text-success font-weight-bold">{{ $totalVehicles }} / {{ $availVehicles }}</td>
                        </tr>
                    @endif
                    @if(isset($stats['total_drivers']))
                        <tr>
                            <td class="font-weight-bold">{{ $isAm ? 'አሽከርካሪዎች (ጠቅላላ / ዝግጁ)፡' : 'Drivers (Total / Available):' }}</td>
                            <td class="text-info font-weight-bold">{{ $totalDrivers }} / {{ $availDrivers }}</td>
                        </tr>
                    @endif
                    @if(isset($stats['service_total_fleet']))
                        <tr>
                            <td class="font-weight-bold">{{ $isAm ? 'ጥገና (ቀጠሮ / በጥገና / ጊዜው ያለፈ)፡' : 'Service (Sched / Active / Due):' }}</td>
                            <td class="font-weight-bold">{{ $srvSched }} / {{ $srvInProg }} / {{ $srvOverdue }}</td>
                        </tr>
                    @endif
                    @if(isset($stats['completion_rate']))
                        <tr>
                            <td class="font-weight-bold">{{ $isAm ? 'የጉዞ ማጠናቀቂያ መጠን፡' : 'Completion Rate:' }}</td>
                            <td class="text-primary font-weight-bold">{{ $stats['completion_rate'] }}%</td>
                        </tr>
                    @endif
                    @if(isset($stats['fuel_requests_count']))
                        <tr>
                            <td class="font-weight-bold">{{ $isAm ? 'የነዳጅ ጥያቄዎች (ጠቅላላ / የጸደቁ)፡' : 'Fuel Requests (Total / Approved):' }}</td>
                            <td>{{ $fuelTotal }} / {{ $fuelApproved }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    @if(!empty($bureauBreakdown))
        <div class="mb-4">
            <h5 class="font-weight-bold mb-3 pb-2" style="border-bottom: 1px solid #cbd5e1; color: #0f172a;">
                {{ $isAm ? 'የቢሮዎች አጠቃላይ የአፈጻጸም ሠንጠረዥ' : 'Bureau-Level General Summary' }}
            </h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>{{ $isAm ? 'ቢሮ / ተቋም' : 'Bureau / Organization' }}</th>
                            <th>{{ $isAm ? 'ጠቅላላ ጉዞ' : 'Total Trips' }}</th>
                            <th>{{ $isAm ? 'የተጠናቀቁ' : 'Completed' }}</th>
                            <th>{{ $isAm ? 'በሂደት' : 'Pending' }}</th>
                            <th>{{ $isAm ? 'ተሽከርካሪ (ጠቅላላ / ዝግጁ)' : 'Vehicles (Total / Avail)' }}</th>
                            <th>{{ $isAm ? 'አሽከርካሪ (ጠቅላላ / ዝግጁ)' : 'Drivers (Total / Avail)' }}</th>
                            <th>{{ $isAm ? 'ጥገና የሚያስፈልጋቸው' : 'Service Due / Active' }}</th>
                            <th>{{ $isAm ? 'አደጋዎች' : 'Accidents' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bureauBreakdown as $b)
                            <tr>
                                <td class="font-weight-bold">{{ $b['company_name'] }}</td>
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
            </div>
        </div>
    @endif

    @if(!empty($serviceRecords) || isset($stats['service_total_fleet']))
        <div class="mb-4">
            <h5 class="font-weight-bold mb-3 pb-2" style="border-bottom: 1px solid #cbd5e1; color: #0f172a;">
                {{ $isAm ? 'የጥገናና አገልግሎት ማጠቃለያ (በቢሮ)' : 'Service & Maintenance Summary (By Bureau)' }}
            </h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>{{ $isAm ? 'ቢሮ' : 'Bureau' }}</th>
                            <th>{{ $isAm ? 'ጠቅላላ ተሽከርካሪ' : 'Total Fleet' }}</th>
                            <th>{{ $isAm ? 'ቀጠሮ የተያዘ' : 'Scheduled Service' }}</th>
                            <th>{{ $isAm ? 'በጥገና ላይ' : 'In Progress' }}</th>
                            <th>{{ $isAm ? 'ጊዜው ያለፈ (5,000+ ኪ.ሜ)' : 'Overdue (5,000+ km)' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($serviceRecords ?? [] as $srv)
                            <tr>
                                <td class="font-weight-bold">{{ $srv['company_name'] }}</td>
                                <td>{{ $srv['total_fleet'] }}</td>
                                <td>{{ $srv['scheduled'] }}</td>
                                <td>{{ $srv['in_progress'] }}</td>
                                <td>{{ $srv['overdue'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">{{ $isAm ? 'ምንም መረጃ አልተገኘም።' : 'No fleet service data found for the selected criteria.' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if(!empty($accidentRecords) || isset($stats['accident_total']))
        <div class="mb-4">
            <h5 class="font-weight-bold mb-3 pb-2" style="border-bottom: 1px solid #cbd5e1; color: #0f172a;">
                {{ $isAm ? 'የአደጋና ደህንነት ክስተቶች ማጠቃለያ' : 'Accident & Safety Incident Summary (By Category)' }}
            </h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>{{ $isAm ? 'ቢሮ' : 'Bureau' }}</th>
                            <th>{{ $isAm ? 'የክስተት ዓይነት' : 'Incident Category' }}</th>
                            <th>{{ $isAm ? 'ጠቅላላ ብዛት' : 'Total Incidents' }}</th>
                            <th>{{ $isAm ? 'በሂደት ላይ' : 'Pending' }}</th>
                            <th>{{ $isAm ? 'የተፈቱ' : 'Resolved' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($accidentRecords ?? [] as $acc)
                            <tr>
                                <td class="font-weight-bold">{{ $acc['company_name'] }}</td>
                                <td>{{ $acc['category'] }}</td>
                                <td>{{ $acc['total'] }}</td>
                                <td>{{ $acc['pending'] }}</td>
                                <td>{{ $acc['resolved'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">{{ $isAm ? 'ምንም የአደጋ መረጃ አልተገኘም።' : 'No accident or safety incident records found for the selected criteria.' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if(!empty($showSavedRemarks) && !empty($adminRemarks))
        <div class="mt-4">
            <h6 class="font-weight-bold text-dark pb-2 mb-2" style="border-bottom: 1px solid #e2e8f0;">{{ $isAm ? 'የአመራር አስተያየት' : 'Super Admin Remarks' }}</h6>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #facc15; border-radius: 6px;">
                {{ $adminRemarks }}
            </div>
        </div>
    @endif
@endif
