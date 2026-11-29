<div class="row g-3">
  <!-- Profile sidebar -->
  <div class="col-md-3">
    <!-- About card -->
    <div class="card">
        <div class="card-header bg-light">
          <h2 class="h6 mb-0">Profil Akun</h2>
        </div>
      <div class="card-body text-center">
        <?php if($akun->gambar !="") { ?>
            <div class="rounded bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center p-1"  aria-hidden="true">
                <img src="{{ asset('assets/upload/user/'.$akun->gambar) }}" class="img img-thumbnail rounded ">
            </div>
        <?php }else{ ?>
            <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3"  style="width: 96px; height: 96px; font-size: 2rem" aria-hidden="true">
                {{ strtoupper(substr($akun->nama, 0, 2)) }}
            </div>
        <?php } ?>
      <h3 class="h5 mb-0 mt-3">{{ $akun->nama }}</h3>
      <p class="text-secondary mb-3">{{ $akun->akses_level }}</p>
      <ul class="list-group list-group-flush text-start small">
        <li class="list-group-item d-flex justify-content-between px-0">
          <span class="text-secondary">Email</span>
          <span class="fw-semibold">{{ $akun->email }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between px-0">
          <span class="text-secondary">Username</span>
          <span class="fw-semibold">{{ $akun->username }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between px-0">
          <span class="text-secondary">Tanggal Update</span>
          <span class="fw-semibold">{{ $akun->tanggal }}</span>
        </li>
      </ul>
      <p class="mt-3">
          <a href="{{ url('admin/akun/logs') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1" aria-hidden="true"></i>
            Log Aktivitas
          </a>
          <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
                <i class="fa-solid fa-images"></i> Update Foto
            </button>
      </p>
    </div>
  </div>
    
</div>
<!-- Profile sidebar -->
  <div class="col-md-9">
    <!-- About card -->
    <!-- About card -->
    <div class="card">
        <div class="card-header bg-light">
          <h2 class="h6 mb-0">Update Profil</h2>
        </div>
      <div class="card-body">
        <form action="{{ url('admin/akun/proses') }}" method="POST">
            @csrf
            <input type="hidden" name="id_user" value="{{ $akun->id_user }}">
            <div class="mb-3 row">
                <label for="nama" class="form-label col-md-3">Nama</label>
                <div class="col-md-9">
                    <input type="text" class="form-control" id="nama" name="nama" value="{{ $akun->nama }}" required>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="email" class="form-label col-md-3">Email</label>
                <div class="col-md-9">
                    <input type="email" class="form-control" id="email" name="email" value="{{ $akun->email }}" required>
                </div>  
            </div>

            <div class="mb-3 row">
                <label for="username" class="form-label col-md-3">Username</label>
                <div class="col-md-9">
                    <input type="text" class="form-control disabled bg-info-subtle" id="username" name="username" value="{{ $akun->username }}" readonly required>
                    <small class="text-secondary">Username tidak dapat diubah.</small>
                </div>
            </div>

            <div class="mb-3 row">
                <label for="username" class="form-label col-md-3">Level Hak Akses</label>
                <div class="col-md-9">
                    <input type="text" class="form-control disabled bg-info-subtle" id="akses_level" name="akses_level" value="{{ $akun->akses_level }}" readonly required>
                    <small class="text-secondary">Level hak akses tidak dapat diubah.</small>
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

             <div class="mb-3 row">
                <label for="username" class="form-label col-md-3"></label>
                <div class="col-md-9">
                    <button type="reset" class="btn btn-secondary me-2">Reset</button>
                    <button type="submit" class="btn btn-primary">Update Profil</button>
                </div>
             </div>
        </form>
      </div>
  </div>
  </div>
</div>

<form action="{{ url('admin/akun/update-foto') }}" enctype="multipart/form-data" method="post">
    @csrf
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Update Foto</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

            <div class="row mb-3 text-center p-3 bg-light">
                <div class="img img-thumbnail rounded mt-3 mb-3" id="gambar-baru">Preview Gambar</div>
            </div>

            <div class="mb-3 row">
                <label for="parent_id" class="form-label col-md-3">Unggah Foto</label>
                <div class="col-md-9">
                    <input type="file" name="gambar" id="gambar" value="" class="form-control" required>
                    <small class="text-warning">Format: jpg, png, gif, jpeg. Ukuran maksimal 2MB.</small>
                </div>
            </div>   

             
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
        </div>
    </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputGambar = document.getElementById('gambar');
    const preview      = document.getElementById('gambar-baru');

    inputGambar.addEventListener('change', function (e) {

        const file = e.target.files[0];

        if (!file) {
            preview.innerHTML = '';
            return;
        }


        // ==========================
        // Check tipe file
        // ==========================
        const allowedType = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/jpg'
        ];

        if (!allowedType.includes(file.type)) {

            Swal.fire({
                icon: 'error',
                title: 'File tidak valid',
                text: 'File harus berupa gambar (jpg, jpeg, png, gif).'
            });

            inputGambar.value = '';
            preview.innerHTML = '';

            return;
        }


        // ==========================
        // Check ukuran file 2MB
        // ==========================
        const maxSize = 2 * 1024 * 1024; // 2MB

        if (file.size > maxSize) {

            Swal.fire({
                icon: 'warning',
                title: 'Ukuran terlalu besar',
                text: 'Ukuran gambar maksimal 2MB.'
            });

            inputGambar.value = '';
            preview.innerHTML = '';

            return;
        }


        // ==========================
        // Preview gambar
        // ==========================
        const reader = new FileReader();

        reader.onload = function(event) {

            preview.innerHTML = `
                <img src="${event.target.result}" class="img-fluid rounded mb-3 mt-3">
            `;

        };


        reader.readAsDataURL(file);

    });

});
</script>
