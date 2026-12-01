<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\Konfigurasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
// PANGGIL INTERVENTION IMAGE
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class GaleriController extends Controller
{
    // Index
    public function index(Request $request)
    {
        $konfigurasi = Konfigurasi::first();
        $keywords = $request->keywords ?? '';
        $galeri = Galeri::listing($keywords, $konfigurasi->paginasi_admin);

        $data = ['title' => 'Galeri dan Banner',
            'galeri' => $galeri,
            'content' => 'admin/galeri/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // prosesTambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'nama_galeri' => 'required|unique:galeri',
            'link_galeri' => 'required|unique:galeri',
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        // UPLOAD START
        $data = [
            'id_user' => Session()->get('id_user'),
            'link_galeri' => $request->link_galeri,
            'nama_galeri' => $request->nama_galeri,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'status_galeri' => $request->status_galeri,
            'text_link_galeri' => $request->text_link_galeri,
            'jenis_galeri' => $request->jenis_galeri,
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $namaFile = Str::slug($filename, '-').'-'.time().'.'.$file->getClientOriginalExtension();
            // Folder tujuan
            $pathAsli = base_path('./assets/upload/image/');
            $pathThumb = base_path('./assets/upload/image/thumbs/');
            // Pastikan folder ada
            if (! file_exists($pathAsli)) {
                mkdir($pathAsli, 0755, true);
            }
            if (! file_exists($pathThumb)) {
                mkdir($pathThumb, 0755, true);
            }
            // Intervention Image v3
            $manager = ImageManager::usingDriver(Driver::class);
            $image = $manager->decode($request->file('gambar'));
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['gambar'] = $namaFile;
        }
        Galeri::insert($data);

        return redirect('admin/galeri')->with(['sukses' => 'Data telah ditambah']);
    }

    // prosesEdit
    public function prosesEdit(Request $request)
    {
        request()->validate([
            'nama_galeri' => 'required',
            'link_galeri' => 'required',
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        $data = [
            'id_user' => Session()->get('id_user'),
            'link_galeri' => $request->link_galeri,
            'nama_galeri' => $request->nama_galeri,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'status_galeri' => $request->status_galeri,
            'text_link_galeri' => $request->text_link_galeri,
            'jenis_galeri' => $request->jenis_galeri,
        ];
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = pathinfo(
                $file->getClientOriginalName(),
                PATHINFO_FILENAME
            );
            $namaFile = Str::slug($filename, '-').'-'.time().'.'.$file->getClientOriginalExtension();
            $pathAsli = base_path('./assets/upload/image/');
            $pathThumb = base_path('./assets/upload/image/thumbs/');
            // Buat folder jika belum ada
            if (! is_dir($pathAsli)) {
                mkdir($pathAsli, 0755, true);
            }
            if (! is_dir($pathThumb)) {
                mkdir($pathThumb, 0755, true);
            }
            // Hapus file lama
            $galeri = Galeri::find($request->id_galeri);
            if ($galeri) {
                if (
                    ! empty($galeri->gambar) &&
                    file_exists($pathAsli.$galeri->gambar)
                ) {
                    unlink($pathAsli.$galeri->gambar);
                }
                if (
                    ! empty($galeri->gambar) &&
                    file_exists($pathThumb.$galeri->gambar)
                ) {
                    unlink($pathThumb.$galeri->gambar);
                }
            }
            // Intervention Image v4
            $manager = ImageManager::usingDriver(Driver::class);
            $image = $manager->decode($file);
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['gambar'] = $namaFile;
        }
        Galeri::where('id_galeri', $request->id_galeri)->update($data);

        return redirect('admin/galeri')->with(['sukses' => 'Data telah diupdate']);
    }

    // activate
    public function activate($id_galeri)
    {
        $galeri = Galeri::where('id_galeri', $id_galeri)->orderBy('id_galeri', 'DESC')->first();
        if ($_GET['status'] == 'Disable') {
            $status_galeri = 'Non Aktif';
        } elseif ($_GET['status'] == 'Activate') {
            $status_galeri = 'Aktif';
        }
        Galeri::where('id_galeri', $id_galeri)->update([
            'updated_by' => Session()->get('id_user'),
            'status_galeri' => $status_galeri,
        ]);

        return redirect('admin/galeri')->with(['sukses' => 'Data status unit kerja: '.$galeri->nama_galeri.' telah diupdate']);
    }

    // Delete
    public function delete($id_galeri)
    {
        Galeri::where('id_galeri', $id_galeri)->delete();

        return redirect('admin/galeri')->with(['sukses' => 'Data telah dihapus']);
    }
}
