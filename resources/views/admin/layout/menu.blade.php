<!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="{{ url('admin/dasbor') }}" class="brand-link">
            <!--begin::Brand Image-->
            <img src="{{ asset('assets/upload/image/' . $konfigurasi->icon) }}" alt="{{ $konfigurasi->naamweb }}" class="brand-image opacity-75 shadow" />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">{{ $konfigurasi->singkatan }}</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Search-->
        <div class="sidebar-search" role="search">
          <label for="sidebar-search-input" class="visually-hidden">Cari Menu...</label>
          <input type="search" id="sidebar-search-input" class="form-control form-control-sm" placeholder="Cari Menu..." autocomplete="off" data-lte-toggle="sidebar-search" data-lte-target="#navigation" />
          <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
            Menu tidak ditemukan.
          </p>
        </div>
        <!--end::Sidebar Search-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">

              <!-- Dashboard -->
              <li class="nav-item">
                <a href="{{ url('admin/dasbor') }}" class="nav-link {{ request()->is('admin/dasbor') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard</p>
                </a>
              </li>

              <!-- Berita -->
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-newspaper"></i>
                  <p>
                    Berita/Artikel
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ url('admin/berita') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Semua Berita</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('admin/berita/tambah') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tambah Berita</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('admin/kategori') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Kategori Berita</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('admin/tags') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tag Berita</p>
                    </a>
                  </li>
                  
                </ul>
              </li>

              <!-- Pengguna -->
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-people"></i>
                  <p>
                    Pengguna Sistem
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ url('admin/user') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Pengguna Sistem</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('admin/akses-level') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Level Hak Akses</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('admin/menu') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Menu Website</p>
                    </a>
                  </li>
                </ul>
              </li>

              <!-- Konfigurasi -->
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-gear"></i>
                  <p>
                    Konfigurasi
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ url('admin/konfigurasi') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Konfigurasi Umum</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('admin/konfigurasi/logo') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Logo Website</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('admin/konfigurasi/icon') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Icon Website</p>
                    </a>
                  </li>
                  
                </ul>
              </li>
              
            </ul>
            <!--end::Sidebar Menu-->

          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->

      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <h1 class="mb-0 fs-3">{{ $title }}</h1>
                <p class="mb-0">
                      Waktu server: <span id="server-time"></span>
                  </p>

                  <script>
                document.addEventListener('DOMContentLoaded', function () {

                    // Ambil waktu server dari Laravel
                    let serverTime = new Date("{{ date('Y-m-d H:i:s') }}".replace(' ', 'T'));

                    const hari = [
                        'Minggu',
                        'Senin',
                        'Selasa',
                        'Rabu',
                        'Kamis',
                        'Jumat',
                        'Sabtu'
                    ];

                    const bulan = [
                        'Januari',
                        'Februari',
                        'Maret',
                        'April',
                        'Mei',
                        'Juni',
                        'Juli',
                        'Agustus',
                        'September',
                        'Oktober',
                        'November',
                        'Desember'
                    ];

                    function updateServerTime() {

                        const namaHari = hari[serverTime.getDay()];
                        const tanggal = String(serverTime.getDate()).padStart(2, '0');
                        const namaBulan = bulan[serverTime.getMonth()];
                        const tahun = serverTime.getFullYear();

                        const jam = String(serverTime.getHours()).padStart(2, '0');
                        const menit = String(serverTime.getMinutes()).padStart(2, '0');
                        const detik = String(serverTime.getSeconds()).padStart(2, '0');

                        document.getElementById('server-time').textContent =
                            `${namaHari}, ${tanggal} ${namaBulan} ${tahun} ${jam}:${menit}:${detik}`;

                        // Tambah 1 detik
                        serverTime.setSeconds(serverTime.getSeconds() + 1);
                    }

                    // Tampilkan pertama kali
                    updateServerTime();

                    // Update setiap detik
                    setInterval(updateServerTime, 1000);

                });
                </script>
              </div>
              
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!-- Default box -->
                <div class="card">
                  
                  <div class="card-body p-4" style="min-height: 70vh;">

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