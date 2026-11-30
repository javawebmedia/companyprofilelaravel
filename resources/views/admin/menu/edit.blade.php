<form action="{{ url('admin/menu/proses-edit/' . $menu->id_menu) }}" method="post">
    @csrf
<input type="hidden" name="id_menu" value="{{ $menu->id_menu }}">
<div class="mb-3 row">
    <label for="parent_id" class="form-label col-md-3">Parent Menu</label>
    <div class="col-md-9">
        <select name="parent_id" id="parent_id" class="form-control select2">
            <option value="">-- Pilih Parent Menu --</option>
            @foreach($menus as $row)
                <option value="{{ $row->id_menu }}" {{ $row->id_menu == $menu->parent_id ? 'selected' : '' }}>
                    {{ $row->nama_menu }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="mb-3 row">
    <label for="parent_id" class="form-label col-md-3">Status Aktif</label>
    <div class="col-md-9">
        <input type="radio" name="is_active" id="is_active" value="1" {{ $menu->is_active == 1 ? 'checked' : '' }}>
        <label for="is_active" class="form-label mr-3">Aktif</label>
        <input type="radio" name="is_active" id="is_inactive" value="0" {{ $menu->is_active == 0 ? 'checked' : '' }}>
        <label for="is_inactive" class="form-label">Tidak Aktif</label>
    </div>
</div>   

<div class="mb-3 row">
    <label for="nama_menu" class="form-label col-md-3">Nama Menu/Sub Menu</label>
    <div class="col-md-9">
        <input type="text" class="form-control" id="nama_menu" name="nama_menu" placeholder="Masukkan nama menu" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
    </div>
</div>

<div class="mb-3 row">
    <label for="link" class="form-label col-md-3">Link Menu</label>
    <div class="col-md-9">
        <div class="input-group mb-3">
            <span class="input-group-text">{{ url('/') }}/</span>
                <input type="text" class="form-control" id="link" name="link" placeholder="Masukkan link menu" value="{{ old('link', $menu->link) }}" required>
        </div>
    </div>
</div>

<div class="mb-3 row">
    <label for="icon" class="form-label col-md-3">Icon Menu</label>
    <div class="col-md-9">
        <input type="text" class="form-control" id="icon" name="icon" placeholder="Masukkan icon menu" value="{{ old('icon', $menu->icon) }}">
        <small class="form-text text-muted">Gunakan Fontawesome versi 7. Contoh: fa-solid fa-home</small>
    </div>
</div>

<div class="mb-3 row">
    <label for="urutan" class="form-label col-md-3">Urutan Menu</label>
    <div class="col-md-9">
        <input type="number" class="form-control" id="urutan" name="urutan" placeholder="Masukkan urutan menu" value="{{ old('urutan', $menu->urutan) }}">
    </div>
</div>

<div class="mb-3 row">
    <label for="urutan" class="form-label col-md-3"></label>
    <div class="col-md-9">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</div>
    
</form>