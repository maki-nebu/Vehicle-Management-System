@extends('layouts.admin')
@section('title','Update Event')

@section('css')
<link href="/Smart/Admin/assets/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />
<style>
    .pre_serve {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* This maintains aspect ratio and covers the container */
    }
</style>
@stop
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Update Event</h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <button class="btn btn-primary btn-icon float-right right_icon_toggle_btn" type="button">
                        <i class="zmdi zmdi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="body">
                            @include('layouts.msg')
                            <form action="{{ route('admin.updateEvent', $event->id) }}" id="eventForm" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Title</label>
                                            <input type="text" class="form-control" placeholder="Title" value="{{ $event->title}}" name="title" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Photos</label>
                                            <input type="file" class="form-control" placeholder="Event Images" name="event_images[]" accept="image/jpeg, image/jpg, image/bmp, image/png, image/svg+xml, image/webp" multiple>
                                        </div>
                                        
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Organized (Hosted) by</label>
                                            <input type="text" class="form-control" placeholder="Organizer Name" value="{{ $event->organiser_name }}" name="organiser_name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Venue Location</label>
                                            <input type="text" class="form-control" id="location" value="{{ $event->venue_location }}" placeholder="Venue Location" name="venue_location">
                                        </div>
                                    </div>
                                </div>
                                <div class="row clearfix">
                                    <div class="col-sm-6">
                                        <label>Category</label>
                                        <select name="event_category_id" class="form-control" required>
                                            @foreach($eventcategories as $category)
                                            <option {{ $event->event_category_id == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Start Date</label>
                                            <input type="datetime-local" name="start_date" class="form-control" value="{{Carbon\Carbon::parse($event->start_date)->toDatetimelocalString() }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>End Date</label>
                                            <input type="datetime-local" name="end_date" class="form-control" value="{{Carbon\Carbon::parse($event->end_date)->toDatetimelocalString() }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <label class="clearfix">Description</label>
                                    <textarea class="form-control ckeditor" placeholder="Description" name="description">value="{{ $event->description }}"</textarea>
                                </div>
                                <button class="btn btn-raised btn-primary waves-effect" onclick="this.form.submit()" type="submit">SUBMIT</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
@section('javascript')
<!-- Jquery Core Js -->
<script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
<!-- <script src="/Smart/Admin/assets/bundles/jvectormap.bundle.js"></script> -->
<script src="/Smart/Admin/assets/bundles/sparkline.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/c3.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>
<script src="/Smart/Admin/assets/js/pages/index.js"></script>

<script src="/Smart/Admin/assets/js/pages/forms/basic-form-elements.js"></script>
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.ckeditor').ckeditor();
    });
</script>
<script>
        $(document).ready(function() {
            var today = new Date().toISOString().split('T')[0];
            $('#start_date').attr('min', today);
            $('#end_date').attr('min', today);
        });

        $('#eventForm').submit(function(event) {
            var location = $('#location').val();
            var startDate = $('#start_date').val();
            var endDate = $('#end_date').val();
            var errors = false;

            if (location.trim() === '') {
                $('#locationError').text('Location is required.');
                errors = true;
            } else {
                $('#locationError').text('');
            }

            var today = new Date().toISOString().split('T')[0];
            if (startDate < today) {
                $('#startDateError').text('Start date must be today or later.');
                errors = true;
            } else {
                $('#startDateError').text('');
            }

            if (endDate <= startDate) {
                $('#endDateError').text('End date must be after start date.');
                errors = true;
            } else {
                $('#endDateError').text('');
            }

            if (errors) {
                event.preventDefault();
            }
        });
    </script>
@stop