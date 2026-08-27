@extends('layouts.department_head')

@section('title', __('message.available_vehicle') ?? 'Available Vehicle')

@section('content')
    <div class="block-header" style="background: transparent; box-shadow: none; border: none; padding: 0; margin-bottom: 20px;">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #ffffff !important; font-size: 24px;">{{ __('message.available_vehicle') ?? 'Available Vehicle' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}" style="color: #ffffff !important; font-weight: 500;"><i class="zmdi zmdi-home" style="color: #ffffff !important;"></i> {{ __('message.home') }}</a></li>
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
                <div class="filter-card-premium" style="background: #fff; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                    <form action="{{ route('department.available_cars') }}" method="GET" class="filter-form">
                        <div class="row align-items-end">
                            <!-- Search -->
                            <div class="col-md-6 mb-2 mb-md-0">
                                <label class="filter-label" style="font-weight: 800; font-size: 11px; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;">{{ __('message.search') ?? 'SEARCH' }}</label>
                                <div class="input-with-icon" style="position: relative;">
                                    <i class="zmdi zmdi-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                                    <input type="text" name="search" class="form-control" style="padding-left: 45px; height: 48px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc !important;" placeholder="{{ __('message.search_placeholder') ?? 'Search cars...' }}" value="{{ request('search') }}">
                                </div>
                            </div>

                            <!-- Type -->
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label class="filter-label" style="font-weight: 800; font-size: 11px; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;">{{ __('message.car_type') ?? 'CAR TYPE' }}</label>
                                <select name="type" class="form-control selectpicker" style="height: 48px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc !important;">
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
                                <a href="{{ route('department.available_cars') }}" class="btn btn-light d-flex align-items-center justify-content-center" style="height: 48px; width: 48px; border-radius: 10px; border: 1px solid #e2e8f0;" title="Reset">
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
                                            $imagePath = asset('img/ford.jpg'); // Fallback
                                            if ($car->image) {
                                                if (file_exists(public_path('uploads/Car/' . $car->image))) {
                                                    $imagePath = asset('uploads/Car/' . $car->image);
                                                } elseif (file_exists(public_path('storage/cars/' . $car->image))) {
                                                    $imagePath = asset('storage/cars/' . $car->image);
                                                } elseif (file_exists(public_path('img/' . $car->image))) {
                                                    $imagePath = asset('img/' . $car->image);
                                                }
                                            }
                                        @endphp
                                        <img src="{{ $imagePath }}" 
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
    .block-header {
        padding: 0 !important;
        margin-bottom: 20px !important;
    }
    .container-fluid {
        animation: fadeIn 0.6s ease-out;
        padding-top: 0 !important;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Premium Filter Card */
    .filter-card-premium {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
        margin-bottom: 20px;
    }

    .filter-row {
        display: flex;
        gap: 20px;
        align-items: flex-end;
        flex-wrap: wrap;
    }

    .filter-col {
        flex: 1;
        min-width: 150px;
    }

    .filter-col.main-search {
        flex: 2;
        min-width: 250px;
    }

    .filter-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-bottom: 8px;
        display: block;
    }

    .filter-input {
        width: 100%;
        height: 48px;
        border: 2px solid #f1f5f9;
        border-radius: 12px;
        padding: 0 15px;
        font-size: 14px;
        color: #1e293b;
        transition: all 0.3s;
        background: #f8fafc;
    }

    .filter-input:focus {
        border-color: #facc15;
        background: #fff;
        outline: none;
        box-shadow: 0 0 0 4px rgba(250, 204, 21, 0.1);
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 18px;
    }

    .input-with-icon .filter-input {
        padding-left: 45px;
    }

    .filter-actions {
        display: flex;
        gap: 10px;
        min-width: unset;
        flex: none;
    }

    .btn-premium-apply {
        height: 48px;
        padding: 0 25px;
        background: #000;
        color: #facc15;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
    }

    .btn-premium-apply:hover {
        background: #facc15;
        color: #000;
        transform: translateY(-2px);
    }

    .btn-premium-reset {
        height: 48px;
        width: 48px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: all 0.3s;
        text-decoration: none !important;
    }

    .btn-premium-reset:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    /* Card Styling */
    .resource-main-card {
        border-radius: 20px;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .card .header {
        background: #000 !important;
        padding: 25px 30px !important;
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
    }

    /* Empty State */
    .empty-state {
        padding: 60px;
        text-align: center;
    }

    .empty-state i {
        font-size: 60px;
        color: #e2e8f0;
        margin-bottom: 20px;
        display: block;
    }

    /* Pagination Styling */
    .pagination {
        gap: 5px;
    }

    .page-item .page-link {
        border-radius: 8px !important;
        border: none;
        color: #475569;
        font-weight: 600;
        padding: 10px 16px;
    }

    .page-item.active .page-link {
        background: #facc15;
        color: #000;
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
        }, 500); // 500ms delay
    });

    // Auto-submit on car type change
    $typeSelect.on('change', function() {
        $form.submit();
    });

});
</script>
@endsection
