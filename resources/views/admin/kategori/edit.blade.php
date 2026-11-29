

<form action="{{ asset('admin/kategori/proses-edit') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
	{{ csrf_field() }}

	<input type="hidden" name="id_kategori" value="{{ $row->id_kategori }}">
	<div class="modal fade" id="edit{{ $row->id_kategori }}" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">

					<h4 class="modal-title" id="myModalLabel">Edit data?</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">


					<input type="hidden" name="id_kategori" value="<?php echo $row->id_kategori ?>">

					<div class="form-group row mb-3">
						<label class="col-sm-3 control-label text-right">Status</label>
						<div class="col-sm-9">
							<select name="status_kategori" class="form-control">
								<option value="Aktif">Aktif</option>
								<option value="Non Aktif" <?php if($row->status_kategori=="Non Aktif") { echo 'selected'; } ?>>Non Aktif</option>
							</select>
						</div>
					</div>

					<div class="form-group row mb-3">
						<label class="col-sm-3 control-label text-right">Nama</label>
						<div class="col-sm-9">
							<input type="text" name="nama_kategori" class="form-control mb-3" placeholder="Nama lengkap" value="{{ old('nama_kategori',$row->nama_kategori) }}" required>

							<input type="text" name="slug_kategori" id="slug_kategori" class="form-control form-control-sm bg-secondary" placeholder="Slug lengkap" value="{{ old('slug_kategori',$row->slug_kategori) }}" required>

							<script>
							document.addEventListener('DOMContentLoaded', function () {

							    const nama = document.getElementById('nama_kategori');
							    const slug = document.getElementById('slug_kategori');

							    nama.addEventListener('input', function () {
							        let text = this.value;

							        let hasilSlug = text
							            .toLowerCase()
							            .trim()
							            .replace(/[^a-z0-9\s-]/g, '')   // hapus karakter aneh
							            .replace(/\s+/g, '-')           // spasi jadi -
							            .replace(/-+/g, '-');           // hilangkan double -

							        slug.value = hasilSlug;
							    });

							});
							</script>
						</div>
					</div>


					<div class="form-group row mb-3">
						<label class="col-sm-3 control-label text-right">Keterangan</label>
						<div class="col-sm-9">
							<textarea name="keterangan" class="form-control" placeholder="Keterangan">{{ old('nama_kategori',$row->keterangan) }}</textarea>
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