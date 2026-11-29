<form action="{{ asset('admin/download/proses-edit') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
{{ csrf_field() }}

<input type="hidden" name="kode_download" value="{{ $row->kode_download }}">



<div class="form-group row mb-3">
	<label class="col-sm-3 control-label text-right">Jenis/Kategori dan Status Download</label>
	<div class="col-sm-5">
		<select name="id_kategori_download" class="form-control select2" style="width:100%;" required>
			<option value="">Pilih Jenis Download</option>
			<?php 
			foreach($kategori_download as $kategori_download) { 
			?>
			<option value="<?php echo $kategori_download->id_kategori_download ?>"  <?php if(old('id_kategori_download',$row->id_kategori_download)==$kategori_download->id_kategori_download) { echo 'selected'; } ?>><?php echo $kategori_download->nama_kategori_download ?></option>
			<?php } ?>
		</select>
	</div>
	<div class="col-md-4">
		<select name="status_download" class="form-control select2" style="width:100%;" required>
			<option value="Publish" <?php if(old('status_download',$row->status_download)=='Publish') { echo 'selected'; } ?>>Publish</option>
			<option value="Draft" <?php if(old('status_download',$row->status_download)=='Draft') { echo 'selected'; } ?>>Draft</option>
		</select>
	</div>
</div>


<div class="form-group row mb-3">
	<label class="col-sm-3 control-label text-right">Nama Download</label>
	<div class="col-sm-9">
		<input type="text" name="judul_download" class="form-control" placeholder="Nama Download" value="{{ old('judul_download',$row->judul_download) }}" required>
	</div>
</div>

<div class="form-group row mb-3">
	<label class="col-sm-3 control-label text-right">Unggah file</label>
	<div class="col-sm-4">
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
	<div class="col-md-5">
		<button type="button" class="btn btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#lihat-{{ $row->kode_download }}">
           <i class="fa fa-eye"></i> Lihat
       </button>

        <a href="{{ asset('admin/download/unduh/'.$row->kode_download) }}" 
          class="btn btn-success mb-1" target="_blank"><i class="fa fa-download"></i> Unduh</a>
          @include('admin/download/lihat')
	</div>
</div>

<div class="form-group row mb-3">
	<label class="col-sm-3 control-label text-right">Keterangan</label>
	<div class="col-sm-9">
		<textarea name="keterangan" class="form-control" placeholder="Keterangan">{{ old('keterangan',$row->keterangan) }}</textarea>
	</div>
</div>

<div class="form-group row mb-3">
	<label class="col-sm-3 control-label text-right"></label>
	<div class="col-sm-9">
		<a href="{{ url('admin/download') }}" class="btn btn-secondary">Kembali</a>
        <button type="reset" class="btn btn-dark">Reset</button>
        <button type="submit" name="submit" value="tambah" class="btn btn-primary">Simpan Data</button>
	</div>
</div>

</form>