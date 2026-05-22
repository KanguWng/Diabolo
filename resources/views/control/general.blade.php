@extends('layouts.admin')

@section('title', 'User Management')

@section('content')

<!-- Estadísticas superiores -->
<div class="row mb-3 g-3">
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-center align-items-center text-secondary mb-2">
                    <i class="bi bi-person-circle fs-3 text-dark"></i>
                    <span class="fw-semibold ms-2 text-dark">Usuarios</span>
                </div>
                <div class="fs-1 fw-bold text-dark">{{ $totalUsers }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-center align-items-center text-secondary mb-2">
                    <i class="bi bi-people fs-3 text-dark"></i>
                    <span class="fw-semibold ms-2 text-dark">Posts</span>
                </div>
                <div class="fs-1 fw-bold text-dark">{{ $totalPosts }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-center align-items-center text-secondary mb-2">
                    <i class="bi bi-graph-up fs-3 text-dark"></i>
                    <span class="fw-semibold ms-2 text-dark">Products</span>
                </div>
                <div class="fs-1 fw-bold text-dark">{{ $totalProducts }}<</div>
            </div>
        </div>
    </div>
</div>

<!-- Accesos Rápidos -->
<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <h2 class="h5 fw-semibold mb-3">Accesos Rápidos</h2>
        <div class="row g-2">
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark w-100">Usuarios</a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.marketplace.index') }}" class="btn btn-outline-dark w-100">Marketplace</a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.work.index') }}" class="btn btn-outline-dark w-100">Trabajo</a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-dark w-100">Posts</a>
            </div>
        </div>
    </div>
</div>

<!-- Últimas Actividades -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h2 class="h6 fw-semibold mb-3">Últimas Actividades</h2>
        @if($latestFeeds->isEmpty())
            <p class="text-muted mb-0">No hay actividad reciente.</p>
        @else
            <ul class="list-group list-group-flush">
                @foreach($latestFeeds as $feed)
                    <li class="list-group-item d-flex align-items-start">
                        @if($feed['type'] === 'post')
                            <i class="bi bi-file-post-fill text-primary me-2 mt-1"></i>
                        @else
                            <i class="bi bi-bag-fill text-success me-2 mt-1"></i>
                        @endif

                        <div>
                            <p class="mb-0 fw-semibold">
                                {{ ucfirst($feed['type']) }}: {{ $feed['title'] }}
                            </p>
                            <p class="mb-0 text-muted small">
                                Subido por {{ $feed['author'] }}
                                · {{ \Carbon\Carbon::parse($feed['created_at'])->diffForHumans() }}
                            </p>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

@endsection