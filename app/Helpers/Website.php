<?php

use Illuminate\Support\Facades\DB;

// use Session;

function website($perintah = '')
{
    // Load model
    $site = DB::table('konfigurasi')->first();
    // User
    if ($perintah == 'lengkap') {
        $hasil = $site->namaweb.' | '.$site->tagline;
    } elseif ($perintah == 'tagline') {
        $hasil = $site->tagline;
    } elseif ($perintah == 'singkatan') {
        $hasil = $site->singkatan;
    } elseif ($perintah == 'nama_singkat') {
        $hasil = $site->nama_singkat;
    } elseif ($perintah == 'logo') {
        $hasil = $site->logo;
    } elseif ($perintah == 'icon') {
        $hasil = $site->icon;
    } elseif ($perintah == 'cek_login') {
        if (Session()->has('username')) {
        } else {
            return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);
        }
    } elseif ($perintah == 'cek_admin') {
    } elseif ($perintah == 'user_log') {
        $hasil = DB::table('user_logs')->insert([
            'id_user' => Session()->get('id_user'),
            'ip_address' => request()->ip(),
            'username' => Session()->get('username'),
            'url' => url()->current(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'],
        ]);
    } else {
        $hasil = $site->namaweb;
    }

    // Output
    return $hasil;
}
