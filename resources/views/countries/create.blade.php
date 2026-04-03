@extends('layouts.app')

@section('content')
<h3>Add Country</h3>

<form action="{{ route('countries.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Country Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter country name">
    </div>

    <button class="btn btn-success">Save</button>
</form>
@endsection