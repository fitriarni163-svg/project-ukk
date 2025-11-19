@extends('app')

@section('content')
<div class="container">
    <h3>Tambah Respon Guru</h3>

    <form action="{{ route('respon.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Guru</label>
            <input type="text" name="nama_guru" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Respon</label>
            <textarea name="respon" class="form-control" required></textarea>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Kedisiplinan">Kedisiplinan</option>
                <option value="Materi">Materi</option>
                <option value="Saran">Saran</option>
            </select>
        </div>

        <button class="btn btn-primary mt-3">Simpan</button>
    </form>
</div>
@endsection
