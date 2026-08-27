@extends('layouts.department_head')

@section('title', 'Edit Complaint')

@section('content')
<div class="block-header">
    <div class="row align-items-center mb-0">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Edit Complaint</h2>
            <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('department.complaints.index') }}">Complaints</a></li>
                <li class="breadcrumb-item active">Edit #{{ $complaint->id }}</li>
            </ul>
        </div>
        <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <a href="{{ route('department.complaints.index') }}" class="btn btn-outline-secondary btn-round">
                <i class="zmdi zmdi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</div>

<div class="container-fluid" style="padding-top: 0 !important;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header" style="background: #000; color: #fff; padding: 25px;">
                    <h5 class="mb-0 font-weight-bold" style="color: #fff !important;"><i class="zmdi zmdi-edit mr-2" style="color: #facc15;"></i> Update Your Feedback</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('department.complaints.update', $complaint->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold text-uppercase text-muted mb-2" style="font-size: 11px;">Subject of Concern</label>
                                    <input type="text" name="subject" class="form-control" value="{{ old('subject', $complaint->subject) }}" required style="border-radius: 12px; height: 50px; border: 1px solid #e2e8f0;">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold text-uppercase text-muted mb-2" style="font-size: 11px;">Priority Level</label>
                                    <select name="priority" class="form-control" style="border-radius: 12px; height: 50px; border: 1px solid #e2e8f0;">
                                        <option value="low" {{ $complaint->priority == 'low' ? 'selected' : '' }}>Low - General Feedback</option>
                                        <option value="medium" {{ $complaint->priority == 'medium' ? 'selected' : '' }}>Medium - Issue Observed</option>
                                        <option value="high" {{ $complaint->priority == 'high' ? 'selected' : '' }}>High - Urgent Action Needed</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-uppercase text-muted mb-2" style="font-size: 11px;">Detailed Explanation</label>
                            <textarea name="message" class="form-control" rows="8" required style="border-radius: 15px; border: 1px solid #e2e8f0; padding: 15px;">{{ old('message', $complaint->message) }}</textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-dark btn-round px-5 py-2 font-weight-bold" style="background: #000; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                <i class="zmdi zmdi-check-circle mr-2"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Spacing Fix */
    .block-header { padding: 0 !important; margin-bottom: 20px !important; }
</style>
@endsection
