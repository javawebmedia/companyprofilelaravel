<form action="{{ url('admin/user/proses-tambah') }}" enctype="multipart/form-data" method="post" accept-charset="utf-8">
	@csrf
	
	<!-- Modal -->
	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-lg">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pengguna Baru</h1>
	        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      </div>
	      <div class="modal-body">
	        
	        <div class="form-group row mb-3">
				<label class="col-sm-3 control-label text-right">Status User</label>
				<div class="col-sm-9">
					<div class="form-check">
		              <input class="form-check-input" type="radio" name="status_user" id="gridRadios1" value="Aktif" {{ old('status_user', 'Aktif') == 'Aktif' ? 'checked' : '' }}>
		              <label class="form-check-label" for="gridRadios1">
		                Aktif
		              </label>
		            </div>
		            <div class="form-check">
		              <input class="form-check-input" type="radio" name="status_user" id="gridRadios2" value="Non Aktif" {{ old('status_user', 'Aktif') == 'Non Aktif' ? 'checked' : '' }}>
		              <label class="form-check-label" for="gridRadios2">
		                Non Aktif
		              </label>
		            </div>
				</div>
			</div>

			<div class="form-group row mb-3">
				<label class="col-sm-3 control-label text-right">Nama lengkap</label>
				<div class="col-sm-9">
					<input type="text" name="nama" class="form-control" placeholder="Nama lengkap" value="{{ old('nama') }}" required>
				</div>
			</div>

			<div class="form-group row mb-3">
				<label class="col-sm-3 control-label text-right">Email</label>
				<div class="col-sm-9">
					<input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
				</div>
			</div>				

			<div class="form-group row mb-3">
				<label class="col-sm-3 control-label text-right">Username</label>
				<div class="col-sm-9">
					<input type="text" name="username" class="form-control" placeholder="Username" value="{{ old('username') }}" required>
				</div>
			</div>

			<div class="mb-3 row">
                <label for="password" class="form-label col-md-3">Password Baru</label>
                <div class="col-md-9">
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" minlength="8" maxlength="32" placeholder="Password" required>

                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <small class="text-danger">Password minimal 8 karakter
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
			            <option value="User-Pusat" {{ old('akses_level') == 'User-Pusat' ? 'selected' : '' }}>User Pusat</option>
			            <option value="Pimpinan-Pusat" {{ old('akses_level') == 'Pimpinan-Pusat' ? 'selected' : '' }}>Pimpinan Pusat</option>
			            <option value="Admin-Unit" {{ old('akses_level') == 'Admin-Unit' ? 'selected' : '' }}>Admin Unit Kerja</option>
			            <option value="Pimpinan-Unit" {{ old('akses_level') == 'Pimpinan-Unit' ? 'selected' : '' }}>Pimpinan Unit Kerja</option>
			        </select>
			    </div>
			</div>

			<div class="form-group row mb-3">
			    <label class="col-sm-3 control-label text-right">Unit Kerja</label>
			    <div class="col-sm-9">
			        <select name="id_unit_kerja" class="form-control" id="id_unit_kerja">
			            <option value="">Pilih Unit Kerja</option>
			            <?php foreach($unit_kerja as $row) { ?>
			                <option value="{{ $row->id_unit_kerja }}" data-level="Admin-Unit,User-Unit,Pimpinan-Unit"  {{ old('id_unit_kerja') == $row->id_unit_kerja ? 'selected' : '' }}>
			                    <?= $row->nama_unit_kerja ?>
			                </option>
			            <?php } ?>
			        </select>
			    </div>
			</div>

			<script>
				$(function () {

				    const $aksesLevel = $('#akses_level');
				    const $unitKerja  = $('#id_unit_kerja');

				    // Simpan semua option asli
				    const originalOptions = $unitKerja.html();

				    function filterUnitKerja() {

				        const selectedLevel = $aksesLevel.val();

				        // Kembalikan seluruh option
				        $unitKerja.html(originalOptions);

				        // Filter option
				        $unitKerja.find('option').each(function () {

				            const level = $(this).data('level');

				            // Biarkan option default
				            if (!level) {
				                return;
				            }

				            const levels = level.toString().split(',');

				            if (!levels.includes(selectedLevel)) {
				                $(this).remove();
				            }
				        });

				        // Reset pilihan
				        $unitKerja.val('');
				    }

				    $aksesLevel.on('change', filterUnitKerja);

				    // Jalankan pertama kali
				    filterUnitKerja();

				});
				</script>

			<div class="form-group row mb-3">
				<label class="col-sm-3 control-label text-right">Level Kelompok Menu</label>
				<div class="col-sm-9">
					<select name="id_akses_level" class="form-control" id="id_akses_level">
						<option value="">Pilih Kelompok Menu</option>
						<?php foreach($akses_level as $row) { ?>
							<option value="<?php echo $row->id_akses_level ?>" {{ old('id_akses_level') == $row->id_akses_level ? 'selected' : '' }}><?php echo $row->nama_akses_level ?></option>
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
