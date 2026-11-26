
@extends('layouts.app')
@section('title', 'Tambah Pembayaran')
@section('heading', 'Tambah Pembayaran')
@section('content')
<div class="panel">
    <form action="{{ route('pembayaran.store') }}" method="POST">
        @csrf
        @include('pembayaran.form')
        <button class="btn btn-purple">Simpan Pembayaran</button>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
