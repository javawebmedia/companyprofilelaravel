<form action="{{ asset('admin/jenis-unit-kerja/proses-tambah') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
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
					<label class="col-sm-3 control-label text-right">Kode dan Nomor Urut Jenis Unit Kerja</label>
					<div class="col-sm-4">
						<input type="text" name="kode_jenis_unit_kerja" class="form-control" placeholder="Kode Jenis Unit Kerja" value="{{ $kode_jenis_unit_kerja }}" required>
						<small class="text-secondary">Kode Jenis Unit Kerja</small>
					</div>
					<div class="col-sm-5">
						<input type="number" name="urutan" class="form-control" placeholder="Nomor Urut Jenis Unit Kerja" value="{{ $kode }}" required>
						<small class="text-secondary">Nomor urut</small>
					</div>
				</div>	

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Status Jenis Unit Kerja</label>
					<div class="col-sm-9">
						<select name="status_jenis_unit_kerja" class="form-control">
							<option value="Aktif">Aktif</option>
							<option value="Non Aktif">Non Aktif</option>
						</select>
					</div>
				</div>

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Nama Jenis Unit Kerja</label>
					<div class="col-sm-9">
						<input type="text" name="nama_jenis_unit_kerja" class="form-control" placeholder="Nama lengkap" value="{{ old('nama_jenis_unit_kerja') }}" required>
					</div>
				</div>

							
				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Keterangan</label>
					<div class="col-sm-9">
						<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo old('keterangan') ?></textarea>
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
