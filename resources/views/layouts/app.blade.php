<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard Admin')</title>
<!-- Bootstrap CSS Offline -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <!-- Bootstrap Icons Offline -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .sidebar {
      height: 100vh;
      background-color: #1a237e;
      color: #fff;
      position: fixed;
      width: 240px;
      padding-top: 20px;
    }

    .sidebar h4 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
      margin: 5px 10px;
      border-radius: 5px;
      transition: 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #3949ab;
    }

    .content {
      margin-left: 260px;
      padding: 20px;
    }

    .navbar {
      background-color: #3949ab;
      color: white;
    }

    .navbar .navbar-brand {
      color: white;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h4>ADMIN </h4>

  <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
      🏠 Dashboard
  </a>

  <a href="{{ route('ide-siswa.index') }}" class="{{ request()->is('admin/ide-siswa*') ? 'active' : '' }}">
      💡 Ide Siswa
  </a>

  <a href="{{ route('kritik.index') }}" class="{{ request()->is('admin/kritik*') ? 'active' : '' }}">
      💬 Kritik
  </a>

  <a href="{{ route('saran.index') }}" class="{{ request()->is('admin/saran*') ? 'active' : '' }}">
      📢 Saran
  </a>

  <a href="{{ route('kategori.index') }}" class="{{ request()->is('admin/kategori*') ? 'active' : '' }}">
      📂 Kategori
  </a>

  <a href="{{ route('respon.index') }}" class="{{ request()->is('admin/respon*') ? 'active' : '' }}">
      👨‍🏫 Respon Guru
  </a>
</div>

  </div>

  <!-- Content -->
  <div class="content">
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Dashboard Admin</a>
        <div class="d-flex align-items-center">
          <span class="me-3">Admin</span>
          <button class="btn btn-outline-light btn-sm">Logout</button>
        </div>
      </div>
    </nav>

    <div class="container-fluid">
      @yield('content')
    </div>
  </div>
<!-- Bootstrap JS (bundle includes Popper) -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>



