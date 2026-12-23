@extends('layouts.director')

@section('title', __('message.dashboard'))

@section('styles')
<style>
    .dir-banner {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 16px;
        padding: 28px 30px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }
    .dir-banner h2 { margin: 0 0 6px; font-size: 24px; font-weight: 800; }
    .dir-banner p { margin: 0; color: rgba(255,255,255,.72); }
    .dir-date { background: rgba(255,255,255,.08); border-radius: 12px; padding: 10px 14px; font-weight: 700; }
    .dir-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 22px; }
    .dir-stat {
        background: #fff;
        border-radius: 16px;
        padding: 18px 18px 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }
    .dir-stat span { display: block; color: #64748b; font-size: 12px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; }
    .dir-stat strong { display: block; margin-top: 8px; font-size: 30px; color: #0f172a; line-height: 1; }
    .dir-stat i { float: right; width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: rgba(250, 204, 21, .18); color: #a16207; }
    .dir-panel {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 20px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        margin-bottom: 22px;
        height: 100%;
    }
    .dir-panel h3 { margin: 0 0 16px; font-size: 16px; font-weight: 800; color: #0f172a; }
    .dir-table { width: 100%; border-collapse: collapse; }
    .dir-table th { text-align: left; font-size: 11px; letter-spacing: .4px; text-transform: uppercase; color: #94a3b8; padding: 8px 6px; }
    .dir-table td { padding: 12px 6px; border-top: 1px solid #f1f5f9; color: #1e293b; font-size: 14px; }
    .dir-pill { display: inline-flex; border-radius: 999px; padding: 4px 10px; font-size: 11px; font-weight: 800; background: #fef3c7; color: #92400e; }
    html.dark-mode .dir-stat, html.dark-mode .dir-panel { background: #111827 !important; border-color: #1f2937 !important; }
    html.dark-mode .dir-stat strong, html.dark-mode .dir-panel h3, html.dark-mode .dir-table td { color: #f8fafc !important; }
    html.dark-mode .dir-table td { border-top-color: #1f2937 !important; }
    @media (max-width: 991px) {
        .dir-grid { grid-template-columns: 1fr 1fr; }
        .dir-banner { flex-direction: column; align-items: flex-start; }
    }
    @media (max-width: 640px) { .dir-grid { grid-template-columns: 1fr; } }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="dir-banner">
        <div>
            <h2>Welcome back, {{ explode(' ', Auth::guard('director')->user()->director_name)[0] }}</h2>
            <p>Assignments, fuel cards, and trip activity for your bureau.</p>
        </div>
        <div class="dir-date"><i class="far fa-calendar-alt"></i> {{ now()->format('l, F j, Y') }}</div>
    </div>

    <div class="dir-grid">
        <div class="dir-stat"><i class="fas fa-inbox"></i><span>Waiting for you</span><strong>{{ $pendingAcceptance }}</strong></div>
        <div class="dir-stat"><i class="fas fa-check"></i><span>Accepted</span><strong>{{ $totalAccepted }}</strong></div>
        <div class="dir-stat"><i class="fas fa-flag-checkered"></i><span>Completed</span><strong>{{ $totalCompleted }}</strong></div>
        <div class="dir-stat"><i class="fas fa-list"></i><span>All assignments</span><strong>{{ $totalAssignments }}</strong></div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="dir-panel">
                <h3>Assignments over 6 months</h3>
                <div id="director-trend"></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="dir-panel">
                <h3>Requests by department</h3>
                <div id="director-depts"></div>
                @if($departmentStats->isEmpty())
                    <p class="text-muted mb-0">No department requests yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="dir-panel">
                <h3>Needs your acceptance</h3>
                <table class="dir-table">
                    <thead><tr><th>Destination</th><th>Vehicle</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($pendingAssignments as $trip)
                        <tr>
                            <td>{{ $trip->destination ?? '—' }}</td>
                            <td>{{ $trip->vehicle->name ?? 'Not assigned' }}</td>
                            <td><span class="dir-pill">Pending</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No assignments are waiting.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="dir-panel">
                <h3>Recent activity</h3>
                <table class="dir-table">
                    <thead><tr><th>From</th><th>To</th><th>When</th></tr></thead>
                    <tbody>
                    @forelse($recentActivity as $act)
                        <tr>
                            <td>{{ $act->departmentHead->name ?? 'Bureau' }}</td>
                            <td>{{ $act->destination ?? '—' }}</td>
                            <td>{{ optional($act->created_at)->format('d M') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No recent trips.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var dark = document.documentElement.classList.contains('dark-mode');
    var ink = dark ? '#e5e7eb' : '#64748b';
    var paper = 'transparent';
    var trend = document.querySelector('#director-trend');
    if (trend) {
        new ApexCharts(trend, {
            chart: { type: 'area', height: 280, toolbar: { show: false }, background: paper, foreColor: ink },
            series: [{ name: 'Assignments', data: @json($counts) }],
            xaxis: { categories: @json($months) },
            colors: ['#facc15'],
            stroke: { curve: 'smooth', width: 3 },
            fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.05 } },
            dataLabels: { enabled: false },
            grid: { borderColor: dark ? '#334155' : '#f1f5f9' },
            theme: { mode: dark ? 'dark' : 'light' }
        }).render();
    }
    var depts = document.querySelector('#director-depts');
    if (depts && @json($departmentStats->isNotEmpty())) {
        new ApexCharts(depts, {
            chart: { type: 'bar', height: 280, toolbar: { show: false }, background: paper, foreColor: ink },
            series: [{ name: 'Requests', data: @json($departmentStats->pluck('count')) }],
            plotOptions: { bar: { horizontal: true, borderRadius: 6, barHeight: '46%' } },
            colors: ['#38bdf8'],
            xaxis: { categories: @json($departmentStats->pluck('department')) },
            dataLabels: { enabled: false },
            grid: { borderColor: dark ? '#334155' : '#f1f5f9' },
            theme: { mode: dark ? 'dark' : 'light' }
        }).render();
    }
});
</script>
@endsection
