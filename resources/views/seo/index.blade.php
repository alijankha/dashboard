@extends('layouts.app')

@section('title', 'SEO')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>🌐 SEO</h3>
    <a href="{{ route('seo.create') }}" class="btn btn-primary">+ Add SEO</a>
</div>

<!-- Success Message -->
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Meta Description</th>
        <th>Action</th>
    </tr>

    @forelse($data as $item)
    <tr>
        <td>{{ $item->id }}</td> <!-- ID column added -->
        <td>{{ $item->title }}</td>
        <td>{{ $item->meta_description }}</td>
        <td>
            <a href="{{ route('seo.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('seo.destroy', $item->id) }}" method="POST" style="display:inline;">
                @csrf 
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="4">No SEO records found</td>
    </tr>
    @endforelse
</table>

<!-- Pagination -->
<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection