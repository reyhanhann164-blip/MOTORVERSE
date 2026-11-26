
@extends('layouts.app')
@section('title', 'Detail Data Service')
@section('heading', 'Detail Data Service')
@section('content')
<div class="panel">
    <p><strong>ID Pendaftaran:</strong> {{ $dataService->daftar_service_id }}</p>
    <p><strong>Keluhan:</strong> {{ $dataService->keluhan_kendaraan }}</p>
    <p><strong>Estimasi Biaya:</strong> Rp {{ number_format($dataService->estimasi_service, 0, ',', '.') }}</p>
    <p><strong>Mekanik:</strong> {{ $dataService->nama_mekanik }}</p>
    <p><strong>Sparepart:</strong> {{ $dataService->sparepart_pengganti ?? '-' }}</p>
    <a href="{{ route('data-service.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
