<form action="{{ request()->url() }}#premium-fleet" method="GET">
    <div class="search-form-row">
        <div class="search-input-group">
            <input type="text" name="search_brand" value="{{ request('search_brand') }}" placeholder="Vehicle Name / Brand">
        </div>
        <div class="search-input-group">
            <select name="search_type">
                <option value="">All Types</option>
                @php
                    $companyContext = $company_name ?? request()->company_name;
                    $carTypes = \App\Models\Car::where('company_name', $companyContext)
                        ->distinct()
                        ->pluck('type')
                        ->filter()
                        ->unique();
                @endphp
                @foreach($carTypes as $type)
                    <option value="{{ $type }}" {{ request('search_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div class="search-input-group">
            <select name="search_availability">
                <option value="">All Statuses</option>
                <option value="available" {{ request('search_availability') == 'available' ? 'selected' : '' }}>Available</option>
                <option value="busy" {{ request('search_availability') == 'busy' ? 'selected' : '' }}>Busy</option>
            </select>
        </div>
        <div class="search-btn-group">
            <button type="submit" class="btn-search-fleet">
                <i class="fas fa-search"></i>
                <span>SEARCH</span>
            </button>
        </div>
    </div>
</form>
