

<form action="{{ asset('admin/jenis-unit-kerja/proses-edit') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
	{{ csrf_field() }}

	<input type="hidden" name="id_jenis_unit_kerja" value="{{ $row->id_jenis_unit_kerja }}">
	<div class="modal fade" id="edit{{ $row->id_jenis_unit_kerja }}" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">

					<h4 class="modal-title" id="myModalLabel">Edit data?</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">

					<div class="row">
						<div class="col-md-3">
							<div class="card">
								<div class="card-header">FOTO/LOGO</div>
								<div class="card-body p-3 text-center">
									<?php if($row->gambar != "") { ?>
										<img src="{{ asset('assets/upload/image/'.$row->gambar) }}" class="img img-fluid img-thumbnail">
									<?php }else{ echo '<p class="badge bg-warning text-center">Belum ada</p>'; } ?>
								</div>
							</div>

						</div>
						<div class="col-md-9">
							<div class="card">
								<div class="card-header">Update Data</div>
								<div class="card-body p-3">

									<input type="hidden" name="id_jenis_unit_kerja" value="<?php echo $row->id_jenis_unit_kerja ?>">

									<div class="form-group row mb-3">
										<label class="col-sm-3 control-label text-right">Kode dan Nomor Urut Jenis Unit Kerja</label>
										<div class="col-sm-4">
											<input type="text" name="kode_jenis_unit_kerja" class="form-control" placeholder="Kode Jenis Unit Kerja" value="{{ old('kode_jenis_unit_kerja',$row->kode_jenis_unit_kerja) }}" required>
											<small class="text-secondary">Kode Jenis Unit Kerja</small>
										</div>
										<div class="col-sm-5">
											<input type="number" name="urutan" class="form-control" placeholder="Nomor Urut Jenis Unit Kerja" value="{{ old('urutan',$row->urutan) }}" required>
											<small class="text-secondary">Nomor urut</small>
										</div>
									</div>	

									<div class="form-group row mb-3">
										<label class="col-sm-3 control-label text-right">Status Jenis Unit Kerja</label>
										<div class="col-sm-9">
											<select name="status_jenis_unit_kerja" class="form-control">
												<option value="Aktif">Aktif</option>
												<option value="Non Aktif" <?php if($row->status_jenis_unit_kerja=="Non Aktif") { echo 'selected'; } ?>>Non Aktif</option>
											</select>
										</div>
									</div>

									<div class="form-group row mb-3">
										<label class="col-sm-3 control-label text-right">Nama Jenis Unit Kerja</label>
										<div class="col-sm-9">
											<input type="text" name="nama_jenis_unit_kerja" class="form-control" placeholder="Nama lengkap" value="{{ old('nama_jenis_unit_kerja',$row->nama_jenis_unit_kerja) }}" required>
										</div>
									</div>

						
									<div class="form-group row mb-3">
										<label class="col-sm-3 control-label text-right">Keterangan</label>
										<div class="col-sm-9">
											<textarea name="keterangan" class="form-control" placeholder="Keterangan">{{ old('nama_jenis_unit_kerja',$row->keterangan) }}</textarea>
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
									<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
									<button type="reset" class="btn btn-dark">Reset</button>
									<button type="submit" name="submit" value="tambah" class="btn btn-primary">Simpan Data</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</form>

