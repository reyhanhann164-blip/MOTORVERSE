
@extends('layouts.app')
@section('title', 'Detail Service')
@section('heading', 'Detail Pendaftaran Service')
@section('content')
<div class="panel">
    <p><strong>ID Service:</strong> {{ $daftarService->id }}</p>
    <p><strong>Pelanggan:</strong> {{ $daftarService->pelanggan->nama_lengkap }}</p>
    <p><strong>Kendaraan:</strong> {{ $daftarService->kendaraan->no_plat }}</p>
    <p><strong>Keluhan:</strong> {{ $daftarService->keluhan_kendaraan }}</p>
    <p><strong>Tanggal:</strong> {{ $daftarService->tanggal_service }}</p>
    <p><strong>Status:</strong> {{ $daftarService->status }}</p>
    <a href="{{ route('daftar-service.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
