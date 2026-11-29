<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konfigurasi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // Index
    public function index(Request $request)
    {
        $konfigurasi = Konfigurasi::first();
        $keywords = $request->keywords ?? '';
        $kategori = Kategori::listing($keywords, $konfigurasi->paginasi_admin);

        $data = ['title' => 'Kategori Berita',
            'kategori' => $kategori,
            'content' => 'admin/kategori/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // prosesTambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori',
            'slug_kategori' => 'required|unique:kategori',
        ]);
        // UPLOAD START
        $data = [
            'id_user'           => Session()->get('id_user'),
            'slug_kategori'     => $request->slug_kategori,
            'nama_kategori'     => $request->nama_kategori,
            'keterangan'        => $request->keterangan,
            'status_kategori'   => $request->status_kategori,
        ];

        Kategori::insert($data);

        return redirect('admin/kategori')->with(['sukses' => 'Data telah ditambah']);
    }

    // prosesEdit
    public function prosesEdit(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'slug_kategori' => 'required',
        ]);
        $data = [
            'id_user' => Session()->get('id_user'),
            'slug_kategori' => $request->slug_kategori,
            'nama_kategori' => $request->nama_kategori,
            'keterangan' => $request->keterangan,
            'status_kategori' => $request->status_kategori,
        ];
        Kategori::where('id_kategori', $request->id_kategori)->update($data);

        return redirect('admin/kategori')->with(['sukses' => 'Data telah diupdate']);
    }

    // activate
    public function activate($id_kategori)
    {
        $kategori = Kategori::where('id_kategori', $id_kategori)->orderBy('id_kategori', 'DESC')->first();
        if ($_GET['status'] == 'Disable') {
            $status_kategori = 'Non Aktif';
        } elseif ($_GET['status'] == 'Activate') {
            $status_kategori = 'Aktif';
        }
        Kategori::where('id_kategori', $id_kategori)->update([
            'id_user' => Session()->get('id_user'),
            'status_kategori' => $status_kategori,
        ]);

        return redirect('admin/kategori')->with(['sukses' => 'Data status: '.$kategori->nama_kategori.' telah diupdate']);
    }

    // Delete
    public function delete($id_kategori)
    {
        Kategori::where('id_kategori', $id_kategori)->delete();

        return redirect('admin/kategori')->with(['sukses' => 'Data telah dihapus']);
    }
}
