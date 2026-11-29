<form action="{{ url('admin/akses-level/proses-tambah') }}" method="post">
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
                <label for="parent_id" class="form-label col-md-3">Status Aktif</label>
                <div class="col-md-9">
                    <input type="radio" name="status_akses_level" id="status_akses_level" value="Aktif" {{ old('status_akses_level', 'Aktif') == 'Aktif' ? 'checked' : '' }}>
                    <label for="Aktif" class="form-label mr-3">Aktif</label>
                    <input type="radio" name="status_akses_level" id="Tidak_Aktif" value="Tidak Aktif" {{ old('status_akses_level', 'Aktif') == 'Tidak Aktif' ? 'checked' : '' }}>
                    <label for="Tidak_Aktif" class="form-label">Tidak Aktif</label>
                </div>
            </div>   

            <div class="mb-3 row">
                <label for="nama_akses_level" class="form-label col-md-3">Nama Level Hak Akses</label>
                <div class="col-md-9">
                    <input type="text" class="form-control" id="nama_akses_level" name="nama_akses_level" placeholder="Masukkan Nama Level Hak Akses" value="{{ old('nama_akses_level') }}" required>
                </div>
            </div>

            <div class="mb-3 row">
                <label for="link" class="form-label col-md-3">Link Default Setelah Login</label>
                <div class="col-md-9">
                    <div class="input-group mb-3">
                        <span class="input-group-text">{{ url('/') }}/</span>
                            <input type="text" class="form-control" id="alamat_url" name="alamat_url" placeholder="Link Default Setelah Login" value="{{ old('alamat_url','#') }}" required>
                    </div>
                </div>
            </div>

            <div class="mb-3 row">
                <label for="urutan" class="form-label col-md-3">Urutan Level Hak Akses</label>
                <div class="col-md-9">
                    <input type="number" class="form-control" id="urutan" name="urutan" placeholder="Masukkan urutan menu" value="{{ old('urutan', $urutan) }}">
                </div>
            </div>

            <div class="mb-3 row">
                <label for="urutan" class="form-label col-md-3">Keterangan lain</label>
                <div class="col-md-9">
                    <textarea name="keterangan" placeholder="Keterangan" class="form-control">{{ old('keterangan') }}</textarea>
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
    const urutanInput  = document.getElementById('urutan');
    parentSelect.addEventListener('change', async function() {
        const parentId = this.value;
        // Jika tidak memilih parent (menu utama)
        if (!parentId) {
            urutanInput.value = '{{ $urutan }}';
            return;
        }
        try {
            const response = await fetch(
                '{{ url("admin/menu/urutan") }}/' + parentId,
                {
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