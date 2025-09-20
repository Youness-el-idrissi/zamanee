{{-- resources/views/layouts/dashboard.blade.php --}}
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Back-Office')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{-- Bootstrap CSS + Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body{min-height:100vh;}
    .sidebar{width:260px;}
    .sidebar .nav-link{color:#e9ecef}
    .sidebar .nav-link.active,.sidebar .nav-link:hover{background:#2b2f36;color:#fff;border-radius:10px}
    .content-wrap{margin-left:260px}
    @media (max-width:992px){.content-wrap{margin-left:0}}
  </style>
  @stack('styles')
</head>
<body class="bg-light">

  {{-- Sidebar --}}
  <nav class="sidebar d-none d-lg-block position-fixed top-0 start-0 h-100 bg-dark p-3">
    <div class="d-flex align-items-center mb-4">
      <i class="bi bi-grid-1x2 text-white fs-4 me-2"></i>
      <span class="text-white fw-bold">Back-Office</span>
    </div>
    <ul class="nav nav-pills flex-column gap-1">
      <li class="nav-item">
        <a class="nav-link @if(request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}">
          <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link @if(str_starts_with(request()->path(),'services')) active @endif" href="{{ route('services.index') }}">
          <i class="bi bi-boxes me-2"></i> Services
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link @if(str_starts_with(request()->path(),'subservices')) active @endif" href="{{ route('subservices.index') }}">
          <i class="bi bi-boxes me-2"></i> subservices
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link @if(request()->routeIs('admin.reviews.index')) active @endif" href="{{ route('admin.reviews.index') }}">
          <i class="bi bi-chat-left-star me-2"></i> Avis (modération)
        </a>
      </li>
    </ul>
  </nav>

  {{-- Topbar --}}
  <header class="bg-white shadow-sm sticky-top">
    <div class="container-fluid d-flex align-items-center justify-content-between py-2 px-3">
      <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNav">
        <i class="bi bi-list"></i>
      </button>
      <div class="fw-semibold">@yield('title')</div>
      <div class="d-flex align-items-center gap-2">
        <span class="small text-muted">{{ auth()->user()->name ?? 'Admin' }}</span>
        <img src="https://i.pravatar.cc/40?img=3" class="rounded-circle" width="32" height="32" alt="">
      </div>
    </div>
  </header>

  {{-- Offcanvas mobile --}}
  <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNav">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Navigation</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
      <ul class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a class="list-group-item list-group-item-action" href="{{ route('services.index') }}"><i class="bi bi-boxes me-2"></i>Services</a>
        <a class="list-group-item list-group-item-action" href="{{ route('subservices.index') }}"><i class="bi bi-boxes me-2"></i>Services</a>
        <a class="list-group-item list-group-item-action" href="{{ route('admin.reviews.index') }}"><i class="bi bi-chat-left-star me-2"></i>Avis</a>
      </ul>
    </div>
  </div>

  {{-- Content --}}
  <main class="content-wrap">
    <div class="container-fluid py-4">
      @yield('content')
    </div>
  </main>

  {{-- JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
