
@extends('layouts.app')
@section('title', 'Edit Pembayaran')
@section('heading', 'Edit Pembayaran')
@section('content')
<div class="panel">
    <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
        @csrf @method('PUT')
        @include('pembayaran.form')
        <button class="btn btn-purple">Perbarui Pembayaran</button>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
