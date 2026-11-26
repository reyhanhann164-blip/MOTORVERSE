<form action="{{ route('daftar-service.update', $daftarService->id) }}" method="POST">
    @csrf
    @method('PUT')

    @include('daftar_service.form')

    <button type="submit" class="btn btn-purple">
        Perbarui Pendaftaran
    </button>

    <a href="{{ route('daftar-service.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>