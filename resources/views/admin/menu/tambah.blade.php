<form action="{{ url('admin/menu/proses-tambah') }}" method="post">
    @csrf
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Menu dan Sub Menu</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="mb-3 row">
                        <label for="parent_id" class="form-label col-md-3">Parent Menu</label>
                        <div class="col-md-9">
                            <select name="parent_id" id="parent_id" class="form-control">
                                <option value="">-- Pilih Parent Menu --</option>
                                @foreach ($parentMenus as $menu)
                                    <option value="{{ $menu->id_menu }}">{{ $menu->nama_menu }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="parent_id" class="form-label col-md-3">Status Aktif</label>
                        <div class="col-md-9">
                            <input type="radio" name="is_active" id="is_active" value="1" checked>
                            <label for="is_active" class="form-label mr-3">Aktif</label>
                            <input type="radio" name="is_active" id="is_inactive" value="0">
                            <label for="is_inactive" class="form-label">Tidak Aktif</label>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="nama_menu" class="form-label col-md-3">Nama Menu/Sub Menu</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="nama_menu" name="nama_menu"
                                placeholder="Masukkan nama menu" value="{{ old('nama_menu') }}" required>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="link" class="form-label col-md-3">Link Menu</label>
                        <div class="col-md-9">
                            <div class="input-group mb-3">
                                <span class="input-group-text">{{ url('/') }}/</span>
                                <input type="text" class="form-control" id="link" name="link"
                                    placeholder="Masukkan link menu" value="{{ old('link') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="icon" class="form-label col-md-3">Icon Menu</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="icon" name="icon"
                                placeholder="Masukkan icon menu" value="{{ old('icon') }}">
                            <small class="form-text text-muted">Gunakan Fontawesome versi 7. Contoh: fa-solid
                                fa-home</small>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="urutan" class="form-label col-md-3">Urutan Menu</label>
                        <div class="col-md-9">
                            <input type="number" class="form-control" id="urutan" name="urutan"
                                placeholder="Masukkan urutan menu" value="{{ old('urutan', $urutan) }}">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const parentSelect = document.getElementById('parent_id');
        const urutanInput = document.getElementById('urutan');
        parentSelect.addEventListener('change', async function() {
            const parentId = this.value;
            // Jika tidak memilih parent (menu utama)
            if (!parentId) {
                urutanInput.value = '{{ $urutan }}';
                return;
            }
            try {
                const response = await fetch(
                    '{{ url('admin/menu/urutan') }}/' + parentId, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );
                const result = await response.json();
                if (result.status === 'success') {
                    urutanInput.value = result.urutan;
                }
            } catch (error) {
                console.error(error);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Tidak dapat mengambil data urutan menu'
                    });
                }
            }
        });
    });
</script>
