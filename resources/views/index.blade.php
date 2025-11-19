@extends('app')

@section('content')
<div class="container mt-4">
    <h1>Dashboard</h1>

    <p>Total Saran: {{ $totalSaran }}</p>
    <p>Total Kategori: {{ $totalKategori }}</p>
</div>
@endsection
