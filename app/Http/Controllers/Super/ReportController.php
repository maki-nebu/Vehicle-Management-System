<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Get companies that have sent reports, with counts (Only submitted reports)
        // Ordered by the most recent report update (latest activity first)
        $companies = Report::where('is_submitted', true)
            ->select('company_name', 
                DB::raw('count(*) as total'), 
                DB::raw('SUM(CASE WHEN is_seen_by_super_admin = 0 THEN 1 ELSE 0 END) as pending'),
                DB::raw('MAX(updated_at) as last_activity'))
            ->groupBy('company_name')
            ->orderBy('last_activity', 'desc')
            ->get();

        foreach ($companies as $company) {
            $admin = \App\Models\Admin::where('company_name', $company->company_name)->first();
            $company->admin_name = $admin ? $admin->name : 'Bureau Administration';
            $company->logo_url = $this->getCompanyLogoUrl($company->company_name, $admin);
        }

        // Fetch generated reports created by Super Admin (is_submitted = false)
        $superAdminId = \Illuminate\Support\Facades\Auth::guard('super_admin')->id() ?? \Illuminate\Support\Facades\Auth::id();
        $myReports = Report::where('is_submitted', false)
            ->when($superAdminId, function ($q) use ($superAdminId) {
                $q->where(function ($sub) use ($superAdminId) {
                    $sub->where('created_by', $superAdminId)
                        ->orWhere('report_type', 'super_admin_system_report');
                });
            })
            ->latest()
            ->get();

        return view('super_admin.reports.index', compact('companies', 'myReports'));
    }

    public function create()
    {
        $companies = \App\Models\Admin::distinct('company_name')->whereNotNull('company_name')->pluck('company_name');
        $today = now();
        $ecPresets = [
            'today' => \App\Helpers\EthiopianDateHelper::toEthiopian($today, false),
            '1'     => \App\Helpers\EthiopianDateHelper::toEthiopian($today->copy()->startOfMonth(), false),
            '3'     => \App\Helpers\EthiopianDateHelper::toEthiopian($today->copy()->subMonths(3), false),
            '6'     => \App\Helpers\EthiopianDateHelper::toEthiopian($today->copy()->subMonths(6), false),
            '12'    => \App\Helpers\EthiopianDateHelper::toEthiopian($today->copy()->subMonths(12), false),
        ];

        return view('super_admin.reports.create', compact('companies', 'ecPresets'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date',
            'date_from_ec' => 'nullable|string|max:20',
            'date_to_ec'   => 'nullable|string|max:20',
            'calendar_mode' => 'nullable|in:gc,ec',
            'report_type' => 'nullable|string',
            'status_filter' => 'nullable|string',
            'granularity' => 'nullable|string',
            'presentation_format' => 'nullable|in:table,letter',
            'report_language' => 'nullable|in:en,am',
            'period_label' => 'nullable|string|max:100',
            'include_metrics' => 'nullable|array',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $reportType = $request->report_type ?? 'comprehensive';
        $presentationFormat = $request->input('presentation_format', 'table');
        $reportLanguage = $request->input('report_language', 'en');
        $calendarMode = $request->input('calendar_mode', 'gc');
        $periodLabel = $request->input('period_label');
        $includeMetrics = $request->include_metrics ?? ['vehicles', 'drivers', 'requests', 'performance', 'accident', 'service'];

        $dateFromGc = $request->date_from;
        $dateToGc = $request->date_to;
        if ($calendarMode === 'ec') {
            if ($request->filled('date_from_ec')) {
                $converted = \App\Helpers\EthiopianDateHelper::toGregorian($request->date_from_ec);
                if ($converted) {
                    $dateFromGc = $converted->toDateString();
                }
            }
            if ($request->filled('date_to_ec')) {
                $converted = \App\Helpers\EthiopianDateHelper::toGregorian($request->date_to_ec);
                if ($converted) {
                    $dateToGc = $converted->toDateString();
                }
            }
        }

        if ($reportType === 'accident_report' && !in_array('accident', $includeMetrics)) {
            $includeMetrics[] = 'accident';
        }
        if ($reportType === 'service_report' && !in_array('service', $includeMetrics)) {
            $includeMetrics[] = 'service';
        }

        $query = \App\Models\VehicleRequest::query();

        // Apply date filters (always queried against GC DB columns)
        if (!empty($dateFromGc)) {
            $query->where('start_at', '>=', $dateFromGc . ' 00:00:00');
        }
        if (!empty($dateToGc)) {
            $query->where('start_at', '<=', $dateToGc . ' 23:59:59');
        }

        $companyFilter = $request->filled('company_name') ? $request->company_name : null;

        // Apply company filter (vehicle_requests links via director, department_head, driver, or vehicle)
        if ($companyFilter) {
            $directorIds = \App\Models\Director::where('company_name', $companyFilter)->pluck('id');
            $headIds = \App\Models\DepartmentHead::where('company_name', $companyFilter)->pluck('id');
            $driverIds = \App\Models\Driver::where('company_name', $companyFilter)->pluck('id');
            $carIds = \App\Models\Car::where('company_name', $companyFilter)->pluck('id');

            $query->where(function ($q) use ($directorIds, $headIds, $driverIds, $carIds) {
                $q->whereRaw('1 = 0');
                if ($directorIds->isNotEmpty()) {
                    $q->orWhereIn('director_id', $directorIds);
                }
                if ($headIds->isNotEmpty()) {
                    $q->orWhereIn('department_head_id', $headIds);
                }
                if ($driverIds->isNotEmpty()) {
                    $q->orWhereIn('driver_id', $driverIds);
                }
                if ($carIds->isNotEmpty()) {
                    $q->orWhereIn('vehicle_id', $carIds);
                }
            });
        }

        // Apply status filter
        if ($request->filled('status_filter') && $request->status_filter !== 'all') {
            if ($request->status_filter === 'completed') {
                $query->where(function ($q) {
                    $q->where('status', 'completed')->orWhere('trip_status', 'finished');
                });
            } else {
                $query->where('status', $request->status_filter);
            }
        }

        $results = $query->with(['director', 'departmentHead', 'vehicle', 'driver'])->latest()->get();
        
        $completedCount = $results->filter(fn ($r) => $r->status === 'completed' || $r->trip_status === 'finished')->count();
        $stats = [
            'total_requests' => $results->count(),
            'total_completed' => $completedCount,
            'total_pending' => $results->where('status', 'pending')->count(),
            'total_approved' => $results->where('status', 'approved')->count(),
            'total_rejected' => $results->where('status', 'rejected')->count(),
        ];

        // Add conditional stats based on included metrics
        if (in_array('vehicles', $includeMetrics)) {
            $vehicleQuery = \App\Models\Car::query();
            if ($companyFilter) {
                $vehicleQuery->where('company_name', $companyFilter);
            }
            $stats['total_vehicles'] = (clone $vehicleQuery)->count();
            $stats['active_vehicles'] = (clone $vehicleQuery)
                ->where('is_active', true)
                ->where('is_available', true)
                ->whereIn('maintenance_status', ['none', 'scheduled'])
                ->count();
            $stats['maintenance_vehicles'] = (clone $vehicleQuery)
                ->whereIn('maintenance_status', ['scheduled', 'in_progress'])
                ->count();
        }

        if (in_array('drivers', $includeMetrics)) {
            $driverQuery = \App\Models\Driver::query();
            if ($companyFilter) {
                $driverQuery->where('company_name', $companyFilter);
            }
            $stats['total_drivers'] = (clone $driverQuery)->count();
            $stats['active_drivers'] = (clone $driverQuery)->where('available', true)->count();
            $stats['busy_drivers'] = (clone $driverQuery)->where('available', false)->count();
        }

        if (in_array('requests', $includeMetrics)) {
            $durations = $results->filter(fn ($r) => $r->trip_start_time && $r->trip_end_time)
                ->map(fn ($r) => max(0, $r->trip_end_time->diffInMinutes($r->trip_start_time) / 60));
            $stats['avg_completion_time'] = $durations->isNotEmpty() ? round($durations->avg(), 2) : 0;
            $stats['requests_this_month'] = $results->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
            $stats['requests_last_month'] = $results->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->count();
        }

        if (in_array('performance', $includeMetrics)) {
            $stats['completion_rate'] = $results->count() > 0 ? round(($stats['total_completed'] / $results->count()) * 100, 2) : 0;
            $stats['approval_rate'] = $results->count() > 0 ? round((($stats['total_approved'] + $stats['total_completed']) / $results->count()) * 100, 2) : 0;
        }

        if (in_array('compliance', $includeMetrics)) {
            $stats['total_bureaus'] = \App\Models\Admin::distinct('company_name')->whereNotNull('company_name')->count('company_name');
            $stats['active_bureaus'] = \App\Models\Admin::whereNotNull('company_name')
                ->where(function ($q) {
                    $q->where('last_activity_at', '>=', now()->subDays(21))
                        ->orWhere('updated_at', '>=', now()->subDays(21));
                })
                ->distinct('company_name')
                ->count('company_name');
        }

        if (in_array('financial', $includeMetrics)) {
            $fuelQuery = \App\Models\FuelRequest::query();
            if ($companyFilter) {
                $fuelQuery->where('company_name', $companyFilter);
            }
            $stats['fuel_requests_count'] = (clone $fuelQuery)->count();
            $stats['approved_fuel_requests'] = (clone $fuelQuery)->where('status', 'approved')->count();
        }

        $accidentRecords = [];
        if (in_array('accident', $includeMetrics)) {
            $accidentData = $this->gatherAccidentData($companyFilter, $dateFromGc, $dateToGc);
            $stats = array_merge($stats, $accidentData['stats']);
            $accidentRecords = $accidentData['records'];
        }

        $serviceRecords = [];
        if (in_array('service', $includeMetrics)) {
            $serviceData = $this->gatherServiceData($companyFilter);
            $stats = array_merge($stats, $serviceData['stats']);
            $serviceRecords = $serviceData['records'];
        }

        $reference_no = 'SYS-REP-' . date('YmdHis') . '-' . strtoupper($reportType);

        $bureauBreakdown = $this->gatherBureauBreakdown($companyFilter, $results, $includeMetrics);
        $stamp = $this->resolveOfficialStamp($companyFilter);

        $startEc = $request->filled('date_from_ec') && $calendarMode === 'ec'
            ? $request->date_from_ec
            : ($dateFromGc ? \App\Helpers\EthiopianDateHelper::toEthiopian($dateFromGc, false) : null);
        $endEc = $request->filled('date_to_ec') && $calendarMode === 'ec'
            ? $request->date_to_ec
            : ($dateToGc ? \App\Helpers\EthiopianDateHelper::toEthiopian($dateToGc, false) : null);
        $generatedDateGc = date('F d, Y');
        $generatedDateEc = \App\Helpers\EthiopianDateHelper::toEthiopian(now(), false);

        $filtersPayload = array_merge($request->all(), [
            'date_from'           => $dateFromGc,
            'date_to'             => $dateToGc,
            'date_from_ec'        => $startEc,
            'date_to_ec'          => $endEc,
            'calendar_mode'       => $calendarMode,
            'presentation_format' => $presentationFormat,
            'report_language'     => $reportLanguage,
            'period_label'        => $periodLabel,
            'accident_records'    => $accidentRecords,
            'service_records'     => $serviceRecords,
            'bureau_breakdown'    => $bureauBreakdown,
        ]);

        return view('super_admin.reports.preview', [
            'results'             => $results,
            'bureauBreakdown'     => $bureauBreakdown,
            'stats'               => $stats,
            'type'                => $reportType,
            'start'               => $dateFromGc,
            'end'                 => $dateToGc,
            'startEc'             => $startEc,
            'endEc'               => $endEc,
            'calendarMode'        => $calendarMode,
            'generatedDateGc'     => $generatedDateGc,
            'generatedDateEc'     => $generatedDateEc,
            'reference_no'        => $reference_no,
            'filters'             => $filtersPayload,
            'granularity'         => $request->granularity ?? 'detailed',
            'presentationFormat'  => $presentationFormat,
            'reportLanguage'      => $reportLanguage,
            'periodLabel'         => $periodLabel,
            'stampUrl'            => $stamp['url'],
            'accidentRecords'     => $accidentRecords,
            'serviceRecords'      => $serviceRecords,
            'companyFilter'       => $companyFilter,
            'admin_notes'         => $request->admin_notes,
            'include_metrics'     => $includeMetrics,
        ]);
    }

    public function downloadPreview(Request $request)
    {
        $filters = json_decode($request->input('filters', '{}'), true) ?? [];
        $stats = json_decode($request->input('stats', '{}'), true) ?? [];
        $companyFilter = $filters['company_name'] ?? null;
        $stamp = $this->resolveOfficialStamp($companyFilter);
        $calendarMode = $request->input('calendar_mode', $filters['calendar_mode'] ?? 'gc');
        $startGc = $request->input('start_date', $filters['date_from'] ?? null);
        $endGc = $request->input('end_date', $filters['date_to'] ?? null);
        $startEc = $filters['date_from_ec'] ?? ($startGc ? \App\Helpers\EthiopianDateHelper::toEthiopian($startGc, false) : null);
        $endEc = $filters['date_to_ec'] ?? ($endGc ? \App\Helpers\EthiopianDateHelper::toEthiopian($endGc, false) : null);
        $generatedDateGc = date('F d, Y');
        $generatedDateEc = \App\Helpers\EthiopianDateHelper::toEthiopian(now(), false);

        return $this->exportGeneratedPayload([
            'type'               => $request->input('type', 'pdf'),
            'reference_no'       => $request->input('reference_no', 'SYS-REP-' . date('YmdHis')),
            'reportType'         => $request->input('report_type', 'comprehensive'),
            'start'              => $startGc,
            'end'                => $endGc,
            'startEc'            => $startEc,
            'endEc'              => $endEc,
            'calendarMode'       => $calendarMode,
            'companyFilter'      => $companyFilter,
            'stats'              => $stats,
            'filters'            => $filters,
            'presentationFormat' => $request->input('presentation_format', $filters['presentation_format'] ?? 'table'),
            'reportLanguage'     => $request->input('report_language', $filters['report_language'] ?? 'en'),
            'periodLabel'        => $filters['period_label'] ?? null,
            'stampUrl'           => $stamp['url'],
            'stampDataUri'       => $stamp['data_uri'],
            'bureauBreakdown'    => $filters['bureau_breakdown'] ?? [],
            'accidentRecords'    => $filters['accident_records'] ?? [],
            'serviceRecords'     => $filters['service_records'] ?? [],
            'adminRemarks'       => $request->input('admin_remarks', $filters['admin_notes'] ?? ''),
            'generatedBy'        => \Illuminate\Support\Facades\Auth::guard('super_admin')->user()->name ?? 'System Super Admin',
            'generatedDate'      => $calendarMode === 'ec' ? ($generatedDateEc . ' (EC)') : $generatedDateGc,
            'generatedDateGc'    => $generatedDateGc,
            'generatedDateEc'    => $generatedDateEc,
        ]);
    }

    public function store(Request $request)
    {
        switch ($request->report_type ?? 'comprehensive') {
            case 'vehicle_usage':
                $reportTitle = 'Vehicle Usage Analysis Report';
                break;
            case 'driver_performance':
                $reportTitle = 'Driver Operations Summary Report';
                break;
            case 'request_summary':
                $reportTitle = 'Request Summary Report';
                break;
            case 'bureau_activity':
                $reportTitle = 'Bureau Activity Report';
                break;
            case 'accident_report':
                $reportTitle = 'Vehicle Accident & Incident Report';
                break;
            case 'service_report':
                $reportTitle = 'Fleet Service & Maintenance Report';
                break;
            default:
                $reportTitle = 'Vehicle Management Performance Report';
        }

        $filters = json_decode($request->filters, true) ?? [];
        if ($request->filled('presentation_format')) {
            $filters['presentation_format'] = $request->presentation_format;
        }
        if ($request->filled('report_language')) {
            $filters['report_language'] = $request->report_language;
        }
        if ($request->filled('calendar_mode')) {
            $filters['calendar_mode'] = $request->calendar_mode;
        }

        $period = ($request->start_date ?: 'All Time') . ' to ' . ($request->end_date ?: 'Now');
        
        $report = Report::create([
            'reference_no' => $request->reference_no,
            'report_type'  => $request->report_type ?? 'comprehensive',
            'title'        => $reportTitle . ' (' . $period . ')',
            'description'  => 'Super Admin generated ' . strtolower($reportTitle) . ($request->admin_notes ? ' - ' . $request->admin_notes : ''),
            'admin_remarks'=> $request->admin_notes ?? ($request->admin_remarks ?: 'Generated with enhanced filtering options'),
            'filters'      => $filters,
            'stats'        => json_decode($request->stats, true) ?? [],
            'is_submitted' => false, // Super Admin reports don't submit to anyone
            'is_seen_by_super_admin' => true,
            'created_by'   => \Illuminate\Support\Facades\Auth::id(),
            'company_name' => $filters['company_name'] ?? 'SYSTEM',
        ]);

        return redirect()->route('super_admin.reports.show_saved', $report->id)->with('success', 'Enhanced report generated and saved successfully.');
    }

    public function showSaved(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $filters = is_string($report->filters) ? json_decode($report->filters, true) : ($report->filters ?? []);
        $presentationFormat = $request->query('format', $filters['presentation_format'] ?? 'table');
        $reportLanguage = $request->query('lang', $filters['report_language'] ?? 'en');
        $calendarMode = $request->query('cal', $filters['calendar_mode'] ?? 'gc');
        $startGc = $filters['date_from'] ?? null;
        $endGc = $filters['date_to'] ?? null;
        $startEc = $filters['date_from_ec'] ?? ($startGc ? \App\Helpers\EthiopianDateHelper::toEthiopian($startGc, false) : null);
        $endEc = $filters['date_to_ec'] ?? ($endGc ? \App\Helpers\EthiopianDateHelper::toEthiopian($endGc, false) : null);
        $generatedDateGc = $report->created_at ? $report->created_at->format('F d, Y') : date('F d, Y');
        $generatedDateEc = \App\Helpers\EthiopianDateHelper::toEthiopian($report->created_at ?? now(), false);
        $stamp = $this->resolveOfficialStamp($filters['company_name'] ?? null);
        $stampUrl = $stamp['url'];

        return view('super_admin.reports.show_record', compact(
            'report', 'presentationFormat', 'reportLanguage', 'calendarMode',
            'startEc', 'endEc', 'generatedDateGc', 'generatedDateEc', 'stampUrl'
        ));
    }

    public function downloadSaved(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $stats = is_string($report->stats) ? json_decode($report->stats, true) : ($report->stats ?? []);
        $filters = is_string($report->filters) ? json_decode($report->filters, true) : ($report->filters ?? []);
        $companyFilter = $filters['company_name'] ?? null;
        $stamp = $this->resolveOfficialStamp($companyFilter);
        $calendarMode = $request->query('cal', $filters['calendar_mode'] ?? 'gc');
        $startGc = $filters['date_from'] ?? null;
        $endGc = $filters['date_to'] ?? null;
        $startEc = $filters['date_from_ec'] ?? ($startGc ? \App\Helpers\EthiopianDateHelper::toEthiopian($startGc, false) : null);
        $endEc = $filters['date_to_ec'] ?? ($endGc ? \App\Helpers\EthiopianDateHelper::toEthiopian($endGc, false) : null);
        $generatedDateGc = $report->created_at ? $report->created_at->format('F d, Y') : date('F d, Y');
        $generatedDateEc = \App\Helpers\EthiopianDateHelper::toEthiopian($report->created_at ?? now(), false);

        $dlRes = $this->exportGeneratedPayload([
            'type'               => $request->query('type', 'pdf'),
            'reference_no'       => $report->reference_no,
            'reportType'         => $report->report_type,
            'start'              => $startGc,
            'end'                => $endGc,
            'startEc'            => $startEc,
            'endEc'              => $endEc,
            'calendarMode'       => $calendarMode,
            'companyFilter'      => $companyFilter,
            'stats'              => $stats,
            'filters'            => $filters,
            'presentationFormat' => $request->query('format', $filters['presentation_format'] ?? 'table'),
            'reportLanguage'     => $request->query('lang', $filters['report_language'] ?? 'en'),
            'periodLabel'        => $filters['period_label'] ?? null,
            'stampUrl'           => $stamp['url'],
            'stampDataUri'       => $stamp['data_uri'],
            'bureauBreakdown'    => $filters['bureau_breakdown'] ?? [],
            'accidentRecords'    => $filters['accident_records'] ?? [],
            'serviceRecords'     => $filters['service_records'] ?? [],
            'adminRemarks'       => $report->admin_remarks ?: '',
            'generatedBy'        => \App\Models\SuperAdmin::find($report->created_by)->name ?? 'System Super Admin',
            'generatedDate'      => $calendarMode === 'ec' ? ($generatedDateEc . ' (EC)') : $generatedDateGc,
            'generatedDateGc'    => $generatedDateGc,
            'generatedDateEc'    => $generatedDateEc,
        ]);

        return $dlRes;
    }

    public function destroySaved($id)
    {
        $report = Report::where('is_submitted', false)->findOrFail($id);
        $report->delete();

        return redirect()->route('super_admin.reports.index')->with('success', 'Generated report deleted successfully.');
    }

    public function bulkDestroySaved(Request $request)
    {
        $ids = array_filter(array_map('intval', (array) $request->input('ids', [])));
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No reports selected.');
        }

        $deleted = Report::where('is_submitted', false)->whereIn('id', $ids)->delete();

        return redirect()->route('super_admin.reports.index')->with('success', $deleted . ' generated report(s) deleted successfully.');
    }

    public function bulkExportSaved(Request $request)
    {
        $ids = array_filter(array_map('intval', explode(',', (string) $request->query('ids', ''))));
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No reports selected for download.');
        }

        $reports = Report::where('is_submitted', false)->whereIn('id', $ids)->latest()->get();
        if ($reports->isEmpty()) {
            return redirect()->back()->with('error', 'No matching generated reports found.');
        }

        if ($reports->count() === 1) {
            $single = $reports->first();
            $filters = is_string($single->filters) ? json_decode($single->filters, true) : ($single->filters ?? []);
            $stats = is_string($single->stats) ? json_decode($single->stats, true) : ($single->stats ?? []);
            return $this->exportGeneratedPayload([
                'type'               => $request->query('type', 'pdf'),
                'reference_no'       => $single->reference_no,
                'reportType'         => $single->report_type,
                'start'              => $filters['date_from'] ?? null,
                'end'                => $filters['date_to'] ?? null,
                'companyFilter'      => $filters['company_name'] ?? null,
                'stats'              => $stats,
                'filters'            => $filters,
                'presentationFormat' => $filters['presentation_format'] ?? 'table',
                'bureauBreakdown'    => $filters['bureau_breakdown'] ?? [],
                'accidentRecords'    => $filters['accident_records'] ?? [],
                'serviceRecords'     => $filters['service_records'] ?? [],
                'adminRemarks'       => $single->admin_remarks ?: '',
                'generatedBy'        => \App\Models\SuperAdmin::find($single->created_by)->name ?? 'System Super Admin',
                'generatedDate'      => $single->created_at ? $single->created_at->format('F d, Y') : date('F d, Y'),
            ]);
        }

        $type = $request->query('type', 'pdf');
        if ($type === 'csv' || $type === 'excel') {
            $ext = $type === 'excel' ? 'xls' : 'csv';
            $filename = 'selected_system_reports_' . now()->format('Ymd_His') . '.' . $ext;
            $headers = [
                'Content-type'        => $type === 'excel' ? 'application/vnd.ms-excel' : 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];
            return response()->stream(function () use ($reports) {
                if (ob_get_level()) {
                    ob_end_clean();
                }
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['#', 'Reference No', 'Title', 'Report Type', 'Scope', 'Generated Date']);
                foreach ($reports as $i => $rep) {
                    fputcsv($handle, [
                        $i + 1,
                        $rep->reference_no,
                        $rep->title,
                        ucwords(str_replace('_', ' ', $rep->report_type)),
                        $rep->company_name ?: 'SYSTEM',
                        $rep->created_at ? $rep->created_at->format('M d, Y h:i A') : '-',
                    ]);
                }
                fclose($handle);
            }, 200, $headers);
        }

        $rows = '';
        foreach ($reports as $i => $rep) {
            $rows .= '<tr>
                <td>' . ($i + 1) . '</td>
                <td><strong>#' . e($rep->reference_no) . '</strong></td>
                <td>' . e($rep->title) . '</td>
                <td>' . e(ucwords(str_replace('_', ' ', $rep->report_type))) . '</td>
                <td>' . e($rep->company_name ?: 'SYSTEM') . '</td>
                <td>' . ($rep->created_at ? $rep->created_at->format('d M Y, h:i A') : '-') . '</td>
            </tr>';
        }

        $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Selected System Reports</title>
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0f172a; }
                h2 { text-align: center; margin-bottom: 4px; }
                p.sub { text-align: center; color: #64748b; margin-top: 0; margin-bottom: 18px; font-size: 11px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
                th { background: #1e293b; color: #facc15; font-size: 10.5px; text-transform: uppercase; }
                tr:nth-child(even) td { background: #f8fafc; }
            </style></head><body>
            <h2>Vehicle Management System</h2>
            <p class="sub">Selected Generated System Reports (' . $reports->count() . ' records)</p>
            <table><thead><tr><th>#</th><th>Reference No</th><th>Title</th><th>Type</th><th>Scope</th><th>Generated Date</th></tr></thead>
            <tbody>' . $rows . '</tbody></table></body></html>';

        return \PDF::loadHTML($html)->download('selected_system_reports_' . now()->format('Ymd_His') . '.pdf');
    }

    private function getCompanyLogoUrl(string $companyName, ?\App\Models\Admin $admin = null): ?string
    {
        $setting = \App\Models\Setting::whereRaw('LOWER(company_name) = ?', [strtolower($companyName)])->first();
        if ($setting) {
            $logoFile = $setting->logo_transparent ?: $setting->logo_white;
            if ($logoFile && file_exists(public_path('uploads/Setting/' . $logoFile))) {
                return asset('uploads/Setting/' . $logoFile);
            }
        }

        $adminPhoto = $admin ? ($admin->profile_photo ?: $admin->image) : null;
        if ($adminPhoto) {
            if (\Illuminate\Support\Str::startsWith($adminPhoto, ['http://', 'https://'])) {
                return $adminPhoto;
            }
            if (\Illuminate\Support\Str::startsWith($adminPhoto, ['img/', 'assets/', 'uploads/', 'storage/'])) {
                return asset($adminPhoto);
            }
            return asset('storage/' . $adminPhoto);
        }

        return null;
    }

    private function exportGeneratedPayload(array $payload)
    {
        $type = $payload['type'] ?? 'pdf';
        $referenceNo = $payload['reference_no'] ?? ('SYS-REP-' . date('YmdHis'));

        if ($type === 'csv' || $type === 'excel') {
            $ext = $type === 'excel' ? 'xls' : 'csv';
            $filename = $referenceNo . '.' . $ext;
            $headers = [
                'Content-type'        => $type === 'excel' ? 'application/vnd.ms-excel' : 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma'              => 'no-cache',
                'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
                'Expires'             => '0',
            ];

            $callback = function () use ($payload, $referenceNo) {
                if (ob_get_level()) {
                    ob_end_clean();
                }
                $file = fopen('php://output', 'w');
                fputcsv($file, ['VEHICLE MANAGEMENT PERFORMANCE REPORT - ' . strtoupper(str_replace('_', ' ', $payload['reportType']))]);
                fputcsv($file, ['Reference', $referenceNo, 'Date', $payload['generatedDate']]);
                fputcsv($file, ['Bureau Scope', $payload['companyFilter'] ?: 'All Bureaus', 'Format', ucfirst($payload['presentationFormat'])]);
                fputcsv($file, []);

                fputcsv($file, ['GENERAL SUMMARY METRICS']);
                foreach (($payload['stats'] ?? []) as $key => $val) {
                    fputcsv($file, [ucwords(str_replace('_', ' ', $key)), $val]);
                }

                if (!empty($payload['bureauBreakdown'])) {
                    fputcsv($file, []);
                    fputcsv($file, ['BUREAU PERFORMANCE SUMMARY']);
                    fputcsv($file, ['Bureau', 'Total Trips', 'Completed Trips', 'Pending Requests', 'Total Vehicles', 'Available Vehicles', 'Total Drivers', 'Service Due/Active', 'Accidents']);
                    foreach ($payload['bureauBreakdown'] as $b) {
                        fputcsv($file, [
                            $b['company_name'],
                            $b['total_requests'],
                            $b['completed_trips'],
                            $b['pending_requests'],
                            $b['vehicles_total'],
                            $b['vehicles_available'],
                            $b['drivers_total'],
                            $b['service_attention'],
                            $b['accidents_total'],
                        ]);
                    }
                }

                if (!empty($payload['accidentRecords'])) {
                    fputcsv($file, []);
                    fputcsv($file, ['ACCIDENT & INCIDENT SUMMARY (GENERALIZED)']);
                    fputcsv($file, ['Bureau', 'Category', 'Total Incidents', 'Pending', 'Resolved']);
                    foreach ($payload['accidentRecords'] as $acc) {
                        fputcsv($file, [$acc['company_name'], $acc['category'], $acc['total'], $acc['pending'], $acc['resolved']]);
                    }
                }

                if (!empty($payload['serviceRecords'])) {
                    fputcsv($file, []);
                    fputcsv($file, ['SERVICE & MAINTENANCE SUMMARY (GENERALIZED)']);
                    fputcsv($file, ['Bureau', 'Total Fleet', 'Scheduled', 'In Progress', 'Overdue (5,000+ km)']);
                    foreach ($payload['serviceRecords'] as $srv) {
                        fputcsv($file, [$srv['company_name'], $srv['total_fleet'], $srv['scheduled'], $srv['in_progress'], $srv['overdue']]);
                    }
                }

                if (!empty($payload['adminRemarks'])) {
                    fputcsv($file, []);
                    fputcsv($file, ['SUPER ADMIN REMARKS', $payload['adminRemarks']]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        if (!is_dir(storage_path('fonts'))) {
            @mkdir(storage_path('fonts'), 0775, true);
        }

        $pdf = \PDF::loadView('super_admin.reports.generated_pdf', $payload);
        return $pdf->download($referenceNo . '.pdf');
    }

    private function gatherBureauBreakdown(?string $companyFilter, $results, array $includeMetrics): array
    {
        $companies = $companyFilter
            ? collect([$companyFilter])
            : \App\Models\Admin::whereNotNull('company_name')->distinct()->pluck('company_name');

        return $companies->map(function ($comp) use ($results) {
            $dirIds = \App\Models\Director::where('company_name', $comp)->pluck('id');
            $headIds = \App\Models\DepartmentHead::where('company_name', $comp)->pluck('id');
            $drvIds = \App\Models\Driver::where('company_name', $comp)->pluck('id');
            $cars = \App\Models\Car::where('company_name', $comp)->get();
            $carIds = $cars->pluck('id');

            $compRequests = $results->filter(function ($r) use ($dirIds, $headIds, $drvIds, $carIds) {
                return ($r->director_id && $dirIds->contains($r->director_id))
                    || ($r->department_head_id && $headIds->contains($r->department_head_id))
                    || ($r->driver_id && $drvIds->contains($r->driver_id))
                    || ($r->vehicle_id && $carIds->contains($r->vehicle_id));
            });

            $serviceAttention = $cars->filter(function ($c) {
                $kmSince = max(0, (int) ($c->mileage ?? 0) - (int) ($c->last_major_service_km ?? 0));
                return in_array($c->maintenance_status, ['scheduled', 'in_progress']) || $c->ai_status === 'warning' || $kmSince >= 5000;
            })->count();

            $accData = $this->gatherAccidentData($comp, null, null);

            return [
                'company_name'       => $comp,
                'total_requests'     => $compRequests->count(),
                'completed_trips'    => $compRequests->filter(fn ($r) => $r->status === 'completed' || $r->trip_status === 'finished')->count(),
                'pending_requests'   => $compRequests->where('status', 'pending')->count(),
                'vehicles_total'     => $cars->count(),
                'vehicles_available' => $cars->where('is_active', true)->where('is_available', true)->count(),
                'drivers_total'      => $drvIds->count(),
                'drivers_available'  => \App\Models\Driver::where('company_name', $comp)->where('available', true)->count(),
                'service_attention'  => $serviceAttention,
                'accidents_total'    => $accData['stats']['accident_total'] ?? 0,
            ];
        })->values()->all();
    }

    private function gatherAccidentData(?string $companyFilter, ?string $dateFrom, ?string $dateTo): array
    {
        $keywords = ['accident', 'crash', 'collision', 'damage', 'incident', 'injury', 'safety'];

        $complaintQuery = \App\Models\Complaint::query();
        if ($companyFilter) {
            $complaintQuery->where('company_name', $companyFilter);
        }
        if ($dateFrom) {
            $complaintQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $complaintQuery->whereDate('created_at', '<=', $dateTo);
        }

        $complaintQuery->where(function ($q) use ($keywords) {
            $q->whereIn('category', ['Safety Concern', 'Vehicle Issue']);
            foreach ($keywords as $kw) {
                $q->orWhereRaw('LOWER(COALESCE(subject, "")) LIKE ?', ["%{$kw}%"])
                    ->orWhereRaw('LOWER(COALESCE(message, "")) LIKE ?', ["%{$kw}%"])
                    ->orWhereRaw('LOWER(COALESCE(description, "")) LIKE ?', ["%{$kw}%"]);
            }
        });

        $complaints = $complaintQuery->get();

        // Generalized summary grouped by Bureau + Category (no personal driver names)
        $records = $complaints->groupBy(fn ($c) => ($c->company_name ?? 'N/A') . '|' . ($c->category ?? 'Incident'))
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'company_name' => $first->company_name ?? 'N/A',
                    'category'     => $first->category ?? 'Safety / Vehicle Incident',
                    'total'        => $group->count(),
                    'pending'      => $group->where('status', 'pending')->count(),
                    'resolved'     => $group->whereIn('status', ['resolved', 'closed'])->count(),
                ];
            })->values()->all();

        $pending = $complaints->where('status', 'pending')->count();
        $resolved = $complaints->whereIn('status', ['resolved', 'closed'])->count();

        return [
            'stats' => [
                'accident_total'    => $complaints->count(),
                'accident_pending'  => $pending,
                'accident_resolved' => $resolved,
            ],
            'records' => $records,
        ];
    }

    private function gatherServiceData(?string $companyFilter): array
    {
        $carQuery = \App\Models\Car::query();
        if ($companyFilter) {
            $carQuery->where('company_name', $companyFilter);
        }

        $cars = $carQuery->get();

        // Generalized fleet service breakdown by Bureau (no individual plate/driver details)
        $records = $cars->groupBy(fn ($c) => $c->company_name ?? 'Unassigned')
            ->map(function ($group, $comp) {
                return [
                    'company_name' => $comp,
                    'total_fleet'  => $group->count(),
                    'scheduled'    => $group->where('maintenance_status', 'scheduled')->count(),
                    'in_progress'  => $group->where('maintenance_status', 'in_progress')->count(),
                    'overdue'      => $group->filter(fn ($c) => ((int) ($c->mileage ?? 0) - (int) ($c->last_major_service_km ?? 0)) >= 5000)->count(),
                ];
            })->values()->all();

        return [
            'stats' => [
                'service_total_fleet'  => $cars->count(),
                'service_scheduled'    => $cars->where('maintenance_status', 'scheduled')->count(),
                'service_in_progress'  => $cars->where('maintenance_status', 'in_progress')->count(),
                'service_overdue'      => $cars->filter(fn ($c) => ((int) ($c->mileage ?? 0) - (int) ($c->last_major_service_km ?? 0)) >= 5000)->count(),
            ],
            'records' => $records,
        ];
    }


    public function show(\Illuminate\Http\Request $request, $company_name)
    {
        $query = Report::where('company_name', $company_name)
            ->where('is_submitted', true);

        // Filters
        if ($request->filled('report_type')) {
            $query->where('report_type', $request->report_type);
        }
        
        if ($request->filled('status')) {
            if ($request->status == 'replied') {
                $query->whereNotNull('reply');
            } elseif ($request->status == 'pending') {
                $query->whereNull('reply');
            }
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $reports = $query->orderBy('updated_at', 'desc')->get();
        
        // Get types for filter
        $report_types = Report::where('company_name', $company_name)
            ->where('is_submitted', true)
            ->distinct()
            ->pluck('report_type');

        // Mark all reports for this company as seen by Super Admin
        // We only mark them if we are viewing the main list (or we could mark filtered ones too, but let's stick to simple logic)
        Report::where('company_name', $company_name)
            ->where('is_submitted', true)
            ->where('is_seen_by_super_admin', false)
            ->update(['is_seen_by_super_admin' => true]);

        $companyName = $company_name;
        return view('super_admin.reports.show', compact('reports', 'company_name', 'companyName', 'report_types'));
    }

    public function detail($id)
    {
        $report = Report::findOrFail($id);
        
        // Ensure the report is marked as seen if accessed directly (though show() usually handles it)
        if (!$report->is_seen_by_super_admin) {
            $report->update(['is_seen_by_super_admin' => true]);
        }

        return view('super_admin.reports.detail', compact('report'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string',
            'super_admin_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png,csv,xlsx|max:10240'
        ]);

        $report = Report::findOrFail($id);
        $data = [
            'reply' => $request->reply,
            'replied_at' => now(),
            'reply_read' => false
        ];

        if ($request->hasFile('super_admin_file')) {
            $path = $request->file('super_admin_file')->store('super_admin_reports', 'public');
            $data['super_admin_file'] = $path;
        }

        $report->update($data);

        // Notify Admin
        if ($report->admin_id) {
            \App\Helpers\NotificationHelper::create(
                $report->admin_id,
                'App\Models\Admin',
                'report_reply',
                "Super Admin has replied to report #" . $report->reference_no,
                route('vehicle_manager.reports.show', ['company_name' => $report->company_name, 'id' => $report->id])
            );
        }

        \App\Models\Log::create([
            'action' => "Replied to Report #" . $report->reference_no . " (" . $report->company_name . ")",
            'user_id' => \Illuminate\Support\Facades\Auth::guard('super_admin')->id(),
        ]);

        return back()->with('success', 'Reply and notification sent successfully.');
    }

    public function export(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $type = $request->query('type', 'csv');

        // CSV / Excel Export
        if ($type == 'csv' || $type == 'excel') {
            $filename = "Bureau_Report_" . $report->reference_no . "." . ($type == 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $callback = function() use($report) {
                $file = fopen('php://output', 'w');

                // Header Section
                fputcsv($file, [strtoupper($report->company_name)]);
                fputcsv($file, ["Bureau of Transport & Communication"]);
                fputcsv($file, ["REPORT: " . strtoupper(str_replace('_', ' ', $report->report_type))]);
                fputcsv($file, ["Reference No: " . $report->reference_no]);
                $startDate = $report->filters['start_date'] ?? null;
                $endDate = $report->filters['end_date'] ?? null;
                $period = ($startDate && $endDate) ? "$startDate to $endDate" : "All Time";
                fputcsv($file, ["Period: " . $period]);
                fputcsv($file, []); 

                // Stats Section
                fputcsv($file, ["EXECUTIVE SUMMARY"]);
                $statsData = $report->stats;
                if (is_string($statsData)) {
                    $statsData = json_decode($statsData, true);
                }

                if (is_array($statsData)) {
                    foreach ($statsData as $label => $value) {
                         if (\Illuminate\Support\Str::contains(strtolower($label), 'completed')) continue;
                        fputcsv($file, [ucwords(str_replace('_', ' ', $label)), $value]);
                    }
                }
                fputcsv($file, []);

                // Remarks
                fputcsv($file, ["ADMIN REMARKS"]);
                fputcsv($file, [$report->admin_remarks ?: 'No remarks provided.']);
                fputcsv($file, []);

                // Super Admin Reply (Included for Super Admin Export)
                if($report->reply) {
                    fputcsv($file, ["SUPER ADMIN RESPONSE"]);
                    fputcsv($file, [$report->reply]);
                    fputcsv($file, ["Replied At", $report->replied_at ? $report->replied_at->format('Y-m-d H:i:s') : 'N/A']);
                    fputcsv($file, []);
                }

                // Audit
                fputcsv($file, ["AUDIT INFORMATION"]);
                fputcsv($file, ["Generated By", $report->created_by]);
                fputcsv($file, ["Created At", $report->created_at->format('Y-m-d H:i:s')]);
                fputcsv($file, ["System Authenticated", "YES"]);

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // PDF Export
        if ($type == 'pdf') {
            $pdf = \PDF::loadView('super_admin.reports.export_single_pdf', compact('report'));
            return $pdf->download("Bureau_Report_" . $report->reference_no . ".pdf");
        }

        // Word Export (Simple HTML wrapper with headers)
        if ($type == 'doc') {
             $filename = "Bureau_Report_" . $report->reference_no . ".doc";
             $headers = [
                 "Content-type"        => "application/msword",
                 "Content-Disposition" => "attachment; filename=$filename",
                 "Pragma"              => "no-cache",
                 "Expires"             => "0"
             ];
             return response()->stream(function() use ($report) {
                 echo view('super_admin.reports.export_single_pdf', compact('report'))->render();
             }, 200, $headers);
        }

        // HTML View (No Auto Print)
        if ($type == 'html') {
             return view('super_admin.reports.export_single_pdf', compact('report'))->with('print', false);
        }

        // Print View (Auto Print)
        if ($type == 'print') {
            return view('super_admin.reports.export_single_pdf', compact('report'))->with('print', true);
        }

        return redirect()->back()->with('error', 'Invalid export type selected.');
    }

    public function destroy($id)
    {
        $report = Report::where('is_submitted', true)->findOrFail($id);
        $company = $report->company_name;
        $ref = $report->reference_no;
        $report->delete();

        \App\Models\Log::create([
            'action' => "Deleted Bureau Report #{$ref} ({$company})",
            'user_id' => \Illuminate\Support\Facades\Auth::guard('super_admin')->id(),
        ]);

        return redirect()->back()->with('success', "Report #{$ref} deleted successfully.");
    }

    public function bulkDestroy(Request $request)
    {
        $ids = array_values(array_filter(array_map('intval', (array) $request->input('ids', []))));
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No reports selected for deletion.');
        }

        $count = Report::where('is_submitted', true)
            ->whereIn('id', $ids)
            ->delete();

        \App\Models\Log::create([
            'action' => "Bulk deleted {$count} submitted bureau report(s)",
            'user_id' => \Illuminate\Support\Facades\Auth::guard('super_admin')->id(),
        ]);

        return redirect()->back()->with('success', "{$count} selected report(s) deleted successfully.");
    }

    public function bulkExportSelected(Request $request)
    {
        $rawIds = $request->query('ids', '');
        $ids = array_values(array_filter(array_map('intval', explode(',', (string) $rawIds))));
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No reports selected for export.');
        }

        $reports = Report::where('is_submitted', true)
            ->whereIn('id', $ids)
            ->orderBy('updated_at', 'desc')
            ->get();

        if ($reports->isEmpty()) {
            return redirect()->back()->with('error', 'Selected reports were not found.');
        }

        $company_name = $reports->first()->company_name ?? 'Bureau';
        $type = $request->query('type', 'pdf');

        if ($type === 'csv' || $type === 'excel') {
            $filename = "Selected_Bureau_Reports_" . $company_name . "_" . date('Ymd_His') . "." . ($type === 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => $type === 'excel' ? "application/vnd.ms-excel" : "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $callback = function () use ($reports, $company_name) {
                if (ob_get_level()) {
                    ob_end_clean();
                }
                $file = fopen('php://output', 'w');
                fputcsv($file, ["Selected Bureau Reports: " . strtoupper($company_name)]);
                fputcsv($file, ["Generated On: " . now()->format('Y-m-d H:i:s')]);
                fputcsv($file, []);
                fputcsv($file, ["Reference No", "Bureau", "Report Type", "Submission Date", "Status", "Admin Remarks", "Super Admin Reply"]);

                foreach ($reports as $report) {
                    fputcsv($file, [
                        $report->reference_no,
                        $report->company_name,
                        ucwords(str_replace('_', ' ', $report->report_type)),
                        $report->created_at ? $report->created_at->format('Y-m-d H:i:s') : '',
                        $report->reply ? 'Replied' : 'Pending',
                        $report->admin_remarks,
                        $report->reply,
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        $pdf = \PDF::loadView('super_admin.reports.export_list_pdf', compact('reports', 'company_name'));
        return $pdf->download("Selected_Bureau_Reports_" . $company_name . "_" . date('Ymd_His') . ".pdf");
    }

    public function exportList(Request $request, $company_name)
    {
        $query = Report::where('company_name', $company_name)
            ->where('is_submitted', true);

        // Apply same filters as show method
        if ($request->filled('report_type')) {
            $query->where('report_type', $request->report_type);
        }
        
        if ($request->filled('status')) {
            if ($request->status == 'replied') {
                $query->whereNotNull('reply');
            } elseif ($request->status == 'pending') {
                $query->whereNull('reply');
            }
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $reports = $query->orderBy('updated_at', 'desc')->get();
        $type = $request->query('type', 'csv');

        // CSV / Excel Export
        if ($type == 'csv' || $type == 'excel') {
            $filename = "Bureau_Reports_List_" . $company_name . "_" . date('Ymd') . "." . ($type == 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $callback = function() use($reports, $company_name) {
                $file = fopen('php://output', 'w');

                fputcsv($file, ["Bureau Reports List: " . strtoupper($company_name)]);
                fputcsv($file, ["Generated On: " . now()->format('Y-m-d H:i:s')]);
                fputcsv($file, []);
                fputcsv($file, ["Reference No", "Report Type", "Description", "Submission Date", "Status", "Admin Remarks", "Super Admin Reply"]);

                foreach ($reports as $report) {
                    fputcsv($file, [
                        $report->reference_no,
                        ucwords(str_replace('_', ' ', $report->report_type)),
                        $report->description,
                        $report->created_at->format('Y-m-d H:i:s'),
                        $report->reply ? 'Replied' : 'Pending',
                        $report->admin_remarks,
                        $report->reply
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }
        
        // PDF Export
        if ($type == 'pdf') {
            $pdf = \PDF::loadView('super_admin.reports.export_list_pdf', compact('reports', 'company_name'));
            return $pdf->download("Bureau_Reports_List_" . $company_name . "_" . date('Ymd') . ".pdf");
        }
        
        // Print / HTML View
        if ($type == 'html' || $type == 'print') {
             return view('super_admin.reports.export_list_pdf', compact('reports', 'company_name'))->with('print', ($type == 'print'));
        }

        return redirect()->back()->with('error', 'Invalid export type selected.');
    }

    private function resolveOfficialStamp(?string $companyFilter): array
    {
        $stampFile = null;
        if (!empty($companyFilter) && strtoupper($companyFilter) !== 'SYSTEM') {
            $companySetting = \App\Models\Setting::whereRaw('LOWER(company_name) = ?', [strtolower($companyFilter)])->first();
            if ($companySetting && !empty($companySetting->official_stamp)) {
                $stampFile = $companySetting->official_stamp;
            }
        }

        if (!$stampFile) {
            $superSetting = \App\Models\SettingSup::first();
            if ($superSetting && !empty($superSetting->official_stamp)) {
                $stampFile = $superSetting->official_stamp;
            }
        }

        if ($stampFile) {
            $fullPath = public_path('uploads/Setting/' . $stampFile);
            if (file_exists($fullPath)) {
                $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'png');
                $mime = $ext === 'svg' ? 'image/svg+xml' : ($ext === 'jpg' ? 'image/jpeg' : 'image/' . $ext);
                $dataUri = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($fullPath));
                return ['url' => asset('uploads/Setting/' . $stampFile), 'data_uri' => $dataUri];
            }
        }

        return ['url' => null, 'data_uri' => null];
    }
}
