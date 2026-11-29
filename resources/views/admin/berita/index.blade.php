<div class="row mb-3">
	<div class="col-md-6">
		<form action="{{ url('admin/berita') }}" method="get" accept-charset="utf-8">
		<div class="input-group">
          <input type="text" name="keywords" class="form-control" placeholder="Keywords..." value="<?php if(isset($_GET['keywords'])) { echo $_GET['keywords']; } ?>" required>
          <span class="input-group-append">
            <button type="submit" name="submit" value="Cari" class="btn btn-secondary">
            	<i class="fa fa-search"></i> Cari
            </button>
            <?php if(isset($_GET['keywords'])) { ?>
            	<a href="<?php echo url('admin/berita') ?>" class="btn btn-dark">
								<i class="fa fa-arrow-left"></i> Kembali
							</a>
            <?php } ?>
            <a href="<?php echo url('admin/berita/tambah') ?>" class="btn btn-success">
							<i class="fa-solid fa-plus-circle"></i> Tambah Baru
						</a>
          </span>
        </div>
        </form>
	</div>
	<div class="col-md-6">
			{{ $berita->links() }}
	</div>
</div>


<form action="{{ url('admin/berita/proses') }}" method="post" accept-charset="utf-8">
	@csrf
	

<div class="input-group mb-3">
	<button type="submit" name="hapus" value="Delete" class="btn btn-secondary" title="Hapus Berita">
		<i class="fa fa-trash"></i> Hapus
	</button>
	<button type="submit" name="draft" value="Draft" class="btn btn-dark" title="Jangan Publikasikan">
		<i class="fa fa-eye-slash"></i> Draft
	</button>
	<button type="submit" name="publish" value="Publish" class="btn btn-success" title="Publikasikan">
		<i class="fa fa-eye"></i> Publish
	</button>
	<select name="jenis_berita" class="form-control">
		<option value="Berita">Berita</option>
		<option value="Profil">Profil</option>
		<option value="Layanan">Layanan</option>
		<option value="FAQ">FAQ</option>
		<option value="Keunggulan">Keunggulan</option>
	</select>
	<span class="input-group-append">
		<button type="submit" name="update" value="Update" class="btn btn-primary">
			<i class="fa fa-save"></i> Update
		</button>
	</span>
</div>

		

<table class="table table-sm table-bordered" id="example1">
	<thead>
		<tr class="text-left table-light">
			<th width="5%" class="text-center">
				<button type="button" class="btn btn-default btn-sm checkbox-toggle">
					<i class="far fa-square"></i>
        </button>
			</th>
			<th width="8%">Gambar</th>
			<th width="35%">Judul</th>
			<th width="25%">Kategori - Jenis - Penulis</th>
			<th width="5%">Views</th>
			<th width="10%">Status</th>
			<th></th>
		</tr>
	</thead>
	<tbody>
		<?php $no=1; foreach($berita as $berita) { ?>
		<tr>
			<td class="text-center">
				<div class="icheck-primary">
          <input type="checkbox" name="id_berita[]" value="<?php echo $berita->id_berita ?>" id="check_<?php echo $no ?>">
          <label for="check_<?php echo $no ?>"></label>
        </div>
				<?php echo $no ?>
			</td>
			<td>
				<?php if($berita->gambar=="") { echo '-'; }else{ ?>
					<img src="<?php echo asset('assets/upload/berita/thumbs/'.$berita->gambar) ?>" class="img img-thumbnail">
				<?php } ?>
			</td>
			<td><a href="<?php echo url('admin/berita/edit/'.$berita->id_berita) ?>" class="text-primary text-decoration-none">
					<?php echo $berita->judul_berita ?>
				</a>
				<small>
					<br><i class="fa fa-calendar-check"></i> <?php echo tanggal('hari',$berita->tanggal_publish) ?>
					<br><i class="fa fa-calendar-plus"></i> <?php echo tanggal('hari',$berita->tanggal_post) ?>
					<br><i class="fa fa-sort-numeric-up"></i> <?php echo $berita->urutan ?> 
					<br><i class="<?php echo $berita->icon ?>"></i> <?php echo $berita->icon ?>
				</small>
			</td>
			<td><small>
				<i class="fa fa-tags"></i> 
					Kategori: <a href="<?php echo url('admin/berita/kategori/'.$berita->id_kategori) ?>" class="text-primary text-decoration-none">{{ optional($berita->kategori)->nama_kategori }}
				</a>
				<br><i class="fa fa-home"></i> 
					Jenis: <a href="<?php echo url('admin/berita/jenis_berita/'.$berita->jenis_berita) ?>" class="text-primary text-decoration-none"><?php echo $berita->jenis_berita ?>
				</a>
				<br><i class="fa fa-user"></i> 
						Author: <a href="<?php echo url('admin/berita/author/'.$berita->id_user) ?>" class="text-primary text-decoration-none">{{ optional($berita->user)->nama }}
					</a>
			</small>
			</td>
			<td class="text-center">
				<i class="fa fa-eye"></i> <?php echo $berita->hits ?> 
			</td>
			<td>
				<a href="<?php echo url('admin/berita/status_berita/'.$berita->status_berita) ?>" class="text-primary text-decoration-none">
				<?php if($berita->status_berita=='Publish') { ?>
					<span class="badge bg-info">
						<i class="fa fa-eye"></i> <?php echo $berita->status_berita ?>
					</span>
				<?php }else{ ?>
					<span class="badge bg-secondary">
						<i class="fa fa-eye-slash"></i> Not Published
					</span>
				<?php } ?>
				</a>
			</td>
			<td>
				<a href="<?php echo url('berita/read/'.$berita->slug_berita) ?>" class="btn btn-success btn-sm mt-1" target="_blank" title="Baca"><i class="fa fa-eye"></i></a>
				<a href="<?php echo url('admin/berita/edit/'.$berita->id_berita) ?>" class="btn btn-primary btn-sm mt-1" title="Edit"><i class="fa fa-edit"></i></a>
				<a href="<?php echo url('admin/berita/delete/'.$berita->id_berita) ?>" class="btn btn-danger btn-sm mt-1 delete-link" title="Hapus"><i class="fa fa-trash"></i></a>
			</td>
		</tr>
		<?php $no++; } ?>
	</tbody>
</table>

</form>