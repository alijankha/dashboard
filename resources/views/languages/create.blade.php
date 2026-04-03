@extends('layouts.app')

@section('content')
<h3>Add Language</h3>

<form action="{{ route('languages.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name" class="form-control mb-2">
    <input type="text" name="code" placeholder="Code" class="form-control mb-2">
    <button class="btn btn-success">Save</button>
</form>
@endsection