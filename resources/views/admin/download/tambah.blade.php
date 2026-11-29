<form action="{{ asset('admin/download/proses-tambah') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
{{ csrf_field() }}

<div class="modal fade" id="exampleModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">

				<h4 class="modal-title" id="myModalLabel">Tambah Download dan Dokumen</h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
			

		
				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Jenis/Kategori dan Status Download</label>
					<div class="col-sm-5">
						<select name="id_kategori_download" class="form-control select2" style="width:100%;" required>
									<option value="">Pilih Jenis Download</option>
									<?php 
									foreach($kategori_download as $kategori_download) { 
									?>
									<option value="<?php echo $kategori_download->id_kategori_download ?>"  <?php if(old('id_kategori_download')==$kategori_download->id_kategori_download) { echo 'selected'; } ?>><?php echo $kategori_download->nama_kategori_download ?></option>
									<?php } ?>
								</select>
					</div>
					<div class="col-md-4">
						<select name="status_download" class="form-control select2" style="width:100%;" required>
							<option value="Publish" <?php if(old('status_download')=='Publish') { echo 'selected'; } ?>>Publish</option>
							<option value="Draft" <?php if(old('status_download')=='Draft') { echo 'selected'; } ?>>Draft</option>
						</select>
					</div>
				</div>


				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Nama Download</label>
					<div class="col-sm-9">
						<input type="text" name="judul_download" class="form-control" placeholder="Nama Download" value="{{ old('judul_download') }}" required>
					</div>
				</div>

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Unggah file</label>
					<div class="col-sm-9">
						<input type="file" name="gambar" class="form-control" placeholder="Upload Foto" value="{{ old('gambar') }}" required accept="
					        image/jpeg,
					        image/png,
					        image/jpg,
					        image/gif,
					        application/pdf,
					        application/msword,
					        application/vnd.openxmlformats-officedocument.wordprocessingml.document,
					        application/vnd.ms-excel,
					        application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
					        application/vnd.ms-powerpoint,
					        application/vnd.openxmlformats-officedocument.presentationml.presentation,
					        application/zip,
					        application/x-zip-compressed
					    ">
						<small class="text-secondary"><strong>Format: </strong>pdf, doc, docx, ppt, pptx, xls, xlsx. Maksimal 8MB.</small>
					</div>
				</div>

				<div class="form-group row mb-3">
					<label class="col-sm-3 control-label text-right">Keterangan</label>
					<div class="col-sm-9">
						<textarea name="keterangan" class="form-control" placeholder="Keterangan">{{ old('keterangan') }}</textarea>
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