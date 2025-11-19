@extends('layouts.app')
@section('title', 'Daftar Kategori')

@section('content')

<!-- Bootstrap CSS & Icons (SAMAKAN DENGAN IDE SISWA) -->
<link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}" rel="stylesheet">
<div class="container-fluid mt-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-folder"></i> Daftar Kategori</h4>

    <!-- Tombol Tambah -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
      <i class="bi bi-plus-circle"></i> Tambah Kategori
    </button>
  </div>

  <!-- Tabel -->
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark text-center">
      <tr>
        <th width="5%">No</th>
        <th>Nama Kategori</th>
        <th width="15%">Aksi</th>
      </tr>
    </thead>
    <tbody>

      @forelse ($kategori as $index => $item)
      <tr>
        <td class="text-center">{{ $index + 1 }}</td>
        <td>{{ $item->nama_kategori }}</td>

        <td class="text-center">
          <!-- Tombol Edit -->
          <button type="button" class="btn btn-warning btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#editModal{{ $item->id }}">
            <i class="bi bi-pencil-square"></i>
          </button>

          <!-- Tombol Hapus -->
          <button type="button" class="btn btn-danger btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#hapusModal{{ $item->id }}">
            <i class="bi bi-trash"></i>
          </button>
        </td>
      </tr>

      <!-- Modal Edit -->
      <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">

            <div class="modal-header bg-warning text-white">
              <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Kategori</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('kategori.update', $item->id) }}" method="POST">
              @csrf
              @method('PUT')

              <div class="modal-body">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control"
                       value="{{ $item->nama_kategori }}" required>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                  <i class="bi bi-x-circle"></i> Batal
                </button>
                <button type="submit" class="btn btn-warning text-white">
                  <i class="bi bi-save"></i> Simpan Perubahan
                </button>
              </div>
            </form>

          </div>
        </div>
      </div>

      <!-- Modal Hapus -->
      <div class="modal fade" id="hapusModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">

            <div class="modal-header bg-danger text-white">
              <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Konfirmasi Hapus</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
              Apakah kamu yakin ingin menghapus kategori: <b>{{ $item->nama_kategori }}</b>?
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <form action="{{ route('kategori.destroy', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                  <i class="bi bi-trash"></i> Hapus
                </button>
              </form>
            </div>

          </div>
        </div>
      </div>

      @empty
      <tr>
        <td colspan="3" class="text-center text-muted">Belum ada kategori</td>
      </tr>
      @endforelse

    </tbody>
  </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Kategori</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('kategori.store') }}" method="POST">
        @csrf

        <div class="modal-body">
          <label class="form-label">Nama Kategori</label>
          <input type="text" name="nama_kategori" class="form-control" required>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i> Tutup
          </button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
          </button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@endsection
