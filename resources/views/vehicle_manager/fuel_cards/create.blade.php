@extends('layouts.vehicle_manager')

@section('title', __('message.create_fuel_card_request'))

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Fuel Card Pickup by card</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.fuel_cards.index') }}">{{ __('message.fuel_card_requests') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.create') }}</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('vehicle_manager.fuel_cards.index') }}" class="btn btn-secondary btn-round">
                    <i class="zmdi zmdi-arrow-left"></i> {{ __('message.back') }}
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-card-add"></i></div>
                            <div>
                                <strong>Fuel Card</strong> Pickup by card
                                <small>Initiate a new fuel card collection request</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('vehicle_manager.fuel_cards.store') }}" method="POST">
                            @csrf

                             <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="director_id">{{ __('message.assign_to_director') }} <span class="text-danger">*</span></label>
                                        <select name="director_id" id="director_id" class="form-control show-tick" required>
                                            <option value="">{{ __('message.select_director') }}</option>
                                            @foreach($directors as $director)
                                                <option value="{{ $director->id }}" {{ old('director_id') == $director->id ? 'selected' : '' }}>
                                                    {{ $director->director_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="code">Request Code / Car Code <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" name="code" id="code" class="form-control" 
                                                   value="{{ old('code') }}" required placeholder="e.g. FC-12345">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-outline-secondary" id="regenerateCode" title="Regenerate Code">
                                                    <i class="zmdi zmdi-refresh"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <small class="text-muted">Must be unique for every request.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="company_name">Bureau Name (Bureau)</label>
                                        <input type="text" id="company_name" name="company_name" class="form-control" 
                                               value="{{ Auth::user()->company_name ?? 'N/A' }}" readonly style="background-color: #f5f5f5;">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="card_amount">Card Full Amount <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number" name="card_amount" id="card_amount" class="form-control" 
                                                   value="{{ old('card_amount') }}" step="0.01" min="0" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text">{{ __('message.birr') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                         


                            <div class="form-group mt-4 text-right">
                                <button type="submit" class="btn btn-primary btn-round">{{ __('message.send_to_director') ?? 'SEND TO DIRECTOR' }}</button>
                                <a href="{{ route('vehicle_manager.fuel_cards.index') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@section('javascript')
<script>
    $(document).ready(function() {
        function generateUniqueCode() {
            // Use high-resolution timestamp (milliseconds) and more random digits to prevent collision
            var now = new Date();
            var timestamp = now.getTime().toString().substr(-7); 
            var random = Math.floor(Math.random() * 9000) + 1000; // 4 random digits
            return 'FC-' + timestamp + random;
        }

        $('#director_id').on('change', function() {
            if ($(this).val()) {
                var currentCode = $('#code').val();
                // Only auto-fill if empty or if it was previously auto-generated (starts with FC-)
                if (currentCode === '' || currentCode.startsWith('FC-')) {
                    $('#code').val(generateUniqueCode());
                }
            }
        });

        $('#regenerateCode').on('click', function() {
            $('#code').val(generateUniqueCode());
        });
    });
</script>
@endsection
@endsection

