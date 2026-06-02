<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-tefa mb-0">
  <div class="container-fluid px-4 px-lg-5">
    <a class="navbar-brand" href="{{ auth()->check() ? route('pengguna.index') : route('login') }}">Lab Tefa PPLG</a>
    <button class="navbar-toggler navbar-toggler-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
          @auth
              <li class="nav-item">
                  <a class="nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}" href="{{ route('pengguna.index') }}">Pengguna</a>
              </li>
              <li class="nav-item">
                  <a class="nav-link {{ request()->routeIs('peralatan.*') ? 'active' : '' }}" href="{{ route('peralatan.index') }}">Peralatan</a>
              </li>
              <li class="nav-item">
                  <a class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}" href="{{ route('peminjaman.index') }}">Peminjaman</a>
              </li>
              <li class="nav-item">
                  <form method="POST" action="{{ route('logout') }}" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-outline-light ms-2">Logout</button>
                  </form>
              </li>
          @endauth
          @guest
              <li class="nav-item">
                  <a class="btn btn-outline-light" href="{{ route('login') }}">Login</a>
              </li>
          @endguest
      </ul>
    </div>
  </div>
</nav>
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success m-4">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
