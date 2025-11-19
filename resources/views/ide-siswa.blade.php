@extends('layouts.app')
@section('title', 'Ide Siswa')

@section('content')
<!-- Bootstrap CSS & Icons Offline -->
<link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}" rel="stylesheet">

<div class="container-fluid mt-4">
 
<style>
    /* Paksa tombol Edit & Hapus mengikuti style Bootstrap */
    .btn-warning.btn-sm i,
    .btn-danger.btn-sm i {
        font-size: 14px !important;
    }

    .btn-warning.btn-sm,
    .btn-danger.btn-sm {
        padding: 5px 10px !important;
        border-radius: 5px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    /* Hapus efek icon kecil template */
    .btn-warning.btn-sm::before,
    .btn-danger.btn-sm::before {
        display: none !important;
    }
</style>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-lightbulb"></i> Daftar Ide Siswa</h4>
</div>


  </div>

  <!-- Tabel -->
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark text-center">
      <tr>
        <th width="5%">No</th>
        <th width="15%">ID</th>
        <th width="25%">Nama</th>
        <th>Ide</th>
        <th width="15%">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($ideSiswa as $index => $item)
      <tr>
        <td class="text-center">{{ $index + 1 }}</td>
        <td>{{ $item->id_siswa }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->ide }}</td>
        <td class="text-center">
         <!-- TOMBOl EDIT -->
          <button type="button" class="btn btn-warning btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#editModal{{ $item->id }}">
            <i class="bi bi-pencil-square"></i>
          </button>

          <!-- TOMBOl HAPUS -->
          <button type="button" class="btn btn-danger btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#hapusModal{{ $item->id }}">
            <i class="bi bi-trash"></i>
          </button>

        </td>
      </tr>
      @empty
      <tr>
        <td colspan="5" class="text-center text-muted">Belum ada ide siswa</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- Modal Edit & Hapus -->
@foreach ($ideSiswa as $item)
<!-- Modal Edit -->
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title text-white" id="editModalLabel{{ $item->id }}">
          <i class="bi bi-pencil-square"></i> Edit Ide Siswa
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('ide-siswa.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">ID Siswa</label>
            <input type="text" name="id_siswa" value="{{ $item->id_siswa }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <input type="text" name="nama" value="{{ $item->nama }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Ide</label>
            <textarea name="ide" class="form-control" rows="3" required>{{ $item->ide }}</textarea>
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
<div class="modal fade" id="hapusModal{{ $item->id }}" tabindex="-1" aria-labelledby="hapusModalLabel{{ $item->id }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="hapusModalLabel{{ $item->id }}">
          <i class="bi bi-exclamation-triangle"></i> Konfirmasi Hapus
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah kamu yakin ingin menghapus ide dari <b>{{ $item->nama }}</b>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <form action="{{ route('ide-siswa.destroy', $item->id) }}" method="POST" class="d-inline">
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
@endforeach

<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
@endsection
