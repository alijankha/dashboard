@extends('layouts.app')

@section('title', 'Countries')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>🌍 Countries</h3>
    <a href="{{ route('countries.create') }}" class="btn btn-primary">+ Add Country</a>
</div>

<!-- Flash success message -->
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Action</th>
    </tr>

    @forelse($countries as $country)
    <tr>
        <td>{{ $country->id }}</td>
        <td>{{ $country->country_name }}</td> <!-- Correct column -->
        <td>
            <a href="{{ route('countries.edit', $country->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('countries.destroy', $country->id) }}" method="POST" style="display:inline;">
                @csrf 
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="3">No countries found</td></tr>
    @endforelse
</table>

<!-- Pagination -->
<div class="mt-3">
    {{ $countries->links() }}
</div>
@endsection