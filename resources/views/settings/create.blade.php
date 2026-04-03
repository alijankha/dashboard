@extends('layouts.app')

@section('title', 'Add Setting')

@section('content')
<div class="mb-3">
    <h3>➕ Add New Setting</h3>
    <a href="{{ route('settings.index') }}" class="btn btn-secondary">Back</a>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('settings.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="key" class="form-label">Key</label>
        <input type="text" name="key" id="key" class="form-control" value="{{ old('key') }}" required>
    </div>
    <div class="mb-3">
        <label for="value" class="form-label">Value</label>
        <input type="text" name="value" id="value" class="form-control" value="{{ old('value') }}" required>
    </div>
    <button class="btn btn-primary">Save</button>
</form>
@endsection