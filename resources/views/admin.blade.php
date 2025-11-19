<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Ide Siswa</title>

  <!-- Bootstrap 5 Offline -->
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

  <style>
    body {
      background-color: #f8f9fa;
    }

    /* Sidebar */
    .sidebar {
      height: 100vh;
      background-color: #1a237e;
      color: #fff;
      position: fixed;
      width: 240px;
      padding-top: 20px;
      z-index: 1;
    }

    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
      margin: 5px 10px;
      border-radius: 5px;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #3949ab;
    }

    /* Content */
    .content {
      margin-left: 260px;
      padding: 20px;
      position: relative;
      z-index: 1;
    }

    /* Navbar */
    .navbar {
      background-color: #3949ab;
      color: white;
      position: relative;
      z-index: 1;
    }

    .navbar .navbar-brand {
      color: white;
    }

    .btn-tambah {
      margin-bottom: 20px;
    }

    /* Modal CSS (tanpa JS) */
    .modal-css {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 9999;
    }

    .modal-css:target {
      display: block;
    }

    .modal-dialog {
      background: white;
      max-width: 500px;
      margin: 100px auto;
      padding: 20px;
      border-radius: 10px;
      position: relative;
      z-index: 10000;
      animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .close {
      float: right;
      text-decoration: none;
      font-size: 22px;
      color: #000;
    }

    .close:hover {
      color: red;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center mb-4">Admin Panel</h4>
    <a href="{{ route('ide-siswa.index') }}" class="{{ request()->routeIs('ide-siswa.index') ? 'active' : '' }}">📘 Ide Siswa</a>
    <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.index') ? 'active' : '' }}">📂 Kategori</a>
    <a href="{{ route('kritik.index') }}" class="{{ request()->routeIs('kritik.index') ? 'active' : '' }}">💬 Kritik</a>
    <a href="#">👨‍🏫 Saran</a>
    <a href="#">👥 Respon Guru</a>
  </div>

  <!-- Content -->
  <div class="content">
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Dashboard Admin</a>
        <div class="d-flex">
          <span class="me-3">Admin</span>
          <button class="btn btn-outline-light btn-sm">Logout</button>
        </div>
      </div>
    </nav>

    <div class="container-fluid">
      <h2>Daftar Ide Siswa</h2>

      <a href="#tambahData" class="btn btn-success btn-tambah">➕ Tambah Data</a>

      <div class="card">
        <div class="card-header bg-primary text-white">
          Daftar Ide Siswa
        </div>
        <div class="card-body">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Judul Ide</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>Rizky</td>
                <td>Inovasi Kelas Digital</td>
                <td>2025-10-24</td>
                <td>
                  <button class="btn btn-sm btn-warning">Edit</button>
                  <button class="btn btn-sm btn-danger">Hapus</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal CSS -->
  <div id="tambahData" class="modal-css">
    <div class="modal-dialog">
      <div class="modal-header d-flex justify-content-between align-items-center">
        <h5 class="m-0">Tambah Data Ide Siswa</h5>
        <a href="#" class="close">&times;</a>
      </div>

      <div class="modal-body">
        <form action="/admin/ide-siswa/store" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <input type="text" name="nama_siswa" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Judul Ide</label>
            <input type="text" name="judul_ide" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Deskripsi Ide</label>
            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Upload Gambar</label>
            <input type="file" name="gambar" class="form-control">
          </div>
          <div class="text-end">
            <button type="reset" class="btn btn-danger">Reset</button>
            <button type="submit" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Offline -->
  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
