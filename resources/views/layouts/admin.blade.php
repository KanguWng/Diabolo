<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Pro</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
    

    <!-- Top Bar -->
    <nav class="top-bar d-flex justify-content-between align-items-center px-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('profile') }}" class="nav-link"><i class="fas fa-home me-1"></i> DIABOLO</a>
            <a href="#" class="nav-link"><i class="fas fa-comment me-1"></i> 0</a>
            <a href="#" class="nav-link"><i class="fas fa-plus me-1"></i> Nuevo</a>
        </div>
        <div class="d-flex align-items-center">
            <a href="#" class="nav-link">Hola, {{ $authUser->name }} <i class="fas fa-user-circle ms-1"></i></a>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.general') ? 'active' : '' }}" href="{{ route('admin.general') }}"><i class="fas fa-tachometer-alt"></i> <span>General</span></a>
            <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i> <span>Usuarios</span></a>
            <div class="sidebar-divider"></div>
            <a class="nav-link {{ request()->routeIs('admin.marketplace.index') ? 'active' : '' }}" href="{{ route('admin.marketplace.index') }}"><i class="fas fa-store"></i> <span>Marketplace</span></a>
            <a class="nav-link {{ request()->routeIs('admin.work.index') ? 'active' : '' }}" href="{{ route('admin.work.index') }}"><i class="fas fa-briefcase"></i> <span>Trabajo</span></a>
            <a class="nav-link {{ request()->routeIs('admin.posts.index') ? 'active' : '' }}" href="{{ route('admin.posts.index') }}"><i class="fas fa-newspaper"></i> <span>Posts</span></a>
            <a class="nav-link {{ request()->routeIs('admin.comments.index') ? 'active' : '' }}" href="{{ route('admin.comments.index') }}"><i class="fas fa-comment"></i> <span>Comentarios</span></a>
            <div class="sidebar-divider"></div>
            <a class="nav-link {{ request()->routeIs('admin.analitics.index') ? 'active' : '' }}" href="{{ route('admin.analitics.index') }}"><i class="fas fa-chart-bar"></i> <span>Analíticas</span></a>
            <div class="sidebar-divider"></div>
            <form action="{{ route('admin.logout.submit') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                    <i class="fas fa-door-open"></i>
                    <span>Log Out</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>
</body>
</html>