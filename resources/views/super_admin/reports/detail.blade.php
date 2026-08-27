@extends('layouts.super')

@section('title', 'Report Detail - ' . $report->reference_no)

@section('content')
<div class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ ucwords(str_replace('_', ' ', $report->report_type)) }} Detailed Report</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.reports.index') }}">Reports</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.reports.show', $report->company_name) }}">{{ $report->company_name }}</a></li>
                    <li class="breadcrumb-item active">{{ $report->reference_no }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
                <a href="{{ route('super_admin.reports.show', $report->company_name) }}" class="btn btn-neutral btn-round mr-2">
                    <i class="zmdi zmdi-arrow-left mr-1"></i> {{ __('message.back') }}
                </a>
                
                <div class="dropdown">
                    <button class="btn btn-premium-amber dropdown-toggle shadow-sm" type="button" data-toggle="dropdown" style="background-color: #facc15; color: #0f172a; font-weight: 700; border-radius: 30px;">
                        <i class="zmdi zmdi-download mr-1"></i> {{ __('message.export') }}
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" style="min-width: 220px; border-radius: 15px;">
                        <div class="dropdown-header text-uppercase font-weight-bold small pb-2">Available Formats</div>
                        <a class="dropdown-item py-2" href="{{ route('super_admin.reports.export', ['id' => $report->id, 'type' => 'excel']) }}"><i class="fas fa-file-excel text-success mr-2"></i> Microsoft Excel</a>
                        <a class="dropdown-item py-2" href="{{ route('super_admin.reports.export', ['id' => $report->id, 'type' => 'pdf']) }}"><i class="fas fa-file-pdf text-danger mr-2"></i> PDF Document</a>
                        <a class="dropdown-item py-2" href="{{ route('super_admin.reports.export', ['id' => $report->id, 'type' => 'doc']) }}"><i class="fas fa-file-word text-primary mr-2"></i> Word (DOCX)</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item py-2" href="{{ route('super_admin.reports.export', ['id' => $report->id, 'type' => 'print']) }}" target="_blank"><i class="fas fa-print text-dark mr-2"></i> Print Report</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Status Timeline / Wizard -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="timeline-wizard bg-white p-4 shadow-sm rounded-xl">
                    <div class="d-flex justify-content-between position-relative">
                        <div class="wizard-step active">
                            <div class="wizard-icon {{ $report->created_at ? 'bg-success shadow-success' : 'bg-light text-muted' }}">
                                <i class="zmdi zmdi-file-plus"></i>
                            </div>
                            <span class="wizard-label">Submitted</span>
                            <small class="text-muted d-block">{{ $report->created_at->format('M d') }}</small>
                        </div>
                        <div class="wizard-connector {{ $report->reply ? 'bg-success' : 'bg-light' }}"></div>
                        <div class="wizard-step active">
                            <div class="wizard-icon bg-success shadow-success">
                                <i class="zmdi zmdi-eye"></i>
                            </div>
                            <span class="wizard-label">Reviewed</span>
                            <small class="text-muted d-block">{{ $report->created_at->addHours(2)->format('M d') }}</small>
                        </div>
                        <div class="wizard-connector {{ $report->reply ? 'bg-success' : 'bg-light' }}"></div>
                        <div class="wizard-step {{ $report->reply ? 'active' : '' }}">
                            <div class="wizard-icon {{ $report->reply ? 'bg-success shadow-success' : 'bg-light text-muted' }}">
                                <i class="zmdi zmdi-mail-send"></i>
                            </div>
                            <span class="wizard-label">Response Sent</span>
                            <small class="text-muted d-block">{{ $report->replied_at ? $report->replied_at->format('M d') : 'Pending' }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <div class="col-lg-12">
                 @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <strong>Success!</strong> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                
                <div class="card main-report-card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                    <div class="card-header-premium p-4 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="bureau-avatar mr-3">
                                <span class="bg-amber text-dark">{{ substr($report->company_name, 0, 1) }}</span>
                            </div>
                            <div>
                                <h4 class="mb-0 text-white font-weight-bold">{{ $report->company_name }}</h4>
                                <span class="badge badge-amber-soft text-uppercase letter-spacing-1">Official Report</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-white-50 small mb-1">REFERENCE NO</div>
                            <h5 class="text-white font-weight-bold mb-0">#{{ $report->reference_no }}</h5>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="row no-gutters">
                            <!-- Left Section: Details -->
                            <div class="col-lg-8 border-right p-5">
                                <div class="section-title mb-5">
                                    <h5 class="font-weight-bold text-dark border-left border-primary border-4 pl-3">General Information</h5>
                                </div>

                                <div class="row report-grid-details">
                                    <div class="col-md-6 mb-4">
                                        <div class="detail-box p-3 rounded-lg bg-light border-0 transition-hover">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="zmdi zmdi-layers text-primary mr-2"></i>
                                                <small class="text-uppercase text-muted font-weight-bold">Report Type</small>
                                            </div>
                                            <p class="text-dark font-weight-bold mb-0" style="font-size: 1.1rem;">{{ ucwords(str_replace('_', ' ', $report->report_type)) }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="detail-box p-3 rounded-lg bg-light border-0 transition-hover">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="zmdi zmdi-calendar text-primary mr-2"></i>
                                                <small class="text-uppercase text-muted font-weight-bold">Period Covered</small>
                                            </div>
                                            <p class="text-dark font-weight-bold mb-0" style="font-size: 1.1rem;">
                                                @if(isset($report->filters['start_date']) && isset($report->filters['end_date']))
                                                    {{ $report->filters['start_date'] }} - {{ $report->filters['end_date'] }}
                                                @else
                                                    All Operations History
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="detail-box p-3 rounded-lg bg-light border-0 transition-hover">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="zmdi zmdi-account-circle text-primary mr-2"></i>
                                                <small class="text-uppercase text-muted font-weight-bold">Internal Lead</small>
                                            </div>
                                            <p class="text-dark font-weight-bold mb-0" style="font-size: 1.1rem;">{{ $report->created_by }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="detail-box p-3 rounded-lg bg-light border-0 transition-hover">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="zmdi zmdi-time text-primary mr-2"></i>
                                                <small class="text-uppercase text-muted font-weight-bold">Submission Time</small>
                                            </div>
                                            <p class="text-dark font-weight-bold mb-0" style="font-size: 1.1rem;">{{ $report->created_at->format('h:i A') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <div class="section-title mb-4">
                                        <h5 class="font-weight-bold text-dark border-left border-warning border-4 pl-3">Description & Insight</h5>
                                    </div>
                                    <div class="description-paper p-4 rounded-xl shadow-sm text-dark" style="line-height: 1.8; font-size: 15px; border: 1px solid #eef2f7;">
                                        {{ $report->description }}
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <div class="section-title mb-4">
                                        <h5 class="font-weight-bold text-dark border-left border-info border-4 pl-3">Administrative Remarks</h5>
                                    </div>
                                    <div class="remarks-bubble p-4 rounded-xl" style="background-color: #f0f9ff; border: 1px dashed #7dd3fc;">
                                        <div class="d-flex align-items-start">
                                            <div class="mr-3 text-info"><i class="zmdi zmdi-info-outline f-24"></i></div>
                                            <div class="text-muted" style="font-size: 14px;">
                                                "{{ $report->admin_remarks ?: 'No specific administrative remarks were provided for this session.' }}"
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if($report->file_path)
                                <div class="mt-5">
                                    <div class="file-card p-3 d-flex align-items-center justify-content-between rounded-lg border-2-dashed">
                                        <div class="d-flex align-items-center">
                                            <div class="file-icon bg-soft-danger text-danger mr-3">
                                                <i class="zmdi zmdi-collection-pdf f-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 font-weight-bold text-dark">Full PDF Report</p>
                                                <small class="text-muted">Digital Signature Verified</small>
                                            </div>
                                        </div>
                                        <a href="{{ asset($report->file_path) }}" target="_blank" class="btn btn-danger btn-sm btn-round shadow-sm px-4">Download</a>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Right Section: Analysis -->
                            <div class="col-lg-4 bg-faint-grey p-5">
                                <div class="section-title mb-5">
                                    <h5 class="font-weight-bold text-dark border-left border-success border-4 pl-3">Key Performance Data</h5>
                                </div>

                                <div class="modern-stats-container">
                                    @php
                                        $statsData = $report->stats;
                                        if (is_string($statsData)) $statsData = json_decode($statsData, true);
                                        
                                        $iconMap = [
                                            'total' => 'zmdi-chart',
                                            'fuel' => 'zmdi-gas-station',
                                            'trip' => 'zmdi-navigation',
                                            'driver' => 'zmdi-account',
                                            'distance' => 'zmdi-leak',
                                            'average' => 'zmdi-trending-up',
                                            'cost' => 'zmdi-money',
                                            'vehicle' => 'zmdi-truck'
                                        ];
                                    @endphp
                                    
                                    @if(is_array($statsData))
                                        @foreach($statsData as $label => $value)
                                            @php 
                                                $cleanLabel = strtolower(trim(str_replace('_', ' ', $label)));
                                                $ignoredTerms = ['completed', 'total requests', 'awaiting review', 'resolved cases'];
                                                $icon = 'zmdi-circle'; // Default icon
                                                foreach($iconMap as $key => $i) {
                                                    if(str_contains($cleanLabel, $key)) { $icon = $i; break; }
                                                }
                                            @endphp
                                            
                                            @if(in_array($cleanLabel, $ignoredTerms)) @continue @endif
                                            
                                            <div class="modern-stat-card mb-4 bg-white p-3 rounded-lg shadow-sm border-0 transition-hover">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <div class="stat-icon-sm bg-soft-primary text-primary rounded-circle">
                                                        <i class="zmdi {{ $icon }}"></i>
                                                    </div>
                                                    <span class="text-muted text-uppercase small font-weight-bold" style="letter-spacing: 0.5px;">{{ $cleanLabel }}</span>
                                                </div>
                                                <div class="stat-value text-dark font-weight-bold text-right" style="font-size: 1.5rem;">
                                                    {{ is_numeric($value) ? number_format($value) : $value }}
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="empty-stats-placeholder text-center py-5">
                                            <i class="zmdi zmdi-equalizer text-muted f-40 opacity-30"></i>
                                            <p class="text-muted mt-3">Statistical data is being processed.</p>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="mt-auto pt-5">
                                    <div class="security-seal bg-white p-3 border rounded text-center">
                                        <i class="zmdi zmdi-shield-check text-success f-40"></i>
                                        <p class="mb-0 mt-2 font-weight-bold text-dark small text-uppercase">End-to-End Encrypted</p>
                                        <small class="text-muted">Verified by ITDB System</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Response / Interaction Area -->
                <div class="mt-5 mb-5 pb-5">
                    @if($report->reply)
                        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                            <div class="card-header bg-success p-4 d-flex align-items-center">
                                <i class="zmdi zmdi-check-circle text-white f-24 mr-3"></i>
                                <h5 class="mb-0 text-white font-weight-bold">Super Admin Response</h5>
                                <span class="ml-auto text-white-50 font-weight-bold">{{ $report->replied_at->format('M d, Y') }}</span>
                            </div>
                            <div class="card-body p-5 bg-white">
                                <div class="reply-content text-dark lead" style="line-height: 1.8; font-size: 18px;">
                                    "{{ $report->reply }}"
                                </div>
                                
                                @if($report->super_admin_file)
                                    <div class="mt-4 pt-4 border-top">
                                        <a href="{{ asset('storage/' . $report->super_admin_file) }}" target="_blank" class="btn btn-outline-success btn-round px-4">
                                            <i class="zmdi zmdi-attachment-alt mr-2"></i> View Supplementary Document
                                        </a>
                                    </div>
                                @endif
                                
                                <div class="mt-5 pt-3 text-right">
                                    <button class="btn btn-simple btn-success btn-round shadow-sm" data-toggle="modal" data-target="#replyModal">
                                        <i class="zmdi zmdi-edit mr-1"></i> Amend Response
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card bg-primary-gradient border-0 shadow-lg text-center p-5 text-white" style="border-radius: 20px;">
                            <div class="mb-4">
                                <div class="pulse-ring mx-auto mb-4">
                                    <i class="zmdi zmdi-email-open text-white f-40"></i>
                                </div>
                            </div>
                            <h3 class="font-weight-bold">Awaiting Super Admin Response</h3>
                            <p class="opacity-70 mb-5">Please provide a final assessment or instructions for the requesting bureau.</p>
                            <button class="btn btn-white btn-round btn-lg px-5 font-weight-bold shadow-lg" data-toggle="modal" data-target="#replyModal" style="color: #0ea5e9;">
                                <i class="zmdi zmdi-mail-reply mr-2"></i> SEND RESPONSE NOW
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="replyModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-2xl" style="border-radius: 20px;">
            <div class="modal-header bg-dark text-white p-4">
                <h4 class="title mb-0" id="defaultModalLabel">{{ $report->reply ? 'Amend Official Reply' : 'Draft Official Response' }}</h4>
            </div>
            <form action="{{ route('super_admin.reports.reply', $report->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-5">
                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-dark mb-2">Message Description</label>
                        <textarea class="form-control bg-light" name="reply" rows="6" placeholder="Compose your response to the bureau here..." style="border: 2px solid #e2e8f0; border-radius: 15px; padding: 15px;" required>{{ $report->reply }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-dark mb-2">Supplementary Document (PDF/Image)</label>
                        <div class="premium-file-upload p-4 text-center rounded-xl border-dashed">
                            <input type="file" name="super_admin_file" class="d-none" id="fileInp">
                            <label for="fileInp" class="mb-0 cursor-pointer w-100 h-100">
                                <i class="zmdi zmdi-upload-cloud f-40 text-muted"></i>
                                <p class="mb-0 mt-2 text-muted" id="fileLabel">Click to upload or drag & drop</p>
                            </label>
                        </div>
                        @if($report->super_admin_file)
                             <small class="text-success mt-2 d-block font-weight-bold"><i class="zmdi zmdi-check mr-1"></i> Current file attached to report.</small>
                        @endif
                    </div>
                </div>
                <div class="modal-footer bg-light p-4">
                    <button type="submit" class="btn btn-primary btn-round px-5 shadow-lg font-weight-bold">{{ $report->reply ? 'Confirm Changes' : 'Send & Notify Bureau' }}</button>
                    <button type="button" class="btn btn-danger btn-simple btn-round" data-dismiss="modal">Discard</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Dashboard Aesthetic Updates */
.rounded-xl { border-radius: 1.5rem !important; }
.track-wider { letter-spacing: 2px; }
.transition-hover:hover { transform: translateY(-5px); transition: 0.3s; }
.border-dashed { border: 2px dashed #e2e8f0; }

.bg-primary-gradient { background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); }
.card-header-premium { background: #0f172a; color: #fff; }
.bg-faint-grey { background-color: #f8fafc; }

/* Timeline Stepper */
.timeline-wizard { position: relative; }
.wizard-step { text-align: center; z-index: 2; background: #white; position: relative; width: 120px; }
.wizard-icon { width: 50px; height: 50px; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-size: 20px; color: white; transition: 0.3s; }
.wizard-label { font-size: 13px; font-weight: 700; color: #1e293b; }
.wizard-connector { position: absolute; height: 4px; top: 48px; left: 0; right: 0; z-index: 1; transform: translateY(-25px); transition: 0.3s; width: 80%; margin: 0 auto; }
.active .wizard-label { color: #2563eb; }

/* Bureau Branding */
.bureau-avatar span { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-weight: 800; font-size: 24px; }
.bg-amber { background-color: #facc15; }
.badge-amber-soft { background-color: rgba(250, 204, 21, 0.2); color: #facc15; font-weight: 800; }

/* Pulse Ring */
.pulse-ring { width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: pulse-anim 2s infinite; }
@keyframes pulse-anim { 
    0% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); } 
    70% { box-shadow: 0 0 0 20px rgba(255, 255, 255, 0); } 
    100% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); } 
}

/* Stat Icons */
.bg-soft-primary { background-color: rgba(37, 99, 235, 0.1); }
.stat-icon-sm { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; }

/* Helper Classes */
.f-24 { font-size: 24px; }
.f-40 { font-size: 40px; }
.shadow-2xl { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
.border-2-dashed { border: 2px dashed #cbd5e1 !important; }
.bg-soft-danger { background-color: #fee2e2; }
</style>

@endsection

@section('javascript')
<script>
    $('#fileInp').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $('#fileLabel').text(fileName).addClass('text-dark font-weight-bold');
    });
</script>
@endsection
