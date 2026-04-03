@extends('layouts.app')

@section('content')
<h3>Edit Language</h3>

<form action="{{ route('languages.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $item->name }}" class="form-control mb-2">
    <input type="text" name="code" value="{{ $item->code }}" class="form-control mb-2">

    <button class="btn btn-primary">Update</button>
</form>
@endsection