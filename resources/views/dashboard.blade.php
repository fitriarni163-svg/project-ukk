@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    /* Card statistik */
    .stats-card {
        border-radius: 18px;
        padding: 25px;
        color: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .stats-purple { background: linear-gradient(135deg, #6a11cb, #2575fc); }
    .stats-blue   { background: linear-gradient(135deg, #1fa2ff, #12d8fa); }
    .stats-orange { background: linear-gradient(135deg, #009df8ff, #002ffeff); }

    .stats-number {
        font-size: 28px;
        font-weight: bold;
    }
    .stats-desc {
        font-size: 14px;
        margin-top: 10px;
        opacity: 0.9;
    }

    /* Tabel */
    .table-custom thead {
        background: #1e3a8a;
        color: #fff;
    }
    .table-custom tbody tr:hover {
        background: #eef2ff;
    }

    /* Layout */
    .dashboard-wrapper {
        padding: 20px 30px;
    }
</style>

<div class="dashboard-wrapper">

    <!-- Judul -->
    <div class="bg-primary text-white p-3 rounded mb-4">
        <h4 class="mb-0">Dashboard Admin</h4>
    </div>


    <!-- CARD STATISTIK -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="stats-card stats-purple">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-box-seam" style="font-size: 40px;"></i>
                    </div>
                    <div>
                        <div class="stats-number">1.250</div>
                        <div class="stats-desc">Total Ide Siswa</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stats-card stats-blue">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-people" style="font-size: 40px;"></i>
                    </div>
                    <div>
                        <div class="stats-number">864</div>
                        <div class="stats-desc">Total Kritik & Saran</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stats-card stats-orange">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-chat-left-quote" style="font-size: 40px;"></i>
                    </div>
                    <div>
                        <div class="stats-number">350</div>
                        <div class="stats-desc">Respon Guru</div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- TABEL DATA -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Data Terbaru</h5>
        </div>

        <div class="card-body p-0">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Citra Anggraini</td>
                        <td>citra@gmail.com</td>
                        <td>Ide Siswa</td>
                        <td>10 Nov 2025</td>
                        <td><span class="badge bg-success">Aktif</span></td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Angga Putra</td>
                        <td>angga@gmail.com</td>
                        <td>Kritik</td>
                        <td>8 Nov 2025</td>
                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Lala Sari</td>
                        <td>lala@gmail.com</td>
                        <td>Respon Guru</td>
                        <td>7 Nov 2025</td>
                        <td><span class="badge bg-danger">Ditolak</span></td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
