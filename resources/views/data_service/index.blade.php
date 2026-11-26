
@extends('layouts.app')
@section('title', 'Data Service')
@section('heading', 'Data Service')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between mb-4">
        <h5>Data Pengerjaan Service</h5>
        <a href="{{ route('data-service.create') }}" class="btn btn-purple">+ Tambah Data Service</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>ID Pendaftaran</th><th>Keluhan</th><th>Estimasi Biaya</th><th>Mekanik</th><th>Sparepart</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($dataServices as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->daftar_service_id }}</td>
                    <td>{{ $item->keluhan_kendaraan }}</td>
                    <td>Rp {{ number_format($item->estimasi_service, 0, ',', '.') }}</td>
                    <td>{{ $item->nama_mekanik }}</td>
                    <td>{{ $item->sparepart_pengganti ?? '-' }}</td>
                    <td>
                        <a href="{{ route('data-service.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('data-service.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('data-service.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data service ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada data pengerjaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
