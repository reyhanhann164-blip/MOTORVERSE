
<div class="mb-3">
    <label>Pelanggan</label>
    <select name="pelanggan_id" id="pelanggan_id" class="form-select" required>
        <option value="">-- Pilih Pelanggan --</option>
        @foreach($pelanggans as $p)
        <option value="{{ $p->id }}" @selected(old('pelanggan_id', $daftarService->pelanggan_id ?? '') == $p->id)>{{ $p->nama_lengkap }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label>Kendaraan</label>
    <select name="kendaraan_id" id="kendaraan_id" class="form-select" required>
        <option value="">-- Pilih Kendaraan --</option>
        @foreach($kendaraans as $k)
        <option value="{{ $k->id }}" data-pelanggan="{{ $k->pelanggan_id }}" @selected(old('kendaraan_id', $daftarService->kendaraan_id ?? '') == $k->id)>
            {{ $k->no_plat }} - {{ $k->nama_pemilik }} ({{ $k->pelanggan->nama_lengkap }})
        </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label>Keluhan Kendaraan</label>
    <textarea name="keluhan_kendaraan" class="form-control" rows="3" required>{{ old('keluhan_kendaraan', $daftarService->keluhan_kendaraan ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label>Tanggal Service</label>
    <input type="date" name="tanggal_service" class="form-control" value="{{ old('tanggal_service', $daftarService->tanggal_service ?? date('Y-m-d')) }}" required>
</div>
<div class="mb-3">
    <label>Status Service</label>
    <select name="status" class="form-select" required>
        @foreach(['Menunggu','Sedang Dikerjakan','Selesai','Diambil'] as $status)
        <option value="{{ $status }}" @selected(old('status', $daftarService->status ?? 'Menunggu') == $status)>{{ $status }}</option>
        @endforeach
    </select>
</div>
<script>
document.getElementById('kendaraan_id').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    if (selected.dataset.pelanggan) {
        document.getElementById('pelanggan_id').value = selected.dataset.pelanggan;
    }
});
document.getElementById('pelanggan_id').addEventListener('change', function () {
    const pelangganId = this.value;
    const kendaraan = document.getElementById('kendaraan_id');
    kendaraan.value = '';
    Array.from(kendaraan.options).forEach(option => {
        if (option.value) {
            option.hidden = option.dataset.pelanggan !== pelangganId;
        }
    });
});
</script>
