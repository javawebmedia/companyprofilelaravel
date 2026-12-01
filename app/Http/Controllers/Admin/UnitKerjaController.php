<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisUnitKerja;
use App\Models\Konfigurasi;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
// PANGGIL INTERVENTION IMAGE
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class UnitKerjaController extends Controller
{
    // Index
    public function index(Request $request)
    {
        $konfigurasi = Konfigurasi::first();
        $jenis_unit_kerja = JenisUnitKerja::orderBy('nama_jenis_unit_kerja', 'DESC')->get();
        $keywords = $request->keywords ?? '';
        $unit_kerja = UnitKerja::listing($keywords, $konfigurasi->paginasi_admin);
        $akhir = UnitKerja::orderBy('urutan', 'DESC')->first();
        if ($akhir == null) {
            $kode = '1';
        } else {
            $kode = $akhir->urutan + 1;
        }
        if ($kode < 10) {
            $kode_unit_kerja = '00'.$kode;
        } elseif ($kode < 100) {
            $kode_unit_kerja = '0'.$kode;
        } elseif ($kode < 1000) {
            $kode_unit_kerja = $kode;
        }

        $data = ['title' => 'Unit Kerja',
            'unit_kerja' => $unit_kerja,
            'kode_unit_kerja' => $kode_unit_kerja,
            'kode' => $kode,
            'jenis_unit_kerja' => $jenis_unit_kerja,
            'content' => 'admin/unit_kerja/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // Index
    public function edit($id_unit_kerja)
    {
        $jenis_unit_kerja = JenisUnitKerja::orderBy('id_jenis_unit_kerja', 'DESC')->get();
        $unit_kerja = UnitKerja::where('id_unit_kerja', $id_unit_kerja)->orderBy('id_unit_kerja', 'DESC')->first();

        $data = ['title' => 'Edit Unit Kerja',
            'unit_kerja' => $unit_kerja,
            'jenis_unit_kerja' => $jenis_unit_kerja,
            'content' => 'admin/unit_kerja/edit',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // Proses
    public function proses(Request $request)
    {
        $site = DB::table('konfigurasi')->first();
        website('user_log');
        // PROSES HAPUS MULTIPLE
        if (isset($_POST['hapus'])) {
            $id_unit_kerjanya = $request->id_unit_kerja;
            for ($i = 0; $i < count($id_unit_kerjanya); $i++) {
                UnitKerja::where('id_unit_kerja', $id_unit_kerjanya[$i])->delete();
            }

            return redirect('admin/unit-kerja')->with(['sukses' => 'Data telah dihapus']);
            // PROSES SETTING DRAFT
        }
    }

    // prosesTambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'nama_unit_kerja' => 'required|unique:unit_kerja',
            'kode_unit_kerja' => 'required|unique:unit_kerja',
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        // UPLOAD START
        $data = [
            'id_user' => Session()->get('id_user'),
            'id_jenis_unit_kerja' => $request->id_jenis_unit_kerja,
            'kode_unit_kerja' => $request->kode_unit_kerja,
            'nama_unit_kerja' => $request->nama_unit_kerja,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'status_unit_kerja' => $request->status_unit_kerja,
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $namaFile = Str::slug($filename, '-').'-'.time().'.'.$file->getClientOriginalExtension();
            // Folder tujuan
            $pathAsli = base_path('./assets/upload/unit_kerja/');
            $pathThumb = base_path('./assets/upload/unit_kerja/thumbs/');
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
        UnitKerja::insert($data);

        return redirect('admin/unit-kerja')->with(['sukses' => 'Data telah ditambah']);
    }

    // prosesEdit
    public function prosesEdit(Request $request)
    {
        $request->validate([
            'nama_unit_kerja' => 'required',
            'kode_unit_kerja' => 'required',
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        $data = [
            'id_user' => Session()->get('id_user'),
            'id_jenis_unit_kerja' => $request->id_jenis_unit_kerja,
            'kode_unit_kerja' => $request->kode_unit_kerja,
            'nama_unit_kerja' => $request->nama_unit_kerja,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'status_unit_kerja' => $request->status_unit_kerja,
        ];

        // Upload gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = pathinfo(
                $file->getClientOriginalName(),
                PATHINFO_FILENAME
            );
            $namaFile = Str::slug($filename, '-').'-'.time().'.'.$file->getClientOriginalExtension();
            $pathAsli = base_path('./assets/upload/unit_kerja/');
            $pathThumb = base_path('./assets/upload/unit_kerja/thumbs/');
            // Buat folder jika belum ada
            if (! is_dir($pathAsli)) {
                mkdir($pathAsli, 0755, true);
            }
            if (! is_dir($pathThumb)) {
                mkdir($pathThumb, 0755, true);
            }
            // Hapus file lama
            $unit_kerja = UnitKerja::find($request->id_unit_kerja);
            if ($unit_kerja) {
                if (
                    ! empty($unit_kerja->gambar) &&
                    file_exists($pathAsli.$unit_kerja->gambar)
                ) {
                    unlink($pathAsli.$unit_kerja->gambar);
                }
                if (
                    ! empty($unit_kerja->gambar) &&
                    file_exists($pathThumb.$unit_kerja->gambar)
                ) {
                    unlink($pathThumb.$unit_kerja->gambar);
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
        UnitKerja::where('id_unit_kerja', $request->id_unit_kerja)->update($data);

        return redirect('admin/unit-kerja')->with(['sukses' => 'Data telah diupdate']);
    }

    // activate
    public function activate($id_unit_kerja)
    {
        $unit_kerja = UnitKerja::where('id_unit_kerja', $id_unit_kerja)->orderBy('id_unit_kerja', 'DESC')->first();
        if ($_GET['status'] == 'Disable') {
            $status_unit_kerja = 'Non Aktif';
        } elseif ($_GET['status'] == 'Activate') {
            $status_unit_kerja = 'Aktif';
        }
        UnitKerja::where('id_unit_kerja', $id_unit_kerja)->update([
            'updated_by' => Session()->get('id_user'),
            'status_unit_kerja' => $status_unit_kerja,
        ]);

        return redirect('admin/unit-kerja')->with(['sukses' => 'Data status unit kerja: '.$unit_kerja->nama_unit_kerja.' telah diupdate']);
    }

    // aktif    
    public function scopeAktif($query)
    {
        return $query->where('status_unit_kerja', 'Aktif')->orderBy('nama_unit_kerja', 'ASC');
    }

    // Delete
    public function delete($id_unit_kerja)
    {
        UnitKerja::where('id_unit_kerja', $id_unit_kerja)->delete();

        return redirect('admin/unit-kerja')->with(['sukses' => 'Data telah dihapus']);
    }
}
