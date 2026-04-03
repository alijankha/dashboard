@extends('layouts.app')

@section('content')
<h3>Add SEO</h3>

<form action="{{ route('seo.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Meta Description</label>
        <textarea name="meta_description" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Save</button>
</form>
@endsection