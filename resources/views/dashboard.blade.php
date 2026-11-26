
@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Selamat Datang di MOTORVERSE!</h3>
    <p class="text-muted">
        Kelola pelanggan, kendaraan, service, dan pembayaran bengkel dalam satu aplikasi.
    </p>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <p class="text-muted mb-2">Total Pelanggan</p>
            <h2>{{ \App\Models\Pelanggan::count() }}</h2>
            <small>Data pelanggan terdaftar</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <p class="text-muted mb-2">Total Kendaraan</p>
            <h2>{{ \App\Models\Kendaraan::count() }}</h2>
            <small>Kendaraan terdaftar</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <p class="text-muted mb-2">Total Service</p>
            <h2>{{ \App\Models\DaftarService::count() }}</h2>
            <small>Daftar service pelanggan</small>
        </div>
    </div>

</div>

<div class="panel">
    <h5 class="fw-bold mb-3">Sistem Manajemen Bengkel</h5>

    <p class="text-muted">
        MOTORVERSE merupakan aplikasi berbasis web yang digunakan untuk
        mengelola data pelanggan, data kendaraan, pendaftaran service,
        proses pengerjaan service, dan transaksi pembayaran.
    </p>

    <a href="{{ route('pelanggan.index') }}" class="btn btn-purple">
        Mulai Kelola Data →
    </a>
</div>

@endsection
