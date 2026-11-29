<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriDownload;
use App\Models\Konfigurasi;
use Illuminate\Http\Request;

class KategoriDownloadController extends Controller
{
    // Index
    public function index(Request $request)
    {
        $konfigurasi = Konfigurasi::first();
        $keywords = $request->keywords ?? '';
        $kategori_download = KategoriDownload::listing($keywords, $konfigurasi->paginasi_admin);
        $akhir = KategoriDownload::orderBy('id_kategori_download', 'DESC')->first();
        if ($akhir == null) {
            $kode = '1';
        } else {
            $kode = $akhir->id_kategori_download + 1;
        }
        if ($kode < 10) {
            $kode_kategori_download = '00'.$kode;
        } elseif ($kode < 100) {
            $kode_kategori_download = '0'.$kode;
        } elseif ($kode < 1000) {
            $kode_kategori_download = $kode;
        }

        $data = ['title' => 'Kategori Download',
            'kode_kategori_download' => $kode_kategori_download,
            'kategori_download' => $kategori_download,
            'content' => 'admin/kategori_download/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // prosesTambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'nama_kategori_download' => 'required|unique:kategori_download',
            'kode_kategori_download' => 'required|unique:kategori_download',
        ]);
        // UPLOAD START
        $data = [
            'id_user' => Session()->get('id_user'),
            'kode_kategori_download' => $request->kode_kategori_download,
            'nama_kategori_download' => $request->nama_kategori_download,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'status_kategori_download' => $request->status_kategori_download,
        ];

        KategoriDownload::insert($data);

        return redirect('admin/kategori-download')->with(['sukses' => 'Data telah ditambah']);
    }

    // prosesEdit
    public function prosesEdit(Request $request)
    {
        $request->validate([
            'nama_kategori_download' => 'required',
            'kode_kategori_download' => 'required',
        ]);
        $data = [
            'id_user' => Session()->get('id_user'),
            'kode_kategori_download' => $request->kode_kategori_download,
            'nama_kategori_download' => $request->nama_kategori_download,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'status_kategori_download' => $request->status_kategori_download,
        ];
        KategoriDownload::where('id_kategori_download', $request->id_kategori_download)->update($data);

        return redirect('admin/kategori-download')->with(['sukses' => 'Data telah diupdate']);
    }

    // activate
    public function activate($id_kategori_download)
    {
        $kategori_download = KategoriDownload::where('id_kategori_download', $id_kategori_download)->orderBy('id_kategori_download', 'DESC')->first();
        if ($_GET['status'] == 'Disable') {
            $status_kategori_download = 'Non Aktif';
        } elseif ($_GET['status'] == 'Activate') {
            $status_kategori_download = 'Aktif';
        }
        KategoriDownload::where('id_kategori_download', $id_kategori_download)->update([
            'id_user' => Session()->get('id_user'),
            'status_kategori_download' => $status_kategori_download,
        ]);

        return redirect('admin/kategori-download')->with(['sukses' => 'Data status: '.$kategori_download->nama_kategori_download.' telah diupdate']);
    }

    // Delete
    public function delete($id_kategori_download)
    {
        KategoriDownload::where('id_kategori_download', $id_kategori_download)->delete();

        return redirect('admin/kategori-download')->with(['sukses' => 'Data telah dihapus']);
    }
}
