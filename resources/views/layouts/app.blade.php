<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body { margin:0; background:#f4f6f9; font-family:'Segoe UI', sans-serif; }
        body {
           background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
        .sidebar { width:250px; height:100vh; position:fixed; background:#1e293b; color:#fff; padding-top:20px; }
        .sidebar h4 { text-align:center; margin-bottom:30px; }
        .sidebar a { display:block; color:#cbd5e1; padding:12px 20px; text-decoration:none; transition:.3s; }
        .sidebar a:hover { background:#334155; color:#fff; }
        .sidebar a.active { background:#2563eb; color:#fff; }
        .main { margin-left:250px; padding:20px; }
        .card { border-radius:12px; transition:.3s; }
        .card:hover { transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,.1); }
        .btn-create { border-radius:8px; background:linear-gradient(45deg,#4e73df,#224abe); color:white; }
        .form-card { background:white; padding:20px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,.05); }
        .btn-save { border-radius:8px; background:linear-gradient(45deg,#4e73df,#224abe); color:white; }
        .btn-update { border-radius:8px; background:linear-gradient(45deg,#f59e0b,#d97706); color:white; }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>⚙️ Admin</h4>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a>
    <a href="{{ route('posts.index') }}" class="{{ request()->routeIs('posts.*') ? 'active' : '' }}"><i class="fas fa-file-alt"></i> Posts</a>
    <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}"><i class="fas fa-concierge-bell"></i> Services</a>
    <a href="{{ route('seo.index') }}" class="{{ request()->routeIs('seo.*') ? 'active' : '' }}"><i class="fas fa-globe"></i> SEO</a>
    <a href="{{ route('languages.index') }}" class="{{ request()->routeIs('languages.*') ? 'active' : '' }}"><i class="fas fa-language"></i> Languages</a>
    <a href="{{ route('cities.index') }}" class="{{ request()->routeIs('cities.*') ? 'active' : '' }}"><i class="fas fa-city"></i> Cities</a>
    <a href="{{ route('countries.index') }}" class="{{ request()->routeIs('countries.*') ? 'active' : '' }}"><i class="fas fa-flag"></i> Countries</a>
    <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}"><i class="fas fa-cog"></i> Settings</a>
</div>

<!-- Main content -->
<div class="main">
    <div class="container-fluid">
        @yield('content')
    </div>
</div>

@stack('scripts')
</body>
</html>