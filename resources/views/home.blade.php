@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Tambah Ide Siswa</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('ide.store') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col-md-3">
                <label>ID Siswa</label>
                <input type="text" name="id" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label>Ide</label>
                <input type="text" name="ide" class="form-control" required>
            </div>
        </div>
        <button class="btn btn-primary">Tambah Data</button>
    </form>

    <hr>
    <h4>Daftar Ide Siswa</h4>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Nama</th>
                <th>Ide</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $key => $d)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $d['id'] }}</td>
                <td>{{ $d['nama'] }}</td>
                <td>{{ $d['ide'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
