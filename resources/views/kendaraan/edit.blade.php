
@extends('layouts.app')
@section('title', 'Edit Kendaraan')
@section('heading', 'Edit Kendaraan')
@section('content')
<div class="panel">
    <form action="{{ route('kendaraan.update', $kendaraan->id) }}" method="POST">
        @csrf @method('PUT')
        @include('kendaraan.form')
        <button class="btn btn-purple">Perbarui Kendaraan</button>
        <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
