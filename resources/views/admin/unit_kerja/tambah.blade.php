
<form action="{{ asset('admin/unit-kerja/proses-tambah') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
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
					<label class="col-sm-3 control-label text-right">Jenis Unit Kerja</label>
					<div class="col-sm-9">
						<select name="id_jenis_unit_kerja" class="form-control">
							@foreach($jenis_unit_kerja as $p)
								<option value="{{ $p->id_jenis_unit_kerja }}"  {{ old('id_jenis_unit_kerja') == $p->id_jenis_unit_kerja ? 'selected' : '' }}>{{ $p->nama_jenis_unit_kerja }}</option>
							@endforeach
						</select>
					</div>
				</div>
				
				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Nama Unit Kerja</label>
					<div class="col-sm-9">
						<input type="text" name="nama_unit_kerja" class="form-control" placeholder="Nama Unit Kerja" value="{{ old('nama_unit_kerja') }}" required>
					</div>
				</div>		

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Keterangan</label>
					<div class="col-sm-9">
						<textarea name="keterangan" class="form-control" placeholder="Keterangan">{{ old('keterangan') }}</textarea>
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
						<input type="text" name="kode_unit_kerja" class="form-control" placeholder="Kode Unit Kerja" value="{{ $kode_unit_kerja }}" required>
						<small class="text-secondary">Kode Unit Kerja</small>
					</div>
					<div class="col-sm-5">
						<input type="number" name="urutan" class="form-control" placeholder="Nomor Urut Unit Kerja" value="{{ $kode }}" required>
						<small class="text-secondary">Nomor urut</small>
					</div>
				</div>	

				

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Status Unit Kerja</label>
					<div class="col-sm-9">
						<div class="form-check">
			              <input class="form-check-input" type="radio" name="status_unit_kerja" id="gridRadios1" value="Aktif" {{ old('status_unit_kerja', 'Aktif') == 'Aktif' ? 'checked' : '' }}>
			              <label class="form-check-label" for="gridRadios1">
			                Aktif
			              </label>
			            </div>
			            <div class="form-check">
			              <input class="form-check-input" type="radio" name="status_unit_kerja" id="gridRadios2" value="Non Aktif" {{ old('status_unit_kerja', 'Aktif') == 'Non Aktif' ? 'checked' : '' }}>
			              <label class="form-check-label" for="gridRadios2">
			                Non Aktif
			              </label>
			            </div>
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
