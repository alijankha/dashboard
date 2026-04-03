@extends('layouts.app')

@section('title', 'Posts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📌 Posts</h3>
    <a href="{{ route('posts.create') }}" class="btn btn-create">+ Add Post</a>
</div>

<div class="row">
    @forelse($posts as $post)
        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm">
                <h5>{{ $post->title }}</h5>
                <p class="text-muted">{{ Str::limit($post->content, 100) }}</p>
                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">No posts found.</div>
        </div>
    @endforelse
</div>
@endsection