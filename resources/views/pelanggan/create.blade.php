
@extends('layouts.app')
@section('title', 'Tambah Pelanggan')
@section('heading', 'Tambah Pelanggan')

@section('content')
<div class="panel">
    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf
        @include('pelanggan.form')
        <button class="btn btn-purple">Simpan Pelanggan</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
