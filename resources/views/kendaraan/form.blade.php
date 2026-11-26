
@php
    $jenisTerpilih = old('jenis_kendaraan', $kendaraan->jenis_kendaraan ?? 'Matic');
@endphp

<style>
    .vehicle-card {
        display: block;
        background: #211a30;
        border: 2px solid #403750;
        border-radius: 15px;
        padding: 15px;
        color: white;
        cursor: pointer;
        height: 100%;
        transition: .2s;
    }

    .vehicle-card:has(input:checked) {
        border-color: #a78bfa;
        background: #302344;
        box-shadow: 0 0 12px #8b5cf655;
    }

    .vehicle-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
    }

    .vehicle-field {
        width: 100%;
        padding: 11px;
        border-radius: 9px;
        background: #171421;
        color: white;
        border: 1px solid #514263;
    }

    .vehicle-field:focus {
        outline: none;
        border-color: #a78bfa;
    }

    .vehicle-label {
        display: block;
        color: #ddd6fe;
        margin: 15px 0 7px;
        font-weight: 600;
    }

    .service-price {
        color: #c4b5fd;
        font-size: 23px;
        font-weight: bold;
    }
</style>

<h5 class="mb-3">Pilih Jenis Kendaraan</h5>

<div class="row g-3 mb-4">

    <div class="col-md-6">
        <label class="vehicle-card">
            <img
                src="https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=700"
                alt="Motor Matic"
                onerror="this.style.display='none'"
            >

            <div class="mt-3">
                <input
                    type="radio"
                    name="jenis_kendaraan"
                    value="Matic"
                    {{ $jenisTerpilih == 'Matic' ? 'checked' : '' }}
                    onchange="ubahHargaService()"
                    required
                >
                <strong class="ms-2">Motor Matic</strong>
            </div>

            <div class="service-price mt-2">Rp75.000</div>
            <small>Estimasi service dasar</small>
        </label>
    </div>

    <div class="col-md-6">
        <label class="vehicle-card">
            <img
                src="https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=700"
                alt="Motor Manual"
                onerror="this.style.display='none'"
            >

            <div class="mt-3">
                <input
                    type="radio"
                    name="jenis_kendaraan"
                    value="Manual Transmisi"
                    {{ $jenisTerpilih == 'Manual Transmisi' ? 'checked' : '' }}
                    onchange="ubahHargaService()"
                    required
                >
                <strong class="ms-2">Manual Transmisi</strong>
            </div>

            <div class="service-price mt-2">Rp85.000</div>
            <small>Estimasi service dasar</small>
        </label>
    </div>

</div>

<div class="p-3 rounded mb-4" style="background:#302344;">
    <small style="color:#ddd6fe;">Estimasi biaya service pilihan:</small>
    <div class="service-price" id="hargaService">Rp75.000</div>
    <small class="text-light">
        Biaya akhir dapat berubah sesuai pekerjaan dan sparepart.
    </small>
</div>

<hr style="border-color:#514263;">

<h5 class="mb-3">Informasi Kendaraan</h5>

<label class="vehicle-label">Pelanggan</label>
<select name="pelanggan_id" class="vehicle-field" required>
    <option value="">-- Pilih Pelanggan --</option>

    @foreach($pelanggans as $pelanggan)
        <option
            value="{{ $pelanggan->id }}"
            {{ old('pelanggan_id', $kendaraan->pelanggan_id ?? '') == $pelanggan->id ? 'selected' : '' }}
        >
            {{ $pelanggan->nama_lengkap }}
        </option>
    @endforeach
</select>

<label class="vehicle-label">Nomor Plat Kendaraan</label>
<input
    type="text"
    name="no_plat"
    class="vehicle-field"
    placeholder="Contoh: BL 1234 AB"
    value="{{ old('no_plat', $kendaraan->no_plat ?? '') }}"
    required
>

<label class="vehicle-label">Nomor STNK</label>
<input
    type="text"
    name="no_stnk"
    class="vehicle-field"
    placeholder="Masukkan nomor STNK"
    value="{{ old('no_stnk', $kendaraan->no_stnk ?? '') }}"
>

<label class="vehicle-label">Tahun Pembuatan</label>
<input
    type="number"
    name="tahun_pembuatan"
    class="vehicle-field"
    min="1900"
    max="2099"
    placeholder="Contoh: 2022"
    value="{{ old('tahun_pembuatan', $kendaraan->tahun_pembuatan ?? '') }}"
>

<label class="vehicle-label">Nama Pemilik</label>
<input
    type="text"
    name="nama_pemilik"
    class="vehicle-field"
    placeholder="Nama pemilik kendaraan"
    value="{{ old('nama_pemilik', $kendaraan->nama_pemilik ?? '') }}"
    required
>

<label class="vehicle-label">Warna Kendaraan</label>
<input
    type="text"
    name="warna_kendaraan"
    class="vehicle-field"
    placeholder="Contoh: Hitam"
    value="{{ old('warna_kendaraan', $kendaraan->warna_kendaraan ?? '') }}"
>

<script>
    function ubahHargaService() {
        const pilihan = document.querySelector(
            'input[name="jenis_kendaraan"]:checked'
        );

        if (!pilihan) return;

        const harga = pilihan.value === 'Matic' ? 75000 : 85000;

        document.getElementById('hargaService').textContent =
            'Rp' + harga.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', ubahHargaService);
</script>
