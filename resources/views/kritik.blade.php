@extends('layouts.app')
@section('title', 'Kritik Siswa')

@section('content')
<!-- Bootstrap CSS & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<div class="container-fluid mt-4">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-chat-dots"></i> Daftar Kritik Siswa</h4>
    <!-- Tombol buka modal tambah -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
      <i class="bi bi-plus-circle"></i> Tambah Kritik
    </button>
  </div>

  <!-- Tabel -->
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark text-center">
      <tr>
        <th width="5%">No</th>
        <th width="25%">Nama</th>
        <th>Kritik</th>
        <th width="15%">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($kritiks as $index => $k)
      <tr>
        <td class="text-center">{{ $index + 1 }}</td>
        <td>{{ $k->nama }}</td>
        <td>{{ $k->kritik }}</td>
        <td class="text-center">
          <!-- Tombol Edit -->
          <button type="button" class="btn btn-warning btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#editModal{{ $k->id }}">
            <i class="bi bi-pencil-square"></i>
          </button>

          <!-- Tombol Hapus -->
          <button type="button" class="btn btn-danger btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#hapusModal{{ $k->id }}">
            <i class="bi bi-trash"></i>
          </button>
        </td>
      </tr>

      <!-- Modal Edit -->
      <div class="modal fade" id="editModal{{ $k->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $k->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header bg-warning">
              <h5 class="modal-title text-white" id="editModalLabel{{ $k->id }}">
                <i class="bi bi-pencil-square"></i> Edit Kritik
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('kritik.update', $k->id) }}" method="POST">
              @csrf
              @method('PUT')
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Nama</label>
                  <input type="text" name="nama" class="form-control" value="{{ $k->nama }}" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Kritik</label>
                  <textarea name="kritik" class="form-control" rows="3" required>{{ $k->kritik }}</textarea>
                </div>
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
      <div class="modal fade" id="hapusModal{{ $k->id }}" tabindex="-1" aria-labelledby="hapusModalLabel{{ $k->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header bg-danger text-white">
              <h5 class="modal-title" id="hapusModalLabel{{ $k->id }}">
                <i class="bi bi-exclamation-triangle"></i> Konfirmasi Hapus
              </h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              Apakah kamu yakin ingin menghapus kritik dari <b>{{ $k->nama }}</b>?
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <form action="{{ route('kritik.destroy', $k->id) }}" method="POST" class="d-inline">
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
        <td colspan="4" class="text-center text-muted">Belum ada data kritik</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="tambahModalLabel"><i class="bi bi-plus-circle"></i> Tambah Kritik</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('kritik.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama siswa" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Kritik</label>
            <textarea name="kritik" class="form-control" rows="3" placeholder="Tulis kritik atau saran" required></textarea>
          </div>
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

<!-- Bootstrap JS (untuk modal bekerja) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
