

<form action="{{ asset('admin/kategori-download/proses-edit') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
	{{ csrf_field() }}

	<input type="hidden" name="id_kategori_download" value="{{ $row->id_kategori_download }}">
	<div class="modal fade" id="edit{{ $row->id_kategori_download }}" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">

					<h4 class="modal-title" id="myModalLabel">Edit data?</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">


					<input type="hidden" name="id_kategori_download" value="<?php echo $row->id_kategori_download ?>">

					<div class="form-group row mb-3">
						<label class="col-sm-3 control-label text-right">Kode dan Urutan</label>
						<div class="col-sm-4">
							<input type="text" name="kode_kategori_download" class="form-control" placeholder="Kode Kategori Download" value="{{ old('kode_kategori_download',$row->kode_kategori_download) }}" required>
							<small class="text-secondary">Kode Kategori Download</small>
						</div>
						<div class="col-sm-5">
							<input type="number" name="urutan" class="form-control" placeholder="Urutan Kategori Download" value="{{ old('urutan',$row->urutan) }}" required>
							<small class="text-secondary">Urutan Kategori Download</small>
						</div>
					</div>	

					<div class="form-group row mb-3">
						<label class="col-sm-3 control-label text-right">Status</label>
						<div class="col-sm-9">
							<select name="status_kategori_download" class="form-control">
								<option value="Aktif">Aktif</option>
								<option value="Non Aktif" <?php if($row->status_kategori_download=="Non Aktif") { echo 'selected'; } ?>>Non Aktif</option>
							</select>
						</div>
					</div>

					<div class="form-group row mb-3">
						<label class="col-sm-3 control-label text-right">Nama</label>
						<div class="col-sm-9">
							<input type="text" name="nama_kategori_download" class="form-control" placeholder="Nama lengkap" value="{{ old('nama_kategori_download',$row->nama_kategori_download) }}" required>
						</div>
					</div>


					<div class="form-group row mb-3">
						<label class="col-sm-3 control-label text-right">Keterangan</label>
						<div class="col-sm-9">
							<textarea name="keterangan" class="form-control" placeholder="Keterangan">{{ old('nama_kategori_download',$row->keterangan) }}</textarea>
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