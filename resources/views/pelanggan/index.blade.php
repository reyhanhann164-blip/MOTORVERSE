
@extends('layouts.app')
@section('title', 'Data Pelanggan')
@section('heading', 'Data Pelanggan')

@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5>Daftar Pelanggan</h5>
            <small class="text-muted">Kelola informasi pelanggan bengkel</small>
        </div>
        <a href="{{ route('pelanggan.create') }}" class="btn btn-purple">+ Tambah Pelanggan</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th><th>Nama Lengkap</th><th>No. HP</th>
                    <th>Alamat</th><th>Pekerjaan</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_lengkap }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->pekerjaan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('pelanggan.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('pelanggan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('pelanggan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Belum ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
