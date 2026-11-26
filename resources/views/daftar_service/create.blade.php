
@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')
@section('heading', 'Tambah Pendaftaran Service')

@section('content')
<div class="panel">
    <form action="{{ route('daftar-service.store') }}" method="POST">
        @csrf

        @include('daftar_service.form')

        <button type="submit" class="btn btn-purple">
            Simpan Pendaftaran
        </button>

        <a href="{{ route('daftar-service.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
