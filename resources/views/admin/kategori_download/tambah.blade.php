<form action="{{ asset('admin/kategori-download/proses-tambah') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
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
					<label class="col-sm-3 control-label text-right">Kode dan Urutan</label>
					<div class="col-sm-4">
						<input type="text" name="kode_kategori_download" class="form-control" placeholder="Kode Kategori Download" value="{{ $kode_kategori_download }}" required>
						<small class="text-secondary">Kode Kategori Download</small>
					</div>
					<div class="col-sm-5">
						<input type="number" name="urutan" class="form-control" placeholder="Urutan Kategori Download" value="{{ old('urutan') }}" required>
						<small class="text-secondary">Urutan Kategori Download</small>
					</div>
				</div>	

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Status</label>
					<div class="col-sm-9">
						<select name="status_kategori_download" class="form-control">
							<option value="Aktif">Aktif</option>
							<option value="Non Aktif">Non Aktif</option>
						</select>
					</div>
				</div>

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Nama</label>
					<div class="col-sm-9">
						<input type="text" name="nama_kategori_download" class="form-control" placeholder="Nama lengkap" value="{{ old('nama_kategori_download') }}" required>
					</div>
				</div>

							
				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Keterangan</label>
					<div class="col-sm-9">
						<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo old('keterangan') ?></textarea>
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
