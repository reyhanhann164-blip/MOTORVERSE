
<div class="mb-3">
    <label>Nomor Pendaftaran Service</label>
    <select name="daftar_service_id" id="daftar_service_id" class="form-select" required>
        <option value="">-- Pilih Pendaftaran Service --</option>
        @foreach($daftarServices as $d)
        <option value="{{ $d->id }}" data-biaya="{{ $d->dataService->estimasi_service ?? '' }}" @selected(old('daftar_service_id', $pembayaran->daftar_service_id ?? '') == $d->id)>
            #{{ $d->id }} - {{ $d->kendaraan->no_plat }} - {{ $d->pelanggan->nama_lengkap }}
        </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label>Jumlah Biaya (Rp)</label>
    <input type="number" name="jumlah_biaya" id="jumlah_biaya" min="0" class="form-control" value="{{ old('jumlah_biaya', $pembayaran->jumlah_biaya ?? '') }}" required>
</div>
<div class="mb-3">
    <label>Jenis Pembayaran</label><br>
    @foreach(['Cash/Tunai', 'Non Tunai'] as $jenis)
    <label class="me-4">
        <input type="radio" name="jenis_pembayaran" value="{{ $jenis }}" @checked(old('jenis_pembayaran', $pembayaran->jenis_pembayaran ?? '') == $jenis) required>
        {{ $jenis }}
    </label>
    @endforeach
</div>
<div class="mb-3">
    <label>Tanggal Pembayaran</label>
    <input type="date" name="tanggal_pembayaran" class="form-control" value="{{ old('tanggal_pembayaran', $pembayaran->tanggal_pembayaran ?? date('Y-m-d')) }}" required>
</div>
<div class="mb-3">
    <label>Keterangan</label>
    <input name="keterangan" class="form-control" value="{{ old('keterangan', $pembayaran->keterangan ?? '') }}" placeholder="Contoh: Pembayaran lunas">
</div>
<script>
document.getElementById('daftar_service_id').addEventListener('change', function () {
    const option = this.options[this.selectedIndex];
    const biaya = option.dataset.biaya;
    if (biaya) {
        document.getElementById('jumlah_biaya').value = biaya;
    }
});
</script>
