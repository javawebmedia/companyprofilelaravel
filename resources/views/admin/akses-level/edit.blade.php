<form action="{{ url('admin/akses-level/proses-edit') }}" method="post">
    @csrf
<input type="hidden" name="id_akses_level" value="{{ $akses_level->id_akses_level }}">
<div class="mb-3 row">
    <label for="parent_id" class="form-label col-md-3">Status Aktif</label>
    <div class="col-md-9">
        <input type="radio" name="status_akses_level" id="status_akses_level" value="Aktif" {{ $akses_level->status_akses_level == 'Aktif' ? 'checked' : '' }}>
        <label for="Aktif" class="form-label mr-3">Aktif</label>
        <input type="radio" name="status_akses_level" id="Tidak_Aktif" value="Tidak Aktif" {{ $akses_level->status_akses_level == 'Tidak Aktif' ? 'checked' : '' }}>
        <label for="Tidak_Aktif" class="form-label">Tidak Aktif</label>
    </div>
</div>   

<div class="mb-3 row">
    <label for="nama_akses_level" class="form-label col-md-3">Nama Level Hak Akses</label>
    <div class="col-md-9">
        <input type="text" class="form-control" id="nama_akses_level" name="nama_akses_level" placeholder="Masukkan Nama Level Hak Akses" value="{{ old('nama_akses_level', $akses_level->nama_akses_level) }}" required>
    </div>
</div>

<div class="mb-3 row">
    <label for="link" class="form-label col-md-3">Link Default Setelah Login</label>
    <div class="col-md-9">
        <div class="input-group mb-3">
            <span class="input-group-text">{{ url('/') }}/</span>
                <input type="text" class="form-control" id="alamat_url" name="alamat_url" placeholder="Link Default Setelah Login" value="{{ old('alamat_url', $akses_level->alamat_url) }}" required>
        </div>
    </div>
</div>

<div class="mb-3 row">
    <label for="urutan" class="form-label col-md-3">Urutan Level Hak Akses</label>
    <div class="col-md-9">
        <input type="number" class="form-control" id="urutan" name="urutan" placeholder="Masukkan urutan akses_level" value="{{ old('urutan', $akses_level->urutan) }}">
    </div>
</div>

<div class="mb-3 row">
    <label for="urutan" class="form-label col-md-3">Keterangan lain</label>
    <div class="col-md-9">
        <textarea name="keterangan" placeholder="Keterangan" class="form-control">{{ old('keterangan', $akses_level->keterangan) }}</textarea>
    </div>
</div>

<div class="mb-3 row">
    <label for="urutan" class="form-label col-md-3"></label>
    <div class="col-md-9">
        <a href="{{ url('admin/akses-level') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</div>
    
</form>