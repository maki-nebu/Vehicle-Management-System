@extends('layouts.employee')

@section('title', 'Available Vehicle')

@section('content')
    <!-- Minimalist Header -->
    <div class="block-header" style="margin-bottom: 30px;">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #ffffff !important; font-size: 24px;">{{ __('message.available_vehicle') ?? 'Available Vehicle' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}" style="color: #ffffff !important; font-weight: 500;"><i class="zmdi zmdi-home" style="color: #ffffff !important;"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active" style="color: #ffffff !important; font-weight: 600;">{{ __('message.available_vehicle') ?? 'Available Vehicle' }}</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12">
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Modern Filter Bar - Simplified -->
        <div class="row clearfix mb-4">
            <div class="col-lg-12">
                <div class="filter-card-premium" style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                    <form action="{{ route('employee.available_cars') }}" method="GET" class="filter-form">
                        <div class="row align-items-end">
                            <!-- Search -->
                            <div class="col-md-6 mb-2 mb-md-0">
                                <label class="filter-label" style="font-weight: 800; font-size: 11px; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;">{{ __('message.search') ?? 'SEARCH' }}</label>
                                <div class="input-with-icon" style="position: relative;">
                                    <i class="zmdi zmdi-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                                    <input type="text" name="search" class="form-control" style="padding-left: 45px; height: 48px; border-radius: 10px; border: 1px solid #e2e8f0;" placeholder="{{ __('message.search_placeholder') ?? 'Search cars...' }}" value="{{ request('search') }}">
                                </div>
                            </div>

                            <!-- Type -->
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label class="filter-label" style="font-weight: 800; font-size: 11px; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;">{{ __('message.car_type') ?? 'CAR TYPE' }}</label>
                                <select name="type" class="form-control selectpicker" style="height: 48px; border-radius: 10px; border: 1px solid #e2e8f0;">
                                    <option value="">{{ __('message.all_types') ?? 'All Types' }}</option>
                                    <option value="Sedan" {{ request('type') == 'Sedan' ? 'selected' : '' }}>Sedan</option>
                                    <option value="SUV" {{ request('type') == 'SUV' ? 'selected' : '' }}>SUV</option>
                                    <option value="Truck" {{ request('type') == 'Truck' ? 'selected' : '' }}>Truck</option>
                                    <option value="Van" {{ request('type') == 'Van' ? 'selected' : '' }}>Van</option>
                                    <option value="Bus" {{ request('type') == 'Bus' ? 'selected' : '' }}>Bus</option>
                                </select>
                            </div>

                            <!-- Actions -->
                            <div class="col-md-2 d-flex" style="gap: 10px;">
                                <button type="submit" class="btn btn-dark" style="height: 48px; border-radius: 10px; flex: 1; font-weight: 700; background: #0f172a; border: none;">
                                    <i class="zmdi zmdi-filter-list"></i> {{ __('message.filter') ?? 'FILTER' }}
                                </button>
                                <a href="{{ route('employee.available_cars') }}" class="btn btn-light d-flex align-items-center justify-content-center" style="height: 48px; width: 48px; border-radius: 10px; border: 1px solid #e2e8f0;" title="Reset">
                                    <i class="zmdi zmdi-refresh"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Cars Section -->
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card resource-main-card">
                    <div class="header">
                        <h2><strong>{{ __('message.available_cars') }}</strong></h2>
                    </div>
                    <div class="body">
                        <div id="cars-grid" class="row clearfix">
                            @forelse($cars as $car)
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                <div class="resource-card">
                                    <div class="resource-number">#{{ ($cars->currentPage()-1) * $cars->perPage() + $loop->iteration }}</div>
                                    <div class="resource-header gradient-car">
                                        @php
                                            $url = asset('img/ford.jpg'); // Fallback
                                            if ($car->image) {
                                                // Check uploads/Car first (where controller puts it)
                                                if (file_exists(public_path('uploads/Car/' . $car->image))) {
                                                    $url = asset('uploads/Car/' . $car->image);
                                                }
                                                // Check storage/cars
                                                elseif (file_exists(public_path('storage/cars/' . $car->image))) {
                                                    $url = asset('storage/cars/' . $car->image);
                                                }
                                                // Check img/
                                                elseif (file_exists(public_path('img/' . $car->image))) {
                                                    $url = asset('img/' . $car->image);
                                                }
                                            }
                                        @endphp
                                        <img src="{{ $url }}" 
                                             alt="{{ $car->name }}" 
                                             class="resource-img"
                                             onerror="this.onerror=null;this.src='{{ asset('img/ford.jpg') }}';">
                                    </div>
                                    <div class="resource-body">
                                        <h5 class="resource-name">{{ $car->name }}</h5>
                                        <div class="plate-number">{{ $car->plate_number }}</div>
                                        
                                        <div class="specs">
                                            <span class="spec-item"><i class="zmdi zmdi-accounts"></i> {{ $car->capacity ?? 4 }} {{ __('message.seats') }}</span>
                                            <span class="spec-item"><i class="zmdi zmdi-gas-station"></i> {{ $car->fuel_type ?? 'Petrol' }}</span>
                                        </div>

                                        <div class="status-indicator available">
                                            <span class="dot"></span> {{ __('message.available') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12">
                                <div class="empty-state">
                                    <div class="icon-box"><i class="zmdi zmdi-car-wash"></i></div>
                                    <h4>{{ __('message.no_cars_available') }}</h4>
                                    <p class="text-muted">{{ __('message.try_adjusting_filters') ?? 'Try adjusting your filters or check back later.' }}</p>
                                </div>
                            </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        <div class="row mt-4">
                            <div class="col-12 d-flex justify-content-center">
                                {{ $cars->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

<style>

    
    .premium-search-box {
        position: relative;
        width: 250px;
    }
    .premium-search-box input {
        width: 100%;
        border-radius: 30px;
        border: 1px solid #e2e8f0;
        padding: 8px 15px 8px 40px;
        background: #fff;
        height: 40px;
        font-size: 13px;
        transition: all 0.3s;
    }
    .premium-search-box input:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.05);
    }
    .premium-search-box .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    /* Page Animation */
    .container-fluid {
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Section Titles */
    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #333;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
        padding-left: 15px;
    }
    
    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 4px;
        bottom: 4px;
        width: 4px;
        background: #facc15;
        border-radius: 4px;
    }

    /* Card Header Styling */
    .card .header {
        background: linear-gradient(135deg, #0f172a, #334155) !important;
        padding: 20px !important;
        border-radius: 12px 12px 0 0 !important;
        margin-bottom: 0 !important;
        border-bottom: 2px solid #facc15 !important;
    }

    /* Filter Bar Minimal (Copied from requests page) */
    .filter-bar-minimal {
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        border: 1px solid #f1f5f9;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
        align-items: flex-end;
    }

    .filter-group label {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 8px;
        display: block;
        letter-spacing: 0.5px;
    }

    .filter-input {
        width: 100%;
        padding: 10px 15px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        font-size: 14px;
        transition: all 0.2s;
        height: 42px;
    }

    .filter-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }

    @media (max-width: 1200px) {
        .filter-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 768px) {
        .filter-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 480px) {
        .filter-grid { grid-template-columns: 1fr; }
    }

    
    .card .header h2 strong, .card .header h2 {
        color: #fff !important;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 16px;
        margin: 0;
    }
    
    .card .body {
        padding: 25px;
    }

    /* Resource Card */
    .resource-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); /* Softer shadow */
        transition: all 0.3s;
        border: 1px solid #f1f5f9;
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
        padding: 12px; /* Inner padding for the 'floating' look */
    }

    .resource-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        border-color: transparent;
    }

    /* Card Header & Image */
    .resource-header {
        height: 180px;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 15px; /* Round the container */
        overflow: hidden; /* Clip image corners */
        margin-bottom: 10px;
        position: relative;
    }

    .resource-img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Fill the area nicely */
        transition: transform 0.5s ease;
        border-radius: 15px;
    }
    
    .resource-card:hover .resource-img {
        transform: scale(1.05);
    }
    
    .resource-number {
        position: absolute;
        top: 20px;
        left: 20px;
        background: #facc15;
        color: #000;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 12px;
        z-index: 10;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    /* Card Body */
    .resource-body {
        padding: 10px 5px; /* Less padding in body since card has padding */
        text-align: center;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .resource-name {
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 8px;
        font-size: 16px;
    }

    .plate-number {
        background: #000;
        color: #facc15;
        padding: 6px 20px; /* Pill shape */
        border-radius: 30px;
        font-size: 12px;
        display: inline-block;
        margin-bottom: 20px;
        font-weight: 700;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        border: none;
        font-family: inherit;
    }
    
    .specs {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin-bottom: 20px;
    }

    .spec-item {
        font-size: 11px;
        color: #64748b;
        background: #f8fafc;
        padding: 6px 12px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
    }
    
    .spec-item i {
        color: #64748b; /* Use grey for icon in this design */
        font-size: 14px;
    }

    /* Status Indicator */
    .status-indicator {
        font-size: 13px;
        font-weight: 700;
        color: #10b981;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: auto;
    }

    .dot {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        animation: none;
        box-shadow: none;
        display: block;
    }

    @keyframes pulse {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        }
        70% {
            transform: scale(1);
            box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
        }
        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .empty-state .icon-box {
        width: 80px;
        height: 80px;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    
    .empty-state .icon-box i {
        font-size: 40px;
        color: #94a3b8;
    }
    
    .empty-state h4 {
        color: #334155;
        margin-bottom: 10px;
    }
    
</style>
@endsection

@section('javascript')
<script>
$(document).ready(function() {
    let searchTimer;
    const $form = $('.filter-form');
    const $searchInput = $('input[name="search"]');
    const $typeSelect = $('select[name="type"]');

    // Auto-submit on search input (with debounce)
    $searchInput.on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            $form.submit();
        }, 500); // 500ms delay for typing
    });

    // Auto-submit on car type change
    $typeSelect.on('change', function() {
        $form.submit();
    });

});
</script>
@endsection
