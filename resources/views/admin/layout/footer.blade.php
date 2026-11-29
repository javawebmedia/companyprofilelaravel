</div>
                  <!-- /.card-body -->
                  <div class="card-footer text-secondary small">Page load time : {{ microtime(true) - LARAVEL_START }} detik | Versi Laravel {{ app()->version() }} | Versi PHP {{ PHP_VERSION }}</div>
                  <!-- /.card-footer-->
                </div>
                <!-- /.card -->
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">
           Made with ❤️ by <a href="https://javawebmedia.com" target="_blank" class="text-decoration-none">Java Web Media</a>
        </div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2026-{{date('Y')}}&nbsp;
          <a href="https://adminlte.io" class="text-decoration-none">{{ $konfigurasi->nama_perusahaan }}</a>.
        </strong>
        All rights reserved.
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="{{ asset('assets/admin/js/adminlte.js') }}"></script>
    <!--end::Required Plugin(AdminLTE)-->
     <script>
$(document).ready(function () {

    // ==========================================
    // DATEPICKER
    // ==========================================
    $('.tanggal').datepicker({
        dateFormat: 'dd-mm-yy',
        changeMonth: true,
        changeYear: true
    });

    $('.select2-form').select2({
        theme: 'bootstrap-5',
        width: '100%' // Memastikan lebar menyesuaikan dengan elemen Bootstrap/Form
    });

    // ==========================================
    // SELECT2 (DI LUAR MODAL)
    // ==========================================
    $('.select2').not('.modal .select2').select2({
        width: '100%',
        theme: 'bootstrap-5'
    });

    // ==========================================
    // SELECT2 (DI DALAM MODAL)
    // ==========================================
    $('.modal').on('shown.bs.modal', function () {

        $(this).find('.select2').each(function () {

            if ($(this).data('select2')) {
                $(this).select2('destroy');
            }

            $(this).select2({
                width: '100%',
                theme: 'bootstrap-5',
                dropdownParent: $(this).closest('.modal')
            });

        });

        // Datepicker di dalam modal
        $(this).find('.tanggal').datepicker({
            dateFormat: 'dd-mm-yy',
            changeMonth: true,
            changeYear: true
        });

    });

    // ==========================================
    // DATATABLES
    // ==========================================
    // fitur dasar
    $('.tabel-konten').DataTable({
        pageLength: 2000,
        lengthMenu: [
            [100, 500, 1000, 2000, -1],
            [100, 500, 1000, 2000, 'Semua']
        ],
        searching: true,
        paging: true,
        ordering: false,
        info: true,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            zeroRecords: "Data tidak ditemukan",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "›",
                previous: "‹"
            }
        }
    });

    // ada fitur ekspor
    $('#example1').DataTable({
        responsive: true,
        processing: true,

        // Paginasi
        pageLength: 250,

        lengthMenu: [
            [25, 50, 100, 250, 500, -1],
            [25, 50, 100, 250, 500, 'Semua']
        ],

        // Sorting default
        order: [[0, 'asc']],

        // Layout Bootstrap 5
        dom:
            "<'row mb-3'<'col-md-6'B><'col-md-6'f>>" +
            "<'row'<'col-12'tr>>" +
            "<'row mt-3'<'col-md-5'i><'col-md-7'p>>",

        buttons: [
            {
                extend: 'copy',
                text: '<i class="fa fa-copy"></i> Copy',
                className: 'btn btn-secondary btn-sm'
            },
            {
                extend: 'csv',
                text: '<i class="fa fa-file-csv"></i> CSV',
                className: 'btn btn-secondary btn-sm'
            },
            {
                extend: 'excel',
                text: '<i class="fa fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm'
            },
            {
                extend: 'pdf',
                text: '<i class="fa fa-file-pdf"></i> PDF',
                className: 'btn btn-danger btn-sm',
                orientation: 'landscape',
                pageSize: 'A4'
            },
            {
                extend: 'print',
                text: '<i class="fa fa-print"></i> Cetak',
                className: 'btn btn-primary btn-sm'
            }
        ],

        language: {
            search: 'Pencarian:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Data tidak ditemukan',
            paginate: {
                first: 'Awal',
                last: 'Akhir',
                next: '›',
                previous: '‹'
            }
        }
    });

});
</script>
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });

      // sweetalert2 ada di sini gais
      @if(session('sukses'))
        Swal.fire({
          title: 'Berhasil!',
          timer: 10000,
          text: @json(session('sukses')),
          icon: 'success',
          confirmButtonText: 'Terima Kasih'
        })
      @endif

      @if(session('warning'))
        Swal.fire({
          title: 'Oops!',
          timer: 10000,
          text: @json(session('warning')),
          icon: 'warning',
          confirmButtonText: 'Mohon Maaf. Silakan Coba Lagi'
        })
      @endif

      // tinymce
      // tinymce
      tinymce.init({
        selector: '.simple-editor', // Elemen target
        license_key: 'gpl',         // Deklarasi lisensi GPL
        height: 200,

        // Menentukan Toolbar & Fitur Dasar
        plugins: 'link lists code quickbars',
        toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link | code',

        // Pengaturan Toolbar Cepat (muncul saat blok teks)
        quickbars_selection_toolbar: 'bold italic | quicklink h2 h3',
        quickbars_insert_toolbar: false, // Matikan tombol sisip cepat jika hanya butuh teks dasar

        // Menjaga elemen HTML tetap rapi
        menubar: false // Menyembunyikan menu bar atas agar tampilan lebih bersih
      });


      tinymce.init({
          selector: '.tinymce-editor',
          menubar: true,
          license_key: 'gpl',
          promotion: false,
          plugins: [
              'anchor',
              'autolink',
              'charmap',
              'codesample',
              'emoticons',
              'image',
              'link',
              'lists',
              'media',
              'searchreplace',
              'table',
              'visualblocks',
              'wordcount',
              'code',
              'fullscreen'
          ],
          toolbar:
              'undo redo | blocks fontfamily fontsize | ' +
              'bold italic underline strikethrough | ' +
              'link image media table | ' +
              'align lineheight | ' +
              'numlist bullist indent outdent | ' +
              'emoticons charmap | ' +
              'code fullscreen',
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <!-- The light/dark/auto switcher ships in adminlte.js as the ColorMode
     module (since 4.1) — no page script needed. Only the no-flash snippet
     in <head> stays inline, because it must run before first paint. -->
    <!--end::Color Mode Toggle-->

    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
