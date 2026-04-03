@extends('layouts.app')

@section('content')
<h3>🌍 Languages</h3>

<a href="{{ route('languages.create') }}" class="btn btn-primary mb-3">+ Add</a>

@foreach($data as $row)
<div class="card p-2 mb-2">
    {{ $row->name }} ({{ $row->code }})
    <div class="float-end">
        <a href="{{ route('languages.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
    </div>
</div>
@endforeach
@endsection