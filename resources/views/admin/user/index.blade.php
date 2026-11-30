<p>Terdapat <strong class="text-danger"><em><?php echo $user->total() ?></em></strong> pengguna di website ini.</p>

<form action="{{ url('admin/user') }}" method="get" accept-charset="utf-8" class="alert alert-warning p-1">
	<div class="input-group">
		<input type="text" class="form-control" name="keywords" placeholder="Cari data..." aria-label="Nama/Email" aria-describedby="button-addon1" value="<?php if(isset($_GET['keywords'])) { echo $_GET['keywords']; } ?>" required>
	  <button class="btn btn-info text-white" type="submit" id="button-addon1">
	  	<i class="bi bi-search"></i> Cari
	  </button>
	  <?php if(isset($_GET['keywords'])) { ?>
	  	<a href="{{ url('admin/user') }}" class="btn btn-secondary">
	  		<i class="bi bi-arrow-left"></i> Kembali
	  	</a>
	  <?php } ?>
	  <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
		 <i class="bi bi-plus-circle-fill"></i> Tambah
		</button>
	</div>
</form>
<form action="{{ url('admin/user/proses') }}" method="post" accept-charset="utf-8">
	<div class="row">
		<div class="col-md-6">
			
			<input type="hidden" name="id_user" value="{{ session('id_user') }}">
			<div class="input-group mb-3">
				<button class="btn btn-light btn-action" type="submit" name="update" value="Hapus">
					<i class="fa fa-trash"></i>
				</button>
				<select name="id_akses_level" class="form-control">
					<option value="0">Pilih Kelompok Menu</option>
					<?php foreach($akses_level as $row) { ?>
						<option value="<?php echo $row->id_akses_level ?>" {{ old('id_akses_level') == $row->id_akses_level ? 'selected' : '' }}><?php echo $row->nama_akses_level ?></option>
					<?php } ?>
				</select>	
				<button class="btn btn-info btn-action text-white" type="submit" name="update" value="Menu">
					<i class="fa fa-save"></i> Update
				</button>
				<button class="btn btn-secondary btn-action" type="submit" name="update" value="NonAktifkan">
					<i class="fa fa-lock"></i> Non Aktifkan
				</button>
				<button class="btn btn-dark btn-action" type="submit" name="update" value="Aktifkan">
					<i class="fa fa-lock-open"></i> Aktifkan
				</button>
			</div>
		</div>
		<div class="col-md-6">
			{{ $user->links() }}
		</div>
	</div>
	<table class="table table-sm">
		<thead>
			<tr>
				<th width="2%">
					<input
	                class="form-check-input"
	                type="checkbox"
	                id="checkAll"
	                title="Pilih Semua">
				</th>
				<th width="15%">Pengguna</th>
				<th width="20%">Unit Kerja</th>
				<th width="15%">Role</th>
				<th width="15%">Menu</th>
				<th width="10%">Status</th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			<?php  $no = 1;foreach($user as $row) { ?>
				<tr>
					<td class="text-center">
						<input class="form-check-input user-checkbox" type="checkbox" name="id_user[]" value="{{ $row->id_user }}" id="gridCheck{{ $row->id_user }}">
					</td>
					<td><strong>{{ $row->nama }}</strong>
						<br>
						<small>
							Username: {{ $row->username }}
							<br>Email: {{ $row->email }}
						</small>
					</td>
					<td>{{ $row->unitKerja->nama_unit_kerja ?? '-' }}</td>
					<td>{{ $row->akses_level }}</td>
					<td>{{ $row->aksesLevel->nama_akses_level ?? '-' }}</td>
					<td>
						<?php echo $row->status_user == 'Aktif' ? '<span class="badge bg-success"><i class="fa fa-check-circle"></i> '.$row->status_user.'</span>' : '<span class="badge bg-danger"><i class="fa fa-times-circle"></i> '.$row->status_user.'</span>'; ?>
					</td>
					<td>
						<?php if($row->status_user=='Aktif') { ?>
				            <a href="{{ asset('admin/user/activate/'.$row->id_user.'?status=Disable') }}" class="btn btn-dark btn-sm disable-link mb-1" title="Non Aktifkan"><i class="fa fa-lock"></i></a>
				        <?php }else{ ?>
				            <a href="{{ asset('admin/user/activate/'.$row->id_user.'?status=Activate') }}" class="btn btn-success btn-sm approval-link mb-1" title="Aktifkan"><i class="fa fa-unlock-alt"></i></a>
				        <?php } ?>
				        <button type="button" class="btn btn-success btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#basicModal<?php echo $row->id_user ?>" title="Detail User">
				            <i class="fa fa-eye"></i> 
				        </button>

						<a href="{{ url('admin/user/edit/'.$row->id_user) }}" class="btn btn-sm btn-warning mb-1">
							<i class="bi bi-pencil-square"></i>
						</a>
						<a href="{{ url('admin/user/delete/'.$row->id_user) }}" class="btn btn-sm btn-secondary mb-1 delete-link">
							<i class="bi bi-trash-fill"></i>
						</a>
						<?php if(session()->get('akses_level') == 'Super Administrator' || session()->get('akses_level') == 'Admin' && session('id_user') != $row->id_user) { ?>
							<a href="{{ url('admin/user/login-as/'.$row->id_user) }}" class="btn btn-sm btn-danger mb-1 login-as" data-nama="Apakah Anda yakin akan masuk sebagai {{ $row->nama }}" title="Login Sebagai {{ $row->nama }}">
								<i class="fa-solid fa-right-to-bracket"></i> Masuk
							</a>
						<?php } ?>
					</td>
				</tr>
			<?php $no++; } ?>
			</tbody>
	</table>
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.btn-action').forEach(function(button) {

        button.addEventListener('click', function(e) {

            const checkedUsers = document.querySelectorAll(
                'input[name="id_user[]"]:checked'
            );

            if (checkedUsers.length === 0) {
                e.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Silakan pilih minimal satu pengguna terlebih dahulu.',
                    confirmButtonText: 'OK'
                });

                return false;
            }
        });

    });

});


document.addEventListener('DOMContentLoaded', function() {

    const checkAll = document.getElementById('checkAll');

    checkAll.addEventListener('change', function() {

        document.querySelectorAll('.user-checkbox').forEach(function(checkbox) {
            checkbox.checked = checkAll.checked;
        });

    });

    // Jika ada checkbox yang di-uncheck,
    // maka Check All ikut ter-uncheck
    document.querySelectorAll('.user-checkbox').forEach(function(checkbox) {

        checkbox.addEventListener('change', function() {

            const total = document.querySelectorAll('.user-checkbox').length;
            const checked = document.querySelectorAll('.user-checkbox:checked').length;

            checkAll.checked = (total === checked);

        });

    });

});
</script>
@include('admin/user/tambah')

<?php $i=1; foreach($user as $row) { ?>
<div class="modal fade" id="basicModal<?php echo $row->id_user ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">

                <h4 class="modal-title" id="myModalLabel">{{ $row->nama }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                                <?php if($row->gambar != "") { ?>
                                    <img src="{{ asset('assets/upload/user/'.$row->gambar) }}" class="img img-thumbnail" alt="{{ $row->nama; }}">
                                <?php }else{ ?>
                                    <img src="{{ asset('assets/images/profile-img.jpg') }}" alt="Profile" class="rounded-circle">
                                <?php } ?>
                            </div>
                          </div>
                    </div>
                    <div class="col-md-9">
                        <table class="table table-sm">
                            <tbody>
                                <tr>
                                    <td width="30%">Nama</td>
                                    <td>{{ $row->nama; }}</td>
                                </tr>
                                <tr>
                                    <td>Username</td>
                                    <td>{{ $row->username; }}</td>
                                </tr>
                                <tr>
                                    <td>Level Hak Akses</td>
                                    <td>{{ $row->akses_level; }}</td>
                                </tr>
                                <tr>
                                    <td>Level Menu</td>
                                    <td>{{ $row->aksesLevel->nama_akses_level ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Unit Kerja</td>
                                    <td>{{ $row->unitKerja->nama_unit_kerja ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>{{ $row->email; }}</td>
                                </tr>
                                <tr>
                                    <td>Unit Kerja</td>
                                    <td>{{ $row->username; }}</td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>
                                    	<?php echo $row->status_user == 'Aktif' ? '<span class="badge bg-success"><i class="fa fa-check-circle"></i> '.$row->status_user.'</span>' : '<span class="badge bg-danger"><i class="fa fa-times-circle"></i> '.$row->status_user.'</span>'; ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                

            </div>
             <div class="modal-footer">
                <a href="{{ asset('admin/user/edit/'.$row->id_user) }}" class="btn btn-success"><i class="fa fa-edit"  title="Edit User"></i> Update User</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php $i++; } ?>