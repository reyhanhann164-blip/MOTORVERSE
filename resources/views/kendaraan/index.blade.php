
@extends('layouts.app')
@section('title', 'Data Kendaraan')
@section('heading', 'Data Kendaraan')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between mb-4">
        <h5>Daftar Kendaraan</h5>
        <a href="{{ route('kendaraan.create') }}" class="btn btn-purple">+ Tambah Kendaraan</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>Plat</th><th>Pemilik</th><th>Pelanggan</th><th>Jenis</th><th>Warna</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($kendaraans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->no_plat }}</td>
                    <td>{{ $item->nama_pemilik }}</td>
                    <td>{{ $item->pelanggan->nama_lengkap }}</td>
                    <td>{{ $item->jenis_kendaraan }}</td>
                    <td>{{ $item->warna_kendaraan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('kendaraan.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('kendaraan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('kendaraan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada kendaraan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
