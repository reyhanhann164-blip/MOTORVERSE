
@extends('layouts.app')

@section('title', 'Detail Kendaraan')
@section('heading', 'Detail Kendaraan')

@section('content')

@php
    $isMatic = $kendaraan->jenis_kendaraan == 'Matic';

    $gambarMotor = $isMatic
        ? 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=900'
        : 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=900';

    $hargaService = $isMatic ? 75000 : 85000;
@endphp

<style>
    .detail-card {
        background: #211a30;
        border: 1px solid #403750;
        border-radius: 18px;
        padding: 22px;
        color: white;
        margin-bottom: 20px;
    }

    .motor-image {
        width: 100%;
        height: 330px;
        object-fit: cover;
        border-radius: 15px;
        border: 2px solid #8b5cf6;
    }

    .detail-label {
        color: #a78bfa;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: white;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .price-box {
        background: #35234c;
        border-radius: 12px;
        padding: 18px;
    }

    .price-value {
        color: #c4b5fd;
        font-size: 27px;
        font-weight: bold;
    }
</style>

<div class="detail-card">

    <div class="row g-4">

        <div class="col-md-6">
            <img
                src="{{ $gambarMotor }}"
                alt="Gambar {{ $kendaraan->jenis_kendaraan }}"
                class="motor-image"
                onerror="this.style.display='none'"
            >

            <h4 class="mt-3">
                {{ $kendaraan->jenis_kendaraan }}
            </h4>

            <span class="badge bg-primary">
                {{ $kendaraan->jenis_kendaraan }}
            </span>
        </div>

        <div class="col-md-6">

            <h4 class="mb-4">Informasi Kendaraan</h4>

            <div class="detail-label">Nomor Plat</div>
            <div class="detail-value">
                {{ $kendaraan->no_plat }}
            </div>

            <div class="detail-label">Nama Pemilik</div>
            <div class="detail-value">
                {{ $kendaraan->nama_pemilik }}
            </div>

            <div class="detail-label">Pelanggan</div>
            <div class="detail-value">
                {{ $kendaraan->pelanggan->nama_lengkap ?? '-' }}
            </div>

            <div class="detail-label">Nomor STNK</div>
            <div class="detail-value">
                {{ $kendaraan->no_stnk ?? '-' }}
            </div>

            <div class="detail-label">Tahun Pembuatan</div>
            <div class="detail-value">
                {{ $kendaraan->tahun_pembuatan ?? '-' }}
            </div>

            <div class="detail-label">Warna Kendaraan</div>
            <div class="detail-value">
                {{ $kendaraan->warna_kendaraan ?? '-' }}
            </div>

        </div>

    </div>

    <div class="price-box mt-3">
        <div class="detail-label">
            Estimasi Biaya Service Dasar
        </div>

        <div class="price-value">
            Rp{{ number_format($hargaService, 0, ',', '.') }}
        </div>

        <small class="text-light">
            Estimasi biaya berdasarkan jenis kendaraan.
            Biaya akhir menyesuaikan pekerjaan service.
        </small>
    </div>

    <div class="mt-4 d-flex gap-2 flex-wrap">

        <a
            href="{{ route('kendaraan.edit', $kendaraan->id) }}"
            class="btn btn-purple"
        >
            Edit Kendaraan
        </a>

        <a
            href="{{ route('kendaraan.index') }}"
            class="btn btn-secondary"
        >
            Kembali
        </a>

    </div>

</div>

@endsection
