
@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('heading', 'Detail Pembayaran')
@section('content')
<div class="panel">
    <p><strong>ID Pembayaran:</strong> {{ $pembayaran->id }}</p>
    <p><strong>ID Service:</strong> {{ $pembayaran->daftar_service_id }}</p>
    <p><strong>Jumlah Biaya:</strong> Rp {{ number_format($pembayaran->jumlah_biaya, 0, ',', '.') }}</p>
    <p><strong>Jenis Pembayaran:</strong> {{ $pembayaran->jenis_pembayaran }}</p>
    <p><strong>Tanggal:</strong> {{ $pembayaran->tanggal_pembayaran }}</p>
    <p><strong>Keterangan:</strong> {{ $pembayaran->keterangan ?? '-' }}</p>
    <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
