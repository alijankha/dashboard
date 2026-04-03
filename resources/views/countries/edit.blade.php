@extends('layouts.app')

@section('content')
<h3>Edit Country</h3>

<form action="{{ route('countries.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Country Name</label>
        <input type="text" name="name" value="{{ $item->name }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection