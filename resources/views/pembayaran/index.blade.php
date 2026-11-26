
@extends('layouts.app')
@section('title', 'Pembayaran Service')
@section('heading', 'Pembayaran Service')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between mb-4">
        <h5>Riwayat Pembayaran</h5>
        <a href="{{ route('pembayaran.create') }}" class="btn btn-purple">+ Tambah Pembayaran</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>ID Service</th><th>Jumlah Biaya</th><th>Metode</th><th>Tanggal</th><th>Keterangan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($pembayarans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->daftar_service_id }}</td>
                    <td>Rp {{ number_format($item->jumlah_biaya, 0, ',', '.') }}</td>
                    <td>{{ $item->jenis_pembayaran }}</td>
                    <td>{{ $item->tanggal_pembayaran }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('pembayaran.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('pembayaran.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('pembayaran.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pembayaran ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada transaksi pembayaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
