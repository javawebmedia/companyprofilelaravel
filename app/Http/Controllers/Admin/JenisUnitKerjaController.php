<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisUnitKerja;
use App\Models\Konfigurasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
// PANGGIL INTERVENTION IMAGE
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class JenisUnitKerjaController extends Controller
{
    // Index
    public function index(Request $request)
    {
        $konfigurasi = Konfigurasi::first();
        $keywords = $request->keywords ?? '';
        $jenis_unit_kerja = JenisUnitKerja::listing($keywords, $konfigurasi->paginasi_admin);
        $akhir = JenisUnitKerja::orderBy('urutan', 'DESC')->first();
        if ($akhir == null) {
            $kode = '1';
        } else {
            $kode = $akhir->urutan + 1;
        }
        if ($kode < 10) {
            $kode_jenis_unit_kerja = '00'.$kode;
        } elseif ($kode < 100) {
            $kode_jenis_unit_kerja = '0'.$kode;
        } elseif ($kode < 1000) {
            $kode_jenis_unit_kerja = $kode;
        }

        $data = ['title' => 'Jenis Unit Kerja',
            'kode_jenis_unit_kerja' => $kode_jenis_unit_kerja,
            'kode' => $kode,
            'jenis_unit_kerja' => $jenis_unit_kerja,
            'content' => 'admin/jenis_unit_kerja/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // prosesTambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'nama_jenis_unit_kerja' => 'required|unique:jenis_unit_kerja',
            'kode_jenis_unit_kerja' => 'required|unique:jenis_unit_kerja',
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        // UPLOAD START
        $data = [
            'id_user' => Session()->get('id_user'),
            'kode_jenis_unit_kerja' => $request->kode_jenis_unit_kerja,
            'nama_jenis_unit_kerja' => $request->nama_jenis_unit_kerja,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'status_jenis_unit_kerja' => $request->status_jenis_unit_kerja,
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
        JenisUnitKerja::insert($data);

        return redirect('admin/jenis-unit-kerja')->with(['sukses' => 'Data telah ditambah']);
    }

    // prosesEdit
    public function prosesEdit(Request $request)
    {
        request()->validate([
            'nama_jenis_unit_kerja' => 'required',
            'kode_jenis_unit_kerja' => 'required',
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        $data = [
            'id_user' => Session()->get('id_user'),
            'kode_jenis_unit_kerja' => $request->kode_jenis_unit_kerja,
            'nama_jenis_unit_kerja' => $request->nama_jenis_unit_kerja,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'status_jenis_unit_kerja' => $request->status_jenis_unit_kerja,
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
            $jenis_unit_kerja = JenisUnitKerja::find($request->id_jenis_unit_kerja);
            if ($jenis_unit_kerja) {
                if (
                    ! empty($jenis_unit_kerja->gambar) &&
                    file_exists($pathAsli.$jenis_unit_kerja->gambar)
                ) {
                    unlink($pathAsli.$jenis_unit_kerja->gambar);
                }
                if (
                    ! empty($jenis_unit_kerja->gambar) &&
                    file_exists($pathThumb.$jenis_unit_kerja->gambar)
                ) {
                    unlink($pathThumb.$jenis_unit_kerja->gambar);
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
        JenisUnitKerja::where('id_jenis_unit_kerja', $request->id_jenis_unit_kerja)->update($data);

        return redirect('admin/jenis-unit-kerja')->with(['sukses' => 'Data telah diupdate']);
    }

    // activate
    public function activate($id_jenis_unit_kerja)
    {
        $jenis_unit_kerja = JenisUnitKerja::where('id_jenis_unit_kerja', $id_jenis_unit_kerja)->orderBy('id_jenis_unit_kerja', 'DESC')->first();
        if ($_GET['status'] == 'Disable') {
            $status_jenis_unit_kerja = 'Non Aktif';
        } elseif ($_GET['status'] == 'Activate') {
            $status_jenis_unit_kerja = 'Aktif';
        }
        JenisUnitKerja::where('id_jenis_unit_kerja', $id_jenis_unit_kerja)->update([
            'updated_by' => Session()->get('id_user'),
            'status_jenis_unit_kerja' => $status_jenis_unit_kerja,
        ]);

        return redirect('admin/jenis-unit-kerja')->with(['sukses' => 'Data status unit kerja: '.$jenis_unit_kerja->nama_jenis_unit_kerja.' telah diupdate']);
    }

    // Delete
    public function delete($id_jenis_unit_kerja)
    {
        JenisUnitKerja::where('id_jenis_unit_kerja', $id_jenis_unit_kerja)->delete();

        return redirect('admin/jenis-unit-kerja')->with(['sukses' => 'Data telah dihapus']);
    }
}
