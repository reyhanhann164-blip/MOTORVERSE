
@extends('layouts.app')
@section('title', 'Edit Data Service')
@section('heading', 'Edit Data Service')
@section('content')
<div class="panel">
    <form action="{{ route('data-service.update', $dataService->id) }}" method="POST">
        @csrf @method('PUT')
        @include('data_service.form')
        <button class="btn btn-purple">Perbarui Data Service</button>
        <a href="{{ route('data-service.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
