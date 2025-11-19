@extends('layouts.app')
@section('title', 'Respon Guru')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<div class="container-fluid mt-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-chat-dots"></i> Daftar Respon Guru</h4>

    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
      <i class="bi bi-plus-circle"></i> Tambah Respon Guru
    </button>
  </div>

  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark text-center">
      <tr>
        <th>No</th>
        <th>Nama Guru</th>
        <th>Kategori</th>
        <th>Respon</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>

      @forelse ($responGuru as $index => $item)
      <tr>
        <td class="text-center">{{ $index + 1 }}</td>
        <td>{{ $item->nama_guru }}</td>
        <td>{{ $item->kategori }}</td>
        <td>{{ $item->respon }}</td>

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
      <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">

            <div class="modal-header bg-warning text-white">
              <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Respon Guru</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('respon.update', $item->id) }}" method="POST">
              @csrf
              @method('PUT')

              <div class="modal-body">

                <div class="mb-3">
                  <label class="form-label">Nama Guru</label>
                  <input type="text" name="nama_guru" value="{{ $item->nama_guru }}" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Kategori</label>
                  <select name="kategori" class="form-control" required>
                    <option value="Kedisiplinan" {{ $item->kategori == 'Kedisiplinan' ? 'selected' : '' }}>Kedisiplinan</option>
                    <option value="Materi" {{ $item->kategori == 'Materi' ? 'selected' : '' }}>Materi</option>
                    <option value="Saran" {{ $item->kategori == 'Saran' ? 'selected' : '' }}>Saran</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label">Respon</label>
                  <textarea name="respon" class="form-control" rows="3" required>{{ $item->respon }}</textarea>
                </div>

              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning text-white">Simpan Perubahan</button>
              </div>
            </form>

          </div>
        </div>
      </div>

      <!-- Modal Hapus -->
      <div class="modal fade" id="hapusModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">

            <div class="modal-header bg-danger text-white">
              <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Konfirmasi Hapus</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
              Yakin ingin menghapus respon dari <strong>{{ $item->nama_guru }}</strong>?
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <form action="{{ route('respon.destroy', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
              </form>
            </div>

          </div>
        </div>
      </div>

      @empty
      <tr>
        <td colspan="5" class="text-center text-muted">Belum ada respon guru</td>
      </tr>
      @endforelse

    </tbody>
  </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Respon Guru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('respon.store') }}" method="POST">
        @csrf

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Nama Guru</label>
            <input type="text" name="nama_guru" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-control" required>
              <option value="">-- Pilih Kategori --</option>
              <option value="Kedisiplinan">Kedisiplinan</option>
              <option value="Materi">Materi</option>
              <option value="Saran">Saran</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Respon</label>
            <textarea name="respon" class="form-control" rows="3" required></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>

      </form>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
