
@extends('layouts.app')
@section('title', 'Tambah Data Service')
@section('heading', 'Tambah Data Service')
@section('content')
<div class="panel">
    <form action="{{ route('data-service.store') }}" method="POST">
        @csrf
        @include('data_service.form')
        <button class="btn btn-purple">Simpan Data Service</button>
        <a href="{{ route('data-service.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
