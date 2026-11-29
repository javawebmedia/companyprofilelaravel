<form action="{{ asset('admin/galeri/proses-tambah') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
{{ csrf_field() }}

<div class="modal fade" id="exampleModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">

				<h4 class="modal-title" id="myModalLabel">Tambah data?</h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				
				
				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Status dan Jenis</label>
					<div class="col-sm-4">
						<select name="status_galeri" class="form-control">
							<option value="Aktif">Aktif</option>
							<option value="Non Aktif">Non Aktif</option>
						</select>
					</div>
					<div class="col-sm-5">
						<select name="jenis_galeri" class="form-control">
							<option value="Banner">Banner - Beranda</option>
							<option value="Popup">Popup - Beranda</option>
							<option value="Galeri">Galeri - Koleksi Foto</option>
						</select>
					</div>
				</div>

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Nama/Judul</label>
					<div class="col-sm-9">
						<input type="text" name="nama_galeri" class="form-control" placeholder="Nama/Judul" value="{{ old('nama_galeri') }}" required>
					</div>
				</div>

							
				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Keterangan</label>
					<div class="col-sm-9">
						<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo old('keterangan') ?></textarea>
					</div>
				</div>
				
				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Text untuk Tombol dan Urutan</label>
					<div class="col-sm-4">
						<input type="text" name="text_link_galeri" class="form-control" placeholder="Text untuk Link Galeri dan Banner" value="{{ old('text_link_galeri','Lihat Detail') }}" required>
						<small class="text-secondary">Text untuk Link Galeri dan Banner</small>
					</div>
					<div class="col-sm-5">
						<input type="number" name="urutan" class="form-control" placeholder="Urutan Galeri dan Banner" value="{{ old('urutan') }}" required>
						<small class="text-secondary">Urutan Galeri dan Banner</small>
					</div>
				</div>	

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Link Galeri</label>
					<div class="col-sm-9">
						<input type="url" name="link_galeri" class="form-control" placeholder="Link galeri" value="{{ old('link_galeri') }}" required>
					</div>
				</div>

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Gambar/logo</label>
					<div class="col-sm-9">
						<input type="file" name="gambar" class="form-control" placeholder="Upload Foto" value="{{ old('gambar') }}">
					</div>
				</div>

			</div>
			<div class="modal-footer">
		        
		        <button type="reset" class="btn btn-dark">Reset</button>
		        <button type="submit" name="submit" value="tambah" class="btn btn-primary">Simpan Data</button>
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
		      </div>
		</div>
	</div>
</div>
</form>
