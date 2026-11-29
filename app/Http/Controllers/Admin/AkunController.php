<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesLevel;
use App\Models\Konfigurasi;
use App\Models\UnitKerja;
use App\Models\UserLogs;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
// PANGGIL INTERVENTION IMAGE
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class AkunController extends Controller
{
    // index
    public function index()
    {
        $id_user = session()->get('id_user');
        $akun = Users::where('id_user', $id_user)->first();

        $data = ['title' => 'Halo, '.$akun->nama,
            'akun' => $akun,
            'content' => 'admin/akun/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // login as
    public function loginAs()
    {
        $id_user = session()->get('id_user_prev');
        $user = Users::where('id_user', $id_user)->first();
        Auth::login($user);
        $unit_kerja = UnitKerja::where('id_unit_kerja', $user->id_unit_kerja)->first();
        $konfigurasi = Konfigurasi::first();
        $akses_level = AksesLevel::where('id_akses_level', $user->id_akses_level)->first();

        $nama_unit_kerja = $unit_kerja ? $unit_kerja->nama_unit_kerja : $konfigurasi->namaweb;
        $nama_akses_level = $akses_level ? $akses_level->nama_akses_level : '-';

        Session::put(['id_user' => $user->id_user,
            'id_unit_kerja' => $user->id_unit_kerja,
            'nama' => $user->nama,
            'username' => $user->username,
            'akses_level' => $user->akses_level,
            'id_akses_level' => $user->id_akses_level,
            'nama_unit_kerja' => $nama_unit_kerja,
            'nama_akses_level' => $nama_akses_level,
        ]);

        return redirect('admin/dasbor')->with(['sukses' => 'Anda berhasil masuk kembali sebagai '.$user->nama]);
    }

    // updateFoto
    public function updateFoto(Request $request)
    {
        $request->validate([
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:2024',
        ]);

        $id_user = session()->get('id_user');
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $namaFile = Str::slug($filename, '-').'-'.time().'.'.$file->getClientOriginalExtension();
            // Folder tujuan
            $pathAsli = base_path('./assets/upload/user/');
            $pathThumb = base_path('./assets/upload/user/thumbs/');
            // Pastikan folder ada
            if (! file_exists($pathAsli)) {
                mkdir($pathAsli, 0755, true);
            }
            if (! file_exists($pathThumb)) {
                mkdir($pathThumb, 0755, true);
            }
            // Hapus file lama
            $user = Users::find($id_user);
            if ($user) {
                if (
                    ! empty($user->gambar) &&
                    file_exists($pathAsli.$user->gambar)
                ) {
                    unlink($pathAsli.$user->gambar);
                }
                if (
                    ! empty($user->gambar) &&
                    file_exists($pathThumb.$user->gambar)
                ) {
                    unlink($pathThumb.$user->gambar);
                }
            }
            // Intervention Image v4
            // Intervention Image v3
            $manager = ImageManager::usingDriver(Driver::class);
            $image = $manager->decode($request->file('gambar'));
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['gambar'] = $namaFile;
        }
        Users::where('id_user', $id_user)->update($data);

        return redirect('admin/akun')->with(['sukses' => 'Data telah diupdate.']);
    }

    // proses
    public function proses(Request $request)
    {
        $id_user = session()->get('id_user');
        $akun = Users::where('id_user', $id_user)->first();
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
        ]);

        // Update user
        $password = $request->password;
        if (strlen($password) >= 8 && strlen($password) <= 32) {
            $passwordHash = sha1($password);
            Users::where('id_user', $id_user)->update([
                'nama' => $request->nama,
                'email' => $request->email,
                'password' => $passwordHash,
            ]);

            return redirect()->to('login/logout')->with('sukses', 'Profil berhasil diperbarui dengan password baru. Silakan login kembali.');
        } else {
            Users::where('id_user', $id_user)->update([
                'nama' => $request->nama,
                'email' => $request->email,
            ]);

            return redirect()->back()->with('sukses', 'Profil berhasil diperbarui tanpa mengubah password.');
        }
    }

    // logs
    public function logs(Request $request)
    {
        $id_user = session()->get('id_user');
        $akun = Users::where('id_user', $id_user)->first();

        if ($request->has('tanggal_mulai') && $request->has('tanggal_selesai')) {
            $tanggal_mulai = $request->input('tanggal_mulai');
            $tanggal_selesai = $request->input('tanggal_selesai');
        } else {
            $tanggal_mulai = date('Y-m-d');
            $tanggal_selesai = date('Y-m-d');
        }
        $konfigurasi = Konfigurasi::first();
        $logs = UserLogs::aktivitas($id_user, $tanggal_mulai, $tanggal_selesai)
            ->orderBy('id_user_log', 'desc')
            ->paginate($konfigurasi->paginasi_admin);

        $data = ['title' => 'Logs aktivitas: '.$akun->nama,
            'akun' => $akun,
            'logs' => $logs,
            'content' => 'admin/akun/logs',
        ];

        return view('admin/layout/wrapper', $data);
    }
}
