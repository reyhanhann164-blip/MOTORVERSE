
@extends('layouts.app')
@section('title', 'Detail Pelanggan')
@section('heading', 'Detail Pelanggan')
@section('content')
<div class="panel">
    <p><strong>Nama:</strong> {{ $pelanggan->nama_lengkap }}</p>
    <p><strong>No. HP:</strong> {{ $pelanggan->no_hp }}</p>
    <p><strong>Alamat:</strong> {{ $pelanggan->alamat }}</p>
    <p><strong>Pekerjaan:</strong> {{ $pelanggan->pekerjaan ?? '-' }}</p>
    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
