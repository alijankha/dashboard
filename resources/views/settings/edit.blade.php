@extends('layouts.app')

@section('title', 'Edit Setting')

@section('content')
<div class="mb-3">
    <h3>✏️ Edit Setting</h3>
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

<form action="{{ route('settings.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="key" class="form-label">Key</label>
        <input type="text" name="key" id="key" class="form-control" value="{{ old('key', $item->key) }}" required>
    </div>
    <div class="mb-3">
        <label for="value" class="form-label">Value</label>
        <input type="text" name="value" id="value" class="form-control" value="{{ old('value', $item->value) }}" required>
    </div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection