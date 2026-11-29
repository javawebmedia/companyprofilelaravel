<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesLevel;
use App\Models\Konfigurasi;
// panggil model
use Illuminate\Http\Request;
// end panggil model
// PANGGIL INTERVENTION IMAGE
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class KonfigurasiController extends Controller
{
    // index
    public function index()
    {
        $site = Konfigurasi::first();
        $data = ['title' => 'Konfigurasi Aplikasi',
            'site' => $site,
            'content' => 'admin/konfigurasi/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // logo
    public function logo()
    {
        $site = Konfigurasi::first();
        $data = ['title' => 'Update Logo',
            'site' => $site,
            'content' => 'admin/konfigurasi/logo',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // logoLaporan
    public function logoLaporan()
    {
        $site = Konfigurasi::first();
        $data = ['title' => 'Update Logo untuk Laporan',
            'site' => $site,
            'content' => 'admin/konfigurasi/logo-laporan',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // logo
    public function profil()
    {
        $site = Konfigurasi::first();

        $data = ['title' => 'Profil '.$site->namaweb,
            'site' => $site,
            'content' => 'admin/konfigurasi/profil',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // banner
    public function banner()
    {
        $site = Konfigurasi::first();

        $data = ['title' => 'Update Gambar Banner',
            'site' => $site,
            'content' => 'admin/konfigurasi/banner',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // icon
    public function icon()
    {
        $site = Konfigurasi::first();

        $data = ['title' => 'Update Icon',
            'site' => $site,
            'content' => 'admin/konfigurasi/icon',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // email
    public function email()
    {
        $site = Konfigurasi::first();

        $data = ['title' => 'Update Setting Email',
            'site' => $site,
            'content' => 'admin/konfigurasi/email',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // Proses
    public function proses(Request $request)
    {
        $request->validate([
            'namaweb' => 'required',
        ]);
        Konfigurasi::where('id_konfigurasi', $request->id_konfigurasi)->update([
            'namaweb' => $request->namaweb,
            'nama_singkat' => $request->nama_singkat,
            'singkatan' => $request->singkatan,
            'tagline' => $request->tagline,
            'tagline2' => $request->tagline2,
            'tentang' => $request->tentang,
            'website' => $request->website,
            'email' => $request->email,
            'email_cadangan' => $request->email_cadangan,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'hp' => $request->hp,
            'fax' => $request->fax,
            'deskripsi' => $request->deskripsi,
            'keywords' => $request->keywords,
            'metatext' => $request->metatext,
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'instagram' => $request->instagram,
            'nama_facebook' => $request->nama_facebook,
            'nama_twitter' => $request->nama_twitter,
            'nama_instagram' => $request->nama_instagram,
            'google_map' => $request->google_map,
            'paginasi' => $request->paginasi,
            'paginasi_admin' => $request->paginasi_admin,
            'capaian_persen_min' => str_replace('.',',',$request->capaian_persen_min),
            'capaian_persen_max' => str_replace('.',',',$request->capaian_persen_max),
            'id_user' => Session()->get('id_user'),
        ]);

        return redirect('admin/konfigurasi')->with(['sukses' => 'Data telah diupdate']);
    }

    // Proses
    public function prosesEmail(Request $request)
    {

        $request->validate([
            'protocol' => 'required',
            'smtp_host' => 'required',
            'smtp_port' => 'required',
            'smtp_timeout' => 'required',
            'smtp_user' => 'required',
            'smtp_pass' => 'required',
        ]);
        Konfigurasi::where('id_konfigurasi', $request->id_konfigurasi)->update([
            'protocol' => $request->protocol,
            'smtp_host' => $request->smtp_host,
            'smtp_port' => $request->smtp_port,
            'smtp_timeout' => $request->smtp_timeout,
            'smtp_user' => $request->smtp_user,
            'smtp_pass' => $request->smtp_pass,
            'smtp_encryption' => $request->smtp_encryption,
            'reset_password' => $request->reset_password,
            'id_user' => Session()->get('id_user'),
        ]);

        return redirect('admin/konfigurasi/email')->with(['sukses' => 'Data setting email telah diupdate']);
    }

    // pesan
    public function pesan()
    {
        $site = Konfigurasi::first();
        $aksesLevel = AksesLevel::where('status_akses_level', 'Aktif')
            ->orderBy('urutan', 'ASC')->get();

        $data = ['title' => 'Setting Pesan',
            'site' => $site,
            'aksesLevel' => $aksesLevel,
            'content' => 'admin/konfigurasi/pesan',
        ];

        return view('admin/layout/wrapper', $data);
    }

    public function prosesPesan(Request $request)
    {
        $request->validate([
            'ukuran_file_pesan' => 'nullable|integer|min:1|max:524288',
        ]);

        Konfigurasi::where('id_konfigurasi', $request->id_konfigurasi)->update([
            'status_pesan' => $request->status_pesan ? 1 : 0,
            'status_notifikasi_pesan' => $request->status_notifikasi_pesan ? 1 : 0,
            'ukuran_file_pesan' => $request->ukuran_file_pesan ?? 50240,
            'tipe_file_pesan' => $request->tipe_file_pesan,
            'id_user' => Session()->get('id_user'),
        ]);

        return redirect('admin/konfigurasi/pesan')->with(['sukses' => 'Setting pesan telah diupdate']);
    }

    // logo
    public function prosesLogo(Request $request)
    {

        $request->validate([
            'logo' => 'required|file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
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
            $image = $manager->decode($request->file('logo'));
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['logo'] = $namaFile;
        }
        Konfigurasi::where('id_konfigurasi', $request->id_konfigurasi)->update($data);

        return redirect('admin/konfigurasi/logo')->with(['sukses' => 'Logo telah diupdate']);
    }

    // prosesLogoLaporan
    public function prosesLogoLaporan(Request $request)
    {

        $request->validate([
            'logo_laporan' => 'required|file|image|mimes:jpeg,png,jpg|max:8024',
        ]);

        if ($request->hasFile('logo_laporan')) {
            $file = $request->file('logo_laporan');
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
            $image = $manager->decode($request->file('logo_laporan'));
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['logo_laporan'] = $namaFile;
        }
        Konfigurasi::where('id_konfigurasi', $request->id_konfigurasi)->update($data);

        return redirect('admin/konfigurasi/logo-laporan')->with(['sukses' => 'Logo telah diupdate']);
    }

    // logo
    public function prosesProfil(Request $request)
    {

        $request->validate([
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        // UPLOAD START
        $image = $request->file('gambar');
        if (! empty($image)) {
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

            Konfigurasi::where('id_konfigurasi', $request->id_konfigurasi)->update([
                'id_user' => Session()->get('id_user'),
                'nama_singkat' => $request->nama_singkat,
                'tentang' => $request->tentang,
                'gambar' => $namaFile,
            ]);
        } else {
            Konfigurasi::where('id_konfigurasi', $request->id_konfigurasi)->update([
                'id_user' => Session()->get('id_user'),
                'nama_singkat' => $request->nama_singkat,
                'tentang' => $request->tentang,
            ]);
        }

        return redirect('admin/konfigurasi/profil')->with(['sukses' => 'Logo telah diupdate']);
    }

    // icon
    public function prosesIcon(Request $request)
    {

        $request->validate([
            'icon' => 'required|file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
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
            $image = $manager->decode($request->file('icon'));
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['icon'] = $namaFile;
        }
        Konfigurasi::where('id_konfigurasi', $request->id_konfigurasi)->update($data);

        return redirect('admin/konfigurasi/icon')->with(['sukses' => 'Icon telah diupdate']);
    }

    // gambar
    public function prosesBanner(Request $request)
    {

        $request->validate([
            'gambar' => 'required|file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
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
        Konfigurasi::where('id_konfigurasi', $request->id_konfigurasi)->update($data);

        return redirect('admin/konfigurasi/banner')->with(['sukses' => 'Gambar Banner telah diupdate']);
    }
}
