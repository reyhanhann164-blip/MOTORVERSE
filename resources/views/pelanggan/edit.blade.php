
@extends('layouts.app')
@section('title', 'Edit Pelanggan')
@section('heading', 'Edit Pelanggan')

@section('content')
<div class="panel">
    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('pelanggan.form')
        <button class="btn btn-purple">Perbarui Pelanggan</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
