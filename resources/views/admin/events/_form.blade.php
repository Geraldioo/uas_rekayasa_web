@csrf
<div class="row g-4">
    <div class="col-lg-8">
        <h2 class="h5 mb-3">Informasi event</h2>
        <div class="mb-3">
            <label for="kategori_event_id" class="form-label">Kategori</label>
            <select id="kategori_event_id" name="kategori_event_id" class="form-select @error('kategori_event_id') is-invalid @enderror" required>
                <option value="">Pilih kategori</option>
                @foreach ($kategori as $item)
                    <option value="{{ $item->id }}" @selected(old('kategori_event_id', $event->kategori_event_id) == $item->id)>{{ $item->nama }}</option>
                @endforeach
            </select>
            @error('kategori_event_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <x-field name="judul" label="Judul event" icon="bi-type" :value="$event->judul" placeholder="Contoh: Workshop Laravel Intensif" required />
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" placeholder="Apa yang akan dipelajari peserta?"
                      class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="row">
            <div class="col-md-6"><x-field name="lokasi" label="Lokasi" icon="bi-geo-alt" :value="$event->lokasi" placeholder="Aula, ruang, atau tautan daring" required /></div>
            <div class="col-md-6"><x-field name="tanggal_event" label="Tanggal dan waktu" type="datetime-local" icon="bi-calendar-event" :value="$event->tanggal_event?->format('Y-m-d\TH:i')" required /></div>
        </div>
    </div>
    <div class="col-lg-4">
        <h2 class="h5 mb-3">Tiket dan kuota</h2>
        <div class="p-3 rounded-4" style="background: var(--surface-2);">
            <x-field name="harga" label="Harga tiket (Rp)" type="number" icon="bi-cash-coin" min="0" :value="$event->harga" placeholder="0 untuk gratis" required />
            <x-field name="kuota" label="Jumlah kursi" type="number" icon="bi-people" min="1" :value="$event->kuota" placeholder="Contoh: 50" required />
            <div class="mb-0">
                <label for="status" class="form-label">Status pendaftaran</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="buka" @selected(old('status', $event->status) === 'buka')>Dibuka</option>
                    <option value="tutup" @selected(old('status', $event->status) === 'tutup')>Ditutup panitia</option>
                </select>
                @error('status')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-2"></i>Simpan event</button>
    <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">Batal</a>
</div>
