@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2>📊 Dashboard</h2>
<p>Welcome to your admin panel!</p>

<!-- Example cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card p-3">
            <h5>Posts</h5>
            <p>{{ \App\Models\Post::count() }}</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <h5>Services</h5>
            <p>{{ \App\Models\Service::count() }}</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <h5>Cities</h5>
            <p>{{ \App\Models\City::count() }}</p>
        </div>
    </div>
</div>
@endsection