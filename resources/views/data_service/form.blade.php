
<div class="mb-3">
    <label>Nomor Pendaftaran Service</label>
    <select name="daftar_service_id" id="daftar_service_id" class="form-select" required>
        <option value="">-- Pilih Pendaftaran --</option>
        @foreach($daftarServices as $d)
        <option value="{{ $d->id }}" data-keluhan="{{ $d->keluhan_kendaraan }}" @selected(old('daftar_service_id', $dataService->daftar_service_id ?? '') == $d->id)>
            #{{ $d->id }} - {{ $d->kendaraan->no_plat }} - {{ $d->pelanggan->nama_lengkap }}
        </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label>Keluhan Kendaraan</label>
    <textarea name="keluhan_kendaraan" id="keluhan_kendaraan" class="form-control" rows="3" required>{{ old('keluhan_kendaraan', $dataService->keluhan_kendaraan ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label>Estimasi Biaya Service (Rp)</label>
    <input type="number" name="estimasi_service" min="0" class="form-control" value="{{ old('estimasi_service', $dataService->estimasi_service ?? '') }}" required>
</div>
<div class="mb-3">
    <label>Nama Mekanik</label>
    <input name="nama_mekanik" class="form-control" value="{{ old('nama_mekanik', $dataService->nama_mekanik ?? '') }}" required>
</div>
<div class="mb-3">
    <label>Sparepart Pengganti</label>
    <textarea name="sparepart_pengganti" class="form-control" rows="2">{{ old('sparepart_pengganti', $dataService->sparepart_pengganti ?? '') }}</textarea>
</div>
<script>
const serviceSelect = document.getElementById('daftar_service_id');
serviceSelect.addEventListener('change', function () {
    const option = this.options[this.selectedIndex];
    document.getElementById('keluhan_kendaraan').value = option.dataset.keluhan || '';
});
</script>
