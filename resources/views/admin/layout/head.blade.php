
<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ $title }}</title>
    <!--icon-->
    <link rel="shortcut icon" href="{{  url('assets/upload/image/'.$konfigurasi->icon) }}">
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        // Applications with their own theming opt out of AdminLTE's color mode
        // entirely, here as well as in the bundle.
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        // Mirror the precedence in color-mode.ts: the visitor's stored choice
        // wins, then a theme this page declared itself, then the OS preference.
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        // Flag values computed here, so the bundle does not mistake them for a
        // theme the page declared and stop following the OS preference.
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->
    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->
    <!--begin::Primary Meta Tags-->
    <meta name="title" content="{{ $konfigurasi->nama_website }}" />
    <meta name="author" content="{{ $konfigurasi->nama_website }}" />
    <meta name="description" content="{{ $konfigurasi->deskripsi }}"/>
    <meta name="keywords" content="{{ $konfigurasi->meta_keyword }}"/>
    <!--end::Primary Meta Tags-->
    <!--begin::Accessibility Features-->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="{{ asset('assets/admin/css/adminlte.css') }}" as="style" />
    <!--end::Accessibility Features-->
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css" integrity="sha256-VzMk9RVNVApO0cXfOO7il3dD8OPyu0aDyyLDd8EEGk8=" crossorigin="anonymous" media="print" onload="this.media = 'all'" />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/styles/overlayscrollbars.min.css" crossorigin="anonymous"/>
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" crossorigin="anonymous"/>
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/adminlte.css') }}" />
    <!--end::Required Plugin(AdminLTE)-->
    <!-- sweetalert2 -->
    <link rel="stylesheet" href="{{ asset('assets/sweetalert/sweetalert2.min.css') }}" />
    <script src="{{ asset('assets/sweetalert/sweetalert2.all.min.js') }}"></script>
    <!-- end sweetalert2 -->
    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ asset('assets/fontawesome-free/css/all.min.css') }}">
    <!-- end fontawesome -->
    <!-- TinyMCE -->
    <script src="{{ asset('assets/tinymce/js/tinymce/tinymce.min.js') }}"></script>
    <!-- end TinyMCE -->
    <!-- dropzone -->
    <script src="{{ url('assets/dropzone/dropzone.min.js') }}"></script>
    <link rel="stylesheet" href="{{ url('assets/dropzone/dropzone.min.css') }}" type="text/css" />
    <!-- end dropzone -->
    <!-- jquey -->
    <script src="{{ asset('assets/jquery/jquery-4.1.0.js') }}"></script>
    <script src="{{ asset('assets/jquery/jquery-ui.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/jquery/jquery-ui.min.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.2.0/dist/css/select2.min.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.2.0/dist/js/select2.min.js"></script>
    <!-- end jquey -->
    <!-- Datatables -->
    <link rel="stylesheet" href="{{ asset('assets/datatables/dataTables.min.css') }}" />
    <script src="{{ asset('assets/datatables/dataTables.min.js') }}"></script>
    <!-- end Datatables -->
    <style>
      #ui-datepicker-div {
          z-index: 999999 !important;
      }
    </style>
  </head>
  <!--end::Head-->

  <!--begin::Body-->
  <body class="layout-fixed fixed-header fixed-footer sidebar-expand-lg bg-body-tertiary">