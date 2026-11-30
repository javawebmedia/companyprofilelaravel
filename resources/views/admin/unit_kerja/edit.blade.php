
<form action="{{ asset('admin/unit-kerja/proses-edit') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
{{ csrf_field() }}


<div class="row">
	<div class="col-md-3">
		<div class="card">
			<div class="card-header">FOTO/LOGO</div>
			<div class="card-body p-3 text-center">
				<?php if($unit_kerja->gambar != "") { ?>
		            <img src="{{ asset('assets/upload/image/unit_kerja/thumbs/'.$unit_kerja->gambar) }}" class="img img-fluid img-thumbnail">
		        <?php }else{ echo '<p class="badge bg-warning text-center">Belum ada</p>'; } ?>
			</div>
		</div>
		
	</div>
	<div class="col-md-9">
		<div class="card">
			<div class="card-header">Update Data</div>
			<div class="card-body p-3">

				<input type="hidden" name="id_unit_kerja" value="<?php echo $unit_kerja->id_unit_kerja ?>">

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Jenis Unit Kerja</label>
					<div class="col-sm-9">
						<select name="id_jenis_unit_kerja" class="form-control">
							@foreach($jenis_unit_kerja as $p)
								<option value="{{ $p->id_jenis_unit_kerja }}"  {{ old('id_jenis_unit_kerja',$unit_kerja->id_jenis_unit_kerja) == $p->id_jenis_unit_kerja ? 'selected' : '' }}>{{ $p->nama_jenis_unit_kerja }}</option>
							@endforeach
						</select>
					</div>
				</div>
				
				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Nama Unit Kerja</label>
					<div class="col-sm-9">
						<input type="text" name="nama_unit_kerja" class="form-control" placeholder="Nama Unit Kerja" value="{{ old('nama_unit_kerja',$unit_kerja->nama_unit_kerja) }}" required>
					</div>
				</div>		

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Keterangan</label>
					<div class="col-sm-9">
						<textarea name="keterangan" class="form-control" placeholder="Keterangan">{{ old('keterangan',$unit_kerja->keterangan) }}</textarea>
					</div>
				</div>

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Gambar/logo</label>
					<div class="col-sm-9">
						<input type="file" name="gambar" class="form-control" placeholder="Upload Foto" value="{{ old('gambar') }}">
					</div>
				</div>

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Kode dan Nomor Urut Unit Kerja</label>
					<div class="col-sm-4">
						<input type="text" name="kode_unit_kerja" class="form-control" placeholder="Kode Unit Kerja" value="{{ old('kode_unit_kerja',$unit_kerja->kode_unit_kerja) }}" required>
						<small class="text-secondary">Kode Unit Kerja</small>
					</div>
					<div class="col-sm-5">
						<input type="number" name="urutan" class="form-control" placeholder="Nomor Urut Unit Kerja" value="{{ old('urutan',$unit_kerja->urutan) }}" required>
						<small class="text-secondary">Nomor urut</small>
					</div>
				</div>	

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Status Unit Kerja</label>
					<div class="col-sm-9">
						<div class="form-check">
			              <input class="form-check-input" type="radio" name="status_unit_kerja" id="gridRadios1" value="Aktif" {{ old('status_unit_kerja',$unit_kerja->status_unit_kerja) == 'Aktif' ? 'checked' : '' }}>
			              <label class="form-check-label" for="gridRadios1">
			                Aktif
			              </label>
			            </div>
			            <div class="form-check">
			              <input class="form-check-input" type="radio" name="status_unit_kerja" id="gridRadios2" value="Non Aktif" {{ old('status_unit_kerja', $unit_kerja->status_unit_kerja) == 'Non Aktif' ? 'checked' : '' }}>
			              <label class="form-check-label" for="gridRadios2">
			                Non Aktif
			              </label>
			            </div>
					</div>
				</div>

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right"></label>
					<div class="col-sm-9">
							<a href="{{ asset('admin/unit-kerja') }}" class="btn btn-danger">Kembali</a>
							<button type="reset" class="btn btn-dark">Reset</button>
	        				<button type="submit" name="submit" value="tambah" class="btn btn-primary">Simpan Data</button>
							
					</div>
					<div class="clearfix"></div>
				</div>

			</div>
		</div>
	</div>
</div>

</form>

