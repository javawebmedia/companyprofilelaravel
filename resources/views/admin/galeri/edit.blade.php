

<form action="{{ asset('admin/galeri/proses-edit') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
	{{ csrf_field() }}

	<input type="hidden" name="id_galeri" value="{{ $row->id_galeri }}">
	<div class="modal fade" id="edit{{ $row->id_galeri }}" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">

					<h4 class="modal-title" id="myModalLabel">Edit data?</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">


					<input type="hidden" name="id_galeri" value="<?php echo $row->id_galeri ?>">

					<div class="form-group row mb-3">
					    <label class="col-sm-3 control-label text-right">Status dan Jenis</label>

					    <div class="col-sm-4">
					        <select name="status_galeri" class="form-control">
					            <option value="Aktif" {{ old('status_galeri', $row->status_galeri) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
					            <option value="Non Aktif" {{ old('status_galeri', $row->status_galeri) == 'Non Aktif' ? 'selected' : '' }}>Non Aktif</option>
					        </select>
					    </div>

					    <div class="col-sm-5">
					        <select name="jenis_galeri" class="form-control">
					            <option value="Banner" {{ old('jenis_galeri', $row->jenis_galeri) == 'Banner' ? 'selected' : '' }}>Banner - Beranda</option>
								<option value="Popup" {{ old('jenis_galeri', $row->jenis_galeri) == 'Popup' ? 'selected' : '' }}>Popup - Beranda</option>
					            <option value="Galeri" {{ old('jenis_galeri', $row->jenis_galeri) == 'Galeri' ? 'selected' : '' }}>Galeri - Koleksi Foto</option>
					        </select>
					    </div>
					</div>

					<div class="form-group row mb-3">
					    <label class="col-sm-3 control-label text-right">Nama/Judul</label>
					    <div class="col-sm-9">
					        <input type="text"
					               name="nama_galeri"
					               class="form-control"
					               placeholder="Nama/Judul"
					               value="{{ old('nama_galeri', $row->nama_galeri) }}"
					               required>
					    </div>
					</div>

					<div class="form-group row mb-3">
					    <label class="col-sm-3 control-label text-right">Keterangan</label>
					    <div class="col-sm-9">
					        <textarea name="keterangan" class="form-control" placeholder="Keterangan">{{ old('keterangan', $row->keterangan) }}</textarea>
					    </div>
					</div>

					<div class="form-group row mb-3">
					    <label class="col-sm-3 control-label text-right">Text untuk Tombol dan Urutan</label>

					    <div class="col-sm-4">
					        <input type="text"
					               name="text_link_galeri"
					               class="form-control"
					               placeholder="Text untuk Link Galeri dan Banner"
					               value="{{ old('text_link_galeri', $row->text_link_galeri ?? 'Lihat Detail') }}"
					               required>

					        <small class="text-secondary">Text untuk Link Galeri dan Banner</small>
					    </div>

					    <div class="col-sm-5">
					        <input type="number"
					               name="urutan"
					               class="form-control"
					               placeholder="Urutan Galeri dan Banner"
					               value="{{ old('urutan', $row->urutan) }}"
					               required>

					        <small class="text-secondary">Urutan Galeri dan Banner</small>
					    </div>
					</div>

					<div class="form-group row mb-3">
					    <label class="col-sm-3 control-label text-right">Link Galeri</label>
					    <div class="col-sm-9">
					        <input type="url"
					               name="link_galeri"
					               class="form-control"
					               placeholder="Link galeri"
					               value="{{ old('link_galeri', $row->link_galeri) }}"
					               required>
					    </div>
					</div>

					<div class="form-group row mb-3">
					    <label class="col-sm-3 control-label text-right">Gambar/logo</label>
					    <div class="col-sm-9">
					        <input type="file" name="gambar" class="form-control">

					        @if(!empty($row->gambar))
					            <small class="text-muted">File saat ini: {{ $row->gambar }}</small>
					        @endif
					    </div>
					</div>



				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
					<button type="reset" class="btn btn-dark">Reset</button>
					<button type="submit" name="submit" value="tambah" class="btn btn-primary">Simpan Data</button>
				</div>
			</div>
		</div>
	</div>
</form>