
@extends('layouts.app')
@section('title', 'Daftar Service')
@section('heading', 'Daftar Service')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between mb-4">
        <h5>Pendaftaran Service</h5>
        <a href="{{ route('daftar-service.create') }}" class="btn btn-purple">+ Daftar Service</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>Pelanggan</th><th>Plat Kendaraan</th><th>Keluhan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($daftarServices as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->pelanggan->nama_lengkap }}</td>
                    <td>{{ $item->kendaraan->no_plat }}</td>
                    <td>{{ $item->keluhan_kendaraan }}</td>
                    <td>{{ $item->tanggal_service }}</td>
                    <td>{{ $item->status }}</td>
                    <td>
                        <a href="{{ route('daftar-service.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('daftar-service.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('daftar-service.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pendaftaran ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada pendaftaran service.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
