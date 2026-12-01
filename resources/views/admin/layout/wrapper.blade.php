<?php
use App\Models\Konfigurasi;
use App\Models\MenuAkses;
$konfigurasi    = Konfigurasi::first();
$id_akses_level = session()->get('id_akses_level');
$mainMenu       = MenuAkses::menuAksesLevel($id_akses_level);
?>
@include('admin/layout/head')
@include('admin/layout/header')
@include('admin/layout/menu')
@include($content)
@include('admin/layout/footer')