<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>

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

                    <h3 class="mb-4 text-center">➕ Create Post</h3>

                    <form action="{{ route('posts.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input 
                                type="text" 
                                name="title" 
                                class="form-control" 
                                placeholder="Enter title"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea 
                                name="content" 
                                class="form-control" 
                                rows="5"
                                placeholder="Enter content"
                                required
                            ></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('posts.index') }}" class="btn btn-secondary">⬅ Back</a>
                            <button type="submit" class="btn btn-primary">Save Post</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>