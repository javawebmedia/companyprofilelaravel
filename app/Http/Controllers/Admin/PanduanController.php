<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\KategoriDownload;
// panggil model
use App\Models\Konfigurasi;
use App\Models\TahunKinerja;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PanduanController extends Controller
{
    // index
    public function index(Request $request)
    {
        $konfigurasi = Konfigurasi::first();
        $keywords = $request->keywords ?? '';
        $kategori_download = KategoriDownload::orderBy('nama_kategori_download', 'ASC')->get();
        $download = Download::published($keywords, $konfigurasi->paginasi_admin);

        $data = ['title' => 'Panduan dan Buku Manual Penggunaan Website',
            'download' => $download,
            'kategori_download' => $kategori_download,
            'content' => 'admin/panduan/index',
        ];

        return view('admin/layout/wrapper', $data);
    }


    // unduh
    public function unduh($kode_download)
    {
        $download = Download::where('kode_download', $kode_download)->orderBy('kode_download', 'DESC')->first();
        $pathToFile = base_path('./assets/upload/file/'.$download->gambar);
        if (file_exists($pathToFile)) {
            Download::where('kode_download', $kode_download)->update(['hits' => $download->hits + 1]);

            return response()->download($pathToFile, $download->gambar);
        } else {
            return back()->with('error', 'File tidak ditemukan. Proses mengunduh gagal!');
        }
    }
}
