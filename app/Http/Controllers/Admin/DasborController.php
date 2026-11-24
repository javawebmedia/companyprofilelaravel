<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// model
use App\Models\Konfigurasi;

class DasborController extends Controller
{
    // index
    public function index()
    {
        $konfigurasi = Konfigurasi::first();
        $data = [
            'title'         => 'Halaman Dashboard',
            'konfigurasi'   => $konfigurasi,
            'content'       => 'admin/dasbor/index'
        ];
        return view("admin/layout/wrapper",$data);
    }
}
