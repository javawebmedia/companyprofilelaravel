<main class="login-box rounded" style="min-width: 30%;">
      
      <!-- /.login-logo -->
      <div class="card">
        <div class="card-body login-card-body">

          <div class="text-center">
            <img src="{{  url('assets/upload/image/'.$konfigurasi->logo) }}" class="w-50 mb-2 rounded-3">
          </div>
          <hr>
          <h1 class="login-logo">
            <a href="{{ url('/') }}"><b>{{ $title }}</b></a>
          </h1>
          
          <p class="login-box-msg">Masukkan username dan password</p>

          <?php if(!empty(session('username'))) { ?>
            <div class="alert alert-warning">
              Hai <strong>{{ session('username') }}</strong>, Anda sudah login.
              <br>Silakan kembali ke halaman <a href="{{ url('admin/dasbor') }}" class="text-decoration-none">Dashboard</a> atau <a href="{{ url('logout') }}" class="text-decoration-none">Logout</a>.
            </div>
          <?php }else{ ?>
          
          @if ($errors->any())
              <div class="alert alert-danger">
                  <strong>Terdapat kesalahan pada form:</strong>
                  <ul class="mb-0 mt-2">
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
          @endif

          <form action="{{ url('proses-login') }}" method="post">
          @csrf

            <label for="loginEmail">Username</label>
            <div class="input-group mb-3">
              <input id="username" type="username" name="username" class="form-control" placeholder="Username" />
              <div class="input-group-text">
                <span class="bi bi-person-fill"></span>
              </div>
            </div>
            <label for="loginPassword">Password</label>
            <div class="input-group mb-3">
              <input id="loginPassword" type="password" name="password" class="form-control" placeholder="Password"/>
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <!--begin::Row-->
            <div class="row">
              <div class="col-8">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                  <label class="form-check-label" for="flexCheckDefault"> Ingat Saya</label>
                </div>
              </div>
              <!-- /.col -->
              <div class="col-4">
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary">Login</button>
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </form>

          <?php } ?>

         <hr>
          <p class="mb-1 text-center text-secondary">
            Kembali ke <a href="{{ url('/')}}" class="text-decoration-none text-primary">Beranda</a> | Lupa password? <a href="{{ url('reset')}}" class="text-decoration-none text-primary">Reset</a>
          </p>
          
        </div>
        <!-- /.login-card-body -->
      </div>
    </main>
    <!-- /.login-box -->