
<div class="mb-3">
    <label>Nama Lengkap</label>
    <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $pelanggan->nama_lengkap ?? '') }}" required>
    @error('nama_lengkap') <small class="text-danger">{{ $message }}</small> @enderror
</div>
<div class="mb-3">
    <label>Nomor HP</label>
    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}" required>
    @error('no_hp') <small class="text-danger">{{ $message }}</small> @enderror
</div>
<div class="mb-3">
    <label>Alamat</label>
    <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
    @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
</div>
<div class="mb-3">
    <label>Pekerjaan</label>
    <input type="text" name="pekerjaan" class="form-control" value="{{ old('pekerjaan', $pelanggan->pekerjaan ?? '') }}">
</div>
