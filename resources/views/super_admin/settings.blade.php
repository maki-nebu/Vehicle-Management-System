@extends('layouts.super')

@section('title', __('message.my_profile'))

@section('content')

        <div class="block-header">
            <h2>{{ __('message.my_profile') }}</h2>
            <small class="text-muted">{{ __('message.manage_profile_info') }}</small>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <!-- Profile Image -->
            <div class="col-lg-4 col-md-12">
                <div class="card">
                    <div class="body text-center">
                        <label for="profile_photo_input" style="cursor: pointer;">
                            <img src="{{ $admin->profile_photo ? asset('storage/' . $admin->profile_photo) . '?t=' . time() : 'https://ui-avatars.com/api/?name='.urlencode($admin->name).'&background=000&color=fff' }}" 
                                 alt="Profile" 
                                 id="profile_preview"
                                 class="rounded-circle" 
                                 style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #000000; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
                        </label>
                        <h4 class="mt-3 mb-1">{{ $admin->name }}</h4>
                        <p class="text-muted">{{ $admin->email }}</p>
                        <span class="badge badge-danger">{{ __('Super Admin') }}</span>

                        <div class="mt-3">
                            <label for="profile_photo_input" class="btn btn-sm text-white" style="background-color: #000000; cursor: pointer;">
                                <i class="fas fa-camera"></i> {{ __('message.change_photo') }}
                            </label>
                            @error('profile_photo')<p class="text-danger small">{{ $message }}</p>@enderror
                            <p class="small text-muted">{{ __('Click image or button to change') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Profile & Password -->
            <div class="col-lg-8 col-md-12">
                <!-- Edit Profile Form -->
                <div class="card">
                    <div class="header"><h2>{{ __('message.edit_profile_info') }}</h2></div>
                    <div class="body">
                        <form method="POST" action="{{ route('super_admin.settings.profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            
                            {{-- Integrated Hidden File Input --}}
                            <input type="file" name="profile_photo" id="profile_photo_input" accept="image/*" style="display: none;" onchange="previewImage(this)">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.full_name') }}</label>
                                        <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
                                        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.email_address') }}</label>
                                        <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
                                        @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn text-white" style="background-color: #000000; position: relative; z-index: 999; cursor: pointer;">
                                <i class="fas fa-save"></i> {{ __('message.update_profile') }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Change Password Form -->
                <div class="card mt-4">
                    <div class="header"><h2>{{ __('message.change_password') }}</h2></div>
                    <div class="body">
                        <form method="POST" action="{{ route('super_admin.settings.password.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.current_password') }}</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                        @error('current_password')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.new_password') }}</label>
                                        <input type="password" name="password" class="form-control" required>
                                        @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.confirm_new_password') }}</label>
                                        <input type="password" name="password_confirmation" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn text-white" style="background-color: #000000; position: relative; z-index: 999; cursor: pointer;">
                                <i class="fas fa-key"></i> {{ __('message.change_password') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        console.log('File selected:', file.name, file.size, file.type);
        
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile_preview').src = e.target.result;
            console.log('Preview updated');
            
            // Auto-submit the form
            setTimeout(function() {
                console.log('Auto-submitting form...');
                input.closest('form').submit();
            }, 500);
        }
        reader.readAsDataURL(file);
    }
}
</script>

<style>
.overlay { display: none !important; }
</style>
@endsection
