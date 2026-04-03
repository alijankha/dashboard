@extends('layouts.app')

@section('content')
<h3>Add City</h3>

<form action="{{ route('cities.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>City Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter city name">
    </div>

    <button class="btn btn-success">Save</button>
</form>
@endsection