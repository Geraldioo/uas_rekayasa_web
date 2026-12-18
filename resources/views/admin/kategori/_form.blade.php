@csrf
<x-field name="nama" label="Nama kategori" icon="bi-tag" :value="$kategori->nama" placeholder="Contoh: Teknologi" required />
<div class="mb-4">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Jelaskan jenis seminar dalam kategori ini"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-2"></i>Simpan kategori</button>
    <a href="{{ route('admin.kategori-event.index') }}" class="btn btn-ghost">Batal</a>
</div>
