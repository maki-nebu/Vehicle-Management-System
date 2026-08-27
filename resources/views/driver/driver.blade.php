@extends('layouts.app')

@section('content')
<h1>Driver Dashboard</h1>

<ul>
    <li><a href="{{ route('driver.assigned_work') }}">Assigned Work</a></li>
    <!-- Add other routes when they are defined -->
    <li><a href="#">Request Repair</a></li>
    <li><a href="#">Request Fuel</a></li>
</ul>
@endsection
