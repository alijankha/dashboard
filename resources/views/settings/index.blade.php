@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>⚙️ Settings</h3>
    <a href="{{ route('settings.create') }}" class="btn btn-primary">+ Add Setting</a>
</div>

<!-- Flash message -->
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Key</th>
        <th>Value</th>
        <th>Action</th>
    </tr>

    @forelse($data as $row)
    <tr>
        <td>{{ $row->id }}</td>
        <td>{{ $row->key }}</td>
        <td>{{ $row->value }}</td>
        <td>
            <a href="{{ route('settings.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('settings.destroy', $row->id) }}" method="POST" style="display:inline;">
                @csrf 
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="4">No settings found</td></tr>
    @endforelse
</table>

<!-- Pagination -->
<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection