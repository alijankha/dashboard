<!DOCTYPE html>
<html>
<head>
    <title>Edit Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { margin:0; background:#f4f6f9; font-family:'Segoe UI',sans-serif; }
        .sidebar { width:250px; height:100vh; position:fixed; background:#1e293b; color:#fff; padding-top:20px; }
        .sidebar h4 { text-align:center; margin-bottom:30px; }
        .sidebar a { display:block; color:#cbd5e1; padding:12px 20px; text-decoration:none; transition:.3s; }
        .sidebar a:hover { background:#334155; color:#fff; }
        .sidebar a.active { background:#2563eb; color:#fff; }
        .main { margin-left:250px; padding:20px; }
        .form-card { background:white; padding:20px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,.05); }
        .btn-update { border-radius:8px; background:linear-gradient(45deg,#f59e0b,#d97706); color:white; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4>⚙️ Admin</h4>
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <a href="{{ route('services.index') }}" class="active"><i class="fas fa-concierge-bell"></i> Services</a>
</div>

<div class="main">
    <h3>✏️ Edit Service</h3>

    <div class="form-card mt-4">
        <form action="{{ route('services.update', $service->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Service Name</label>
                <input type="text" name="name" class="form-control" value="{{ $service->name }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ $service->description }}</textarea>
            </div>
            <button type="submit" class="btn btn-update"><i class="fas fa-check"></i> Update Service</button>
        </form>
    </div>
</div>

</body>
</html>