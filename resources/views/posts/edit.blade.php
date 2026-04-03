<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
        }

        .card {
            border-radius: 15px;
        }

        .btn {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h3 class="mb-4 text-center">✏️ Edit Post</h3>

                    <form action="{{ route('posts.update', $post->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input 
                                type="text" 
                                name="title" 
                                value="{{ $post->title }}" 
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea 
                                name="content" 
                                class="form-control" 
                                rows="5"
                                required
                            >{{ $post->content }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('posts.index') }}" class="btn btn-secondary">⬅ Back</a>
                            <button type="submit" class="btn btn-success">Update Post</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>