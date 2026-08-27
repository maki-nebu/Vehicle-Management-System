@extends('layouts.vehicle_manager')

@section('title', __('message.available') ?? 'Available Resources')

@section('content')
    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #ffffff !important; font-size: 24px;">{{ __('message.available') ?? 'Available Resources' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}" style="color: #ffffff !important; font-weight: 500;"><i class="zmdi zmdi-home" style="color: #ffffff !important;"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active" style="color: #ffffff !important; font-weight: 600;">{{ __('message.available') ?? 'Available' }}</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('vehicle_manager.available.export', ['type' => 'pdf']) }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="{{ route('vehicle_manager.available.export', ['type' => 'excel']) }}" class="btn btn-success btn-sm" style="margin-left: 5px;">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">

        <!-- Filters -->
        <div class="row clearfix mb-4">
            <div class="col-lg-12">
                <div class="filter-card-premium">
                    <form action="{{ route('vehicle_manager.available.index') }}" method="GET" class="filter-form">
                        <div class="row align-items-end">
                            <!-- Search -->
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label class="filter-label">{{ __('message.search_cars') ?? 'SEARCH CARS' }}</label>
                                <div class="input-with-icon">
                                    <i class="zmdi zmdi-search"></i>
                                    <input type="text" name="search" class="filter-input" placeholder="Name, Plate, Code..." value="{{ request('search') }}">
                                </div>
                            </div>

                            <!-- Type -->
                            <div class="col-md-3 mb-2 mb-md-0">
                                <label class="filter-label">{{ __('message.car_type') ?? 'CAR TYPE' }}</label>
                                <select name="type" class="filter-input">
                                    <option value="">{{ __('message.all_types') ?? 'All Types' }}</option>
                                    <option value="Sedan" {{ request('type') == 'Sedan' ? 'selected' : '' }}>Sedan</option>
                                    <option value="SUV" {{ request('type') == 'SUV' ? 'selected' : '' }}>SUV</option>
                                    <option value="Truck" {{ request('type') == 'Truck' ? 'selected' : '' }}>Truck</option>
                                    <option value="Van" {{ request('type') == 'Van' ? 'selected' : '' }}>Van</option>
                                    <option value="Bus" {{ request('type') == 'Bus' ? 'selected' : '' }}>Bus</option>
                                </select>
                            </div>

                             <!-- Driver Search -->
                             <div class="col-md-3 mb-2 mb-md-0">
                                <label class="filter-label mb-2">{{ __('message.search_drivers') ?? 'SEARCH DRIVERS' }}</label>
                                <div class="input-with-icon">
                                    <i class="zmdi zmdi-account"></i>
                                    <input type="text" name="driver_search" class="filter-input" placeholder="Driver Name..." value="{{ request('driver_search') }}">
                                </div>
                             </div>

                            <!-- Actions -->
                            <div class="col-md-2 d-flex" style="gap: 10px;">
                                <button type="submit" class="btn btn-dark" style="height: 48px; border-radius: 12px; flex: 1; font-weight: 700; background: #0f172a; border: none;">
                                    <i class="zmdi zmdi-filter-list"></i>
                                </button>
                                <a href="{{ route('vehicle_manager.available.index') }}" class="btn btn-light d-flex align-items-center justify-content-center" style="height: 48px; width: 48px; border-radius: 10px; border: 1px solid #e2e8f0;" title="Reset">
                                    <i class="zmdi zmdi-refresh"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Cars Section -->
        <div class="row clearfix mb-4">
            <div class="col-lg-12">
                <div class="card resource-main-card">
                    <div class="header">
                        <h2><strong>{{ __('message.available_cars') }}</strong></h2>
                    </div>
                    <div class="body">
                        <div id="cars-grid" class="row clearfix">
                            @forelse($availableCars as $car)
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                <div class="resource-card">
                                    <div class="resource-number">#{{ $loop->iteration }}</div>
                                    <div class="resource-header gradient-car">
                                        @if($car->image)
                                            @php
                                                $imagePath = null;
                                                $imageFile = $car->image;
                                                
                                                if (str_starts_with($imageFile, 'img/')) {
                                                    $imagePath = asset($imageFile);
                                                } elseif (str_contains($imageFile, 'cars/')) {
                                                    $imagePath = asset('storage/' . $imageFile);
                                                } else {
                                                    if (preg_match('/^\d+_(.+)$/', $imageFile, $matches)) {
                                                        $imageFile = $matches[1];
                                                    }
                                                    
                                                    $storagePath = 'storage/cars/' . $imageFile;
                                                    $imgPath = 'img/' . $imageFile;
                                                    
                                                    if (file_exists(public_path($storagePath))) {
                                                        $imagePath = asset($storagePath);
                                                    } elseif (file_exists(public_path($imgPath))) {
                                                        $imagePath = asset($imgPath);
                                                    } else {
                                                        $imagePath = asset('storage/cars/' . $car->image);
                                                    }
                                                }
                                            @endphp
                                            
                                            <img src="{{ $imagePath }}" 
                                                 alt="{{ $car->name }}" 
                                                 class="resource-img"
                                                 onerror="this.onerror=null;this.src='{{ asset('img/ford.jpg') }}';">
                                        @else
                                            <img src="{{ asset('img/ford.jpg') }}" 
                                                 alt="{{ $car->name }}" 
                                                 class="resource-img">
                                        @endif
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
                                    <p class="text-muted">{{ __('message.all_cars_in_use') ?? 'All cars are currently in use.' }}</p>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Drivers Section -->
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card resource-main-card">
                    <div class="header">
                        <h2><strong>{{ __('message.available_drivers') }}</strong></h2>
                    </div>
                    <div class="body">
                        <div class="row clearfix">
                            @forelse($availableDrivers as $driver)
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                <div class="resource-card">
                                    <div class="resource-number">#{{ $loop->iteration }}</div>
                                    <div class="resource-header white-bg-driver">
                                        @if($driver->profile_photo)
                                            @php
                                                $driverImage = $driver->profile_photo;
                                                $driverImageUrl = null;
                                                
                                                if (strlen($driverImage) > 500) {
                                                    $driverImageUrl = 'data:image/jpeg;base64,' . base64_encode($driverImage);
                                                } else {
                                                    if (str_starts_with($driverImage, 'http://') || str_starts_with($driverImage, 'https://')) {
                                                        $driverImageUrl = $driverImage;
                                                    } elseif (str_starts_with($driverImage, 'img/') || str_starts_with($driverImage, 'assets/') || str_starts_with($driverImage, 'uploads/') || str_starts_with($driverImage, 'storage/')) {
                                                        $driverImageUrl = asset($driverImage);
                                                    } else {
                                                        $driverImageUrl = asset('storage/' . $driverImage);
                                                    }
                                                }
                                            @endphp
                                            <img src="{{ $driverImageUrl }}" 
                                                 alt="{{ $driver->name }}" 
                                                 class="resource-img driver-img"
                                                 onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'driver-placeholder\'>{{ strtoupper(substr($driver->name, 0, 1)) }}</div>';">
                                        @else
                                            <div class="driver-placeholder">{{ strtoupper(substr($driver->name, 0, 1)) }}</div>
                                        @endif
                                    </div>
                                    <div class="resource-body">
                                        <h5 class="resource-name">{{ $driver->name }}</h5>
                                        <p class="driver-phone"><i class="zmdi zmdi-phone"></i> {{ $driver->phone_number }}</p>
                                        
                                        <div class="status-indicator available">
                                            <span class="dot"></span> {{ __('message.available') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12">
                                <div class="empty-state">
                                    <div class="icon-box"><i class="zmdi zmdi-account"></i></div>
                                    <h4>{{ __('message.no_drivers_available') }}</h4>
                                    <p class="text-muted">{{ __('message.all_drivers_assigned') ?? 'All drivers are currently assigned.' }}</p>
                                </div>
                            </div>
                            @endforelse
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

    /* Filter Card */
    .filter-card-premium {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
        margin-bottom: 20px;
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
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        border: 1px solid #f1f5f9;
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .resource-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .resource-number {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #facc15;
        color: #000;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 11px;
        z-index: 10;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .resource-header {
        height: 160px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .gradient-car {
         background: #f8fafc;
    }

    .white-bg-driver {
        background: #ffffff !important; /* Force white background for driver */
    }

    .resource-img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .driver-img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #f1f5f9; /* Changed border to light grey for contrast against white */
    }

    .driver-placeholder {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #3498db;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
        border: 4px solid #f1f5f9;
    }

    .resource-body {
        padding: 20px;
        text-align: center;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .resource-name {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .plate-number {
        font-family: 'Monaco', 'Consolas', monospace;
        background: #000;
        color: #facc15;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 13px;
        display: inline-block;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .driver-phone {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .specs {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-bottom: 15px;
    }

    .spec-item {
        font-size: 12px;
        color: #64748b;
        background: #f1f5f9;
        padding: 5px 10px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .spec-item i {
        color: #facc15;
    }

    .status-indicator {
        font-size: 12px;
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
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); }
        50% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0.2); }
    }

    /* Empty State */
    .empty-state {
        padding: 60px;
        text-align: center;
    }

    .empty-state .icon-box {
        margin-bottom: 20px;
    }

    .empty-state i {
        font-size: 60px;
        color: #e2e8f0;
    }

    .empty-state h4 {
        color: #64748b;
        margin-bottom: 10px;
    }
</style>
<script>
    // Simple auto-submit for filters if needed, or keep manual
</script>
@endsection
