@extends('layouts.app')
@section('title', 'Saran Siswa')

@section('content')
<!-- Bootstrap CSS & Icons Offline -->
<link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}" rel="stylesheet">

<div class="container-fluid mt-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-chat-dots"></i> Daftar Saran Siswa</h4>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
      <i class="bi bi-plus-circle"></i> Tambah Saran
    </button>
  </div>

  <!-- Tabel -->
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark text-center">
      <tr>
        <th width="5%">No</th>
        <th width="25%">Nama</th>
        <th>Saran</th>
        <th width="15%">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($saranSiswa as $index => $item)
      <tr>
        <td class="text-center">{{ $index + 1 }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->saran }}</td>
        <td class="text-center">
          <button type="button" class="btn btn-warning btn-sm" 
                  data-bs-toggle="modal" 
                  data-bs-target="#editModal{{ $item->id }}">
            <i class="bi bi-pencil-square"></i>
          </button>
          <button type="button" class="btn btn-danger btn-sm" 
                  data-bs-toggle="modal" 
                  data-bs-target="#hapusModal{{ $item->id }}">
            <i class="bi bi-trash"></i>
          </button>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="4" class="text-center text-muted">Belum ada saran siswa</td>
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
        <h5 class="modal-title" id="tambahModalLabel"><i class="bi bi-plus-circle"></i> Tambah Saran</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('saran.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Saran</label>
            <textarea name="saran" class="form-control" rows="3" placeholder="Tulis saran atau masukan" required></textarea>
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

<!-- Modal Edit & Hapus -->
@foreach ($saranSiswa as $item)
<!-- Modal Edit -->
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title text-white" id="editModalLabel{{ $item->id }}">
          <i class="bi bi-pencil-square"></i> Edit Saran
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('saran.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <input type="text" name="nama" value="{{ $item->nama }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Saran</label>
            <textarea name="saran" class="form-control" rows="3" required>{{ $item->saran }}</textarea>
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
        Apakah kamu yakin ingin menghapus saran dari <b>{{ $item->nama }}</b>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <form action="{{ route('saran.destroy', $item->id) }}" method="POST">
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

<!-- Bootstrap JS Offline -->
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

@endsection
