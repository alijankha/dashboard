@extends('layouts.app')

@section('title', 'Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📌 Services</h3>
    <a href="{{ route('services.create') }}" class="btn btn-create"><i class="fas fa-plus"></i> Add Service</a>
</div>

<div class="row">
    @forelse($services as $service)
        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm">
                <h5>{{ $service->name }}</h5>
                <p class="text-muted">{{ Str::limit($service->description, 100) }}</p>
                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('services.edit', $service->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                    <form action="{{ route('services.destroy', $service->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">No services found.</div>
        </div>
    @endforelse
</div>
@endsection