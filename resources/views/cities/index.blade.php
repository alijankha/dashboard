@extends('layouts.app')

@section('title', 'Cities')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>🏙 Cities</h3>
    <a href="{{ route('cities.create') }}" class="btn btn-primary">+ Add City</a>
</div>

<!-- Flash message -->
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Action</th>
    </tr>

    @forelse($cities as $city)
    <tr>
        <td>{{ $city->id }}</td>
        <td>{{ $city->city_name }}</td> <!-- ✅ Correct column -->
        <td>
            <a href="{{ route('cities.edit', $city->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('cities.destroy', $city->id) }}" method="POST" style="display:inline;">
                @csrf 
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="3">No cities found</td></tr>
    @endforelse
</table>

<!-- Pagination -->
<div class="mt-3">
    {{ $cities->links() }}
</div>
@endsection