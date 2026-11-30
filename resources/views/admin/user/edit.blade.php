<form action="{{ url('admin/user/proses-edit') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
	@csrf

<input type="hidden" name="id_user" value="{{ $user->id_user }}">

<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                <?php if($user->gambar != "") { ?>
                    <img src="{{ asset('assets/upload/user/'.$user->gambar) }}" class="img img-thumbnail" alt="{{ $user->nama; }}">
                <?php }else{ ?>
                    <img src="{{ asset('assets/images/profile-img.jpg') }}" alt="Profile" class="rounded-circle">
                <?php } ?>
            </div>
          </div>
    </div>
    <div class="col-md-9">	        
		<div class="form-group row mb-3">
			<label class="col-sm-3 control-label text-right">Status User</label>
			<div class="col-sm-9">
				<div class="form-check">
		          <input class="form-check-input" type="radio" name="status_user" id="gridRadios1" value="Aktif" {{ old('status_user', $user->status_user) == 'Aktif' ? 'checked' : '' }}>
		          <label class="form-check-label" for="gridRadios1">
		            Aktif
		          </label>
		        </div>
		        <div class="form-check">
		          <input class="form-check-input" type="radio" name="status_user" id="gridRadios2" value="Non Aktif" {{ old('status_user', $user->status_user) == 'Non Aktif' ? 'checked' : '' }}>
		          <label class="form-check-label" for="gridRadios2">
		            Non Aktif
		          </label>
		        </div>
			</div>
		</div>

		<div class="form-group row mb-3">
			<label class="col-sm-3 control-label text-right">Nama lengkap</label>
			<div class="col-sm-9">
				<input type="text" name="nama" class="form-control" placeholder="Nama lengkap" value="{{ old('nama',$user->nama) }}" required>
			</div>
		</div>

		<div class="form-group row mb-3">
			<label class="col-sm-3 control-label text-right">Email</label>
			<div class="col-sm-9">
				<input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email',$user->email) }}" required>
			</div>
		</div>				

		<div class="form-group row mb-3">
			<label class="col-sm-3 control-label text-right">Username</label>
			<div class="col-sm-9">
				<input type="text" name="username" class="form-control" placeholder="Username" value="{{ old('username',$user->username) }}" required>
			</div>
		</div>

		<div class="mb-3 row">
                <label for="password" class="form-label col-md-3">Password Baru</label>
                <div class="col-md-9">
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" maxlength="32" placeholder="Password baru.">

                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <small class="text-danger">
                            Kosongkan jika tidak ingin mengganti password.
                            Password minimal 8 karakter dan maksimal 32 karakter.
                        </small>
                        <small id="passwordCounter" class="text-muted">
                            0 / 32 karakter
                        </small>
                    </div>
                </div>
            </div>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const passwordInput = document.getElementById('password');
                const toggleButton = document.getElementById('togglePassword');
                const icon = toggleButton.querySelector('i');
                const counter = document.getElementById('passwordCounter');
                // Show / Hide Password
                toggleButton.addEventListener('click', function() {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    icon.classList.remove('fa-eye', 'fa-eye-slash');
                    icon.classList.add(isPassword ? 'fa-eye-slash' : 'fa-eye');
                });
                // Counter karakter
                passwordInput.addEventListener('input', function() {
                    const length = this.value.length;
                    counter.textContent = `${length} / 32 karakter`;
                    if(length === 0) {
                        counter.className = 'text-muted';
                    } else if(length < 8) {
                        counter.className = 'text-warning';
                    } else {
                        counter.className = 'text-success';
                    }
                });
            });
            </script>


		<div class="form-group row mb-3">
		    <label class="col-sm-3 control-label text-right">Level Hak Akses</label>

		    <div class="col-sm-9">
		        <select name="akses_level" class="form-control" id="akses_level">
		            <option value="Admin">Admin</option>
		            <option value="User-Pusat" {{ old('akses_level', $user->akses_level) == 'User-Pusat' ? 'selected' : '' }}>User Pusat</option>
		            <option value="Pimpinan-Pusat" {{ old('akses_level', $user->akses_level) == 'Pimpinan-Pusat' ? 'selected' : '' }}>Pimpinan Pusat</option>
		            <option value="Admin-Unit" {{ old('akses_level', $user->akses_level) == 'Admin-Unit' ? 'selected' : '' }}>Admin Unit Kerja</option>
		            <option value="Pimpinan-Unit" {{ old('akses_level', $user->akses_level) == 'Pimpinan-Unit' ? 'selected' : '' }}>Pimpinan Unit Kerja</option>
		        </select>
		    </div>
		</div>

		<div class="form-group row mb-3">
		    <label class="col-sm-3 control-label text-right">Unit Kerja</label>
		    <div class="col-sm-9">
		        <select name="id_unit_kerja" class="form-control select2" id="id_unit_kerja">
		            <option value="">Pilih Unit Kerja</option>
		            <?php foreach($unit_kerja as $row) { ?>
		                <option value="<?= $row->id_unit_kerja ?>" data-level="Admin-Unit,User-Unit,Pimpinan-Unit"  {{ old('id_unit_kerja', $user->id_unit_kerja) == $row->id_unit_kerja ? 'selected' : '' }}>
		                    <?= $row->nama_unit_kerja ?>
		                </option>
		            <?php } ?>
		        </select>
		    </div>
		</div>


		<div class="form-group row mb-3">
			<label class="col-sm-3 control-label text-right">Level Kelompok Menu</label>
			<div class="col-sm-9">
				<select name="id_akses_level" class="form-control" id="id_akses_level">
					<option value="">Pilih Kelompok Menu</option>
					<?php foreach($akses_level as $row) { ?>
						<option value="<?php echo $row->id_akses_level ?>"  {{ old('id_akses_level', $user->id_akses_level) == $row->id_akses_level ? 'selected' : '' }}><?php echo $row->nama_akses_level ?></option>
					<?php } ?>
				</select>
			</div>
		</div>

		<div class="form-group row mb-3">
			<label class="col-sm-3 control-label text-right">Upload foto profil</label>
			<div class="col-sm-9">
				<input type="file" name="gambar" class="form-control" placeholder="Upload Foto" value="{{ old('gambar') }}">
			</div>
		</div>

		 <div class="row mb-3">
			<label class="col-md-3"></label>
			<div class="col-md-9">
				<a href="{{ url('admin/user') }}" class="btn btn-secondary">Kembali</a>
				<button type="submit" name="submit" value="tambah" class="btn btn-primary">Simpan Data</button>
			</div>
		</div>
	</div>
</div>
</form>