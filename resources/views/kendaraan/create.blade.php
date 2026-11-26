@extends('layouts.app')

@section('title', 'Tambah Kendaraan')
@section('heading', 'Tambah Kendaraan')

@section('content')
<div class="panel">
    <form action="{{ route('kendaraan.store') }}" method="POST">
        @csrf
        @include('kendaraan.form')

        <button type="submit" class="btn btn-purple">
            Simpan Kendaraan
        </button>

        <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection