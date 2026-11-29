<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesLevel;
use App\Models\Konfigurasi;
use App\Models\UnitKerja;
use App\Models\Users;
use Illuminate\Http\Request;
// panggil model
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
// PANGGIL INTERVENTION IMAGE
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class UserController extends Controller
{
    // index
    public function index(Request $request)
    {
        $konfigurasi = Konfigurasi::first();
        // check form pencarian
        $keywords = $request->keywords ?? '';
        $user = Users::listing($keywords, $konfigurasi->paginasi_admin);
        $akses_level = AksesLevel::orderBy('urutan', 'ASC')->get();
        $unit_kerja = UnitKerja::orderBy('nama_unit_kerja', 'ASC')->get();

        // end form pencarian
        $data = ['title' => 'Data Pengguna Sistem',
            'user' => $user,
            'akses_level' => $akses_level,
            'unit_kerja' => $unit_kerja,
            'content' => 'admin/user/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // edit
    public function edit($id_user)
    {
        $user = Users::where('id_user', $id_user)->first();
        $akses_level = AksesLevel::orderBy('urutan', 'ASC')->get();
        $unit_kerja = UnitKerja::orderBy('nama_unit_kerja', 'ASC')->get();

        $data = ['title' => 'Edit Pengguna Sistem: '.$user->nama,
            'user' => $user,
            'akses_level' => $akses_level,
            'unit_kerja' => $unit_kerja,
            'content' => 'admin/user/edit',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // proses
    public function proses(Request $request)
    {
        $request->validate([
            'id_user' => 'required',
        ]);

        $submit = $request->update;
        $id_usernya = $request->id_user;
        if (empty($id_usernya)) {
            return redirect()->back()->with(['warning' => 'Anda belum memilih data untuk diproses.']);
        }
        if ($submit == 'Hapus') {
            for ($i = 0; $i < count($id_usernya); $i++) {
                Users::where('id_user', $id_usernya[$i])->delete();
            }

            return redirect()->back()->with(['sukses' => 'Data telah dihapus']);
        } elseif ($submit == 'Aktifkan') {
            $data = ['status_user' => 'Aktif'];
            for ($i = 0; $i < count($id_usernya); $i++) {
                Users::where('id_user', $id_usernya[$i])->update($data);
            }

            return redirect()->back()->with(['sukses' => 'Data telah dihapus']);
        } elseif ($submit == 'NonAktifkan') {
            $data = ['status_user' => 'Non Aktif'];
            for ($i = 0; $i < count($id_usernya); $i++) {
                Users::where('id_user', $id_usernya[$i])->update($data);
            }

            return redirect()->back()->with(['sukses' => 'Data telah dihapus']);
        } elseif ($submit == 'Menu') {
            if ($request->id_akses_level == 0) {
                return redirect()->back()->with(['warning' => 'Anda belum memilih kelompok menu.']);
            }
            $data = ['id_akses_level' => $request->id_akses_level];
            for ($i = 0; $i < count($id_usernya); $i++) {
                Users::where('id_user', $id_usernya[$i])->update($data);
            }

            return redirect()->back()->with(['sukses' => 'Data telah dihapus']);
        }
    }

    // login as
    public function loginAs($id_user)
    {
        if (session()->get('akses_level') == 'Super Administrator' || session()->get('akses_level') == 'Admin') {
            $user = Users::where('id_user', $id_user)->first();
            if (! $user) {
                return redirect('admin/user')->with(['warning' => 'User tidak ditemukan.']);
            } else {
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

                return redirect('admin/dasbor')->with(['sukses' => 'Anda berhasil masuk sebagai '.$user->nama]);
            }
        } else {
            return redirect('admin/user')->with(['warning' => 'Anda tidak diizikan mengakses fitur ini.']);
        }
    }

    // activate
    public function activate($id_user)
    {
        $user = Users::where('id_user', $id_user)->first();
        if ($_GET['status'] == 'Disable') {
            $status_user = 'Non Aktif';
        } elseif ($_GET['status'] == 'Activate') {
            $status_user = 'Aktif';
        }
        Users::where('id_user', $id_user)->update([
            'updated_by' => Session()->get('id_user'),
            'status_user' => $status_user,
        ]);

        return redirect('admin/user')->with(['sukses' => 'Data status user: '.$user->nama.' telah diupdate']);
    }

    // proses tambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required',
            'email' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:8024',
        ]);

        $data = [
            'posted_by' => session('id_user'),
            'id_unit_kerja' => $request->id_unit_kerja,
            'id_akses_level' => $request->id_akses_level,
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
            'password' => SHA1($request->password),
            'akses_level' => $request->akses_level,
            'status_user' => $request->status_user,
        ];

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
            // Intervention Image v3
            $manager = ImageManager::usingDriver(Driver::class);
            $image = $manager->decode($request->file('gambar'));
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['gambar'] = $namaFile;
        }
        Users::insert($data);

        return redirect('admin/user')->with('sukses', 'Data telah ditambah');
    }

    // prosesEdit
    public function prosesEdit(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required',
            'email' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:8024',
        ]);

        $data = [
            'updated_by' => session('id_user'),
            'id_unit_kerja' => $request->id_unit_kerja,
            'id_akses_level' => $request->id_akses_level,
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
            'akses_level' => $request->akses_level,
            'status_user' => $request->status_user,
        ];

        // Update password jika diisi
        if (! empty($request->password) && strlen($request->password) >= 8 && strlen($request->password) <= 32) {
            $data['password'] = sha1($request->password);
        }

        // Upload gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = pathinfo(
                $file->getClientOriginalName(),
                PATHINFO_FILENAME
            );
            $namaFile = Str::slug($filename, '-').'-'.time().'.'.$file->getClientOriginalExtension();
            $pathAsli = base_path('./assets/upload/user/');
            $pathThumb = base_path('./assets/upload/user/thumbs/');
            // Buat folder jika belum ada
            if (! is_dir($pathAsli)) {
                mkdir($pathAsli, 0755, true);
            }
            if (! is_dir($pathThumb)) {
                mkdir($pathThumb, 0755, true);
            }
            // Hapus file lama
            $user = Users::find($request->id_user);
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
            $manager = ImageManager::usingDriver(Driver::class);
            $image = $manager->decode($file);
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['gambar'] = $namaFile;
        }
        Users::where('id_user', $request->id_user)->update($data);

        return redirect('admin/user')->with('sukses', 'Data telah diupdate');
    }

    // delete
    public function delete($id_user)
    {
        Users::where('id_user', $id_user)->delete();

        return redirect('admin/user')->with('sukses', 'Data berhasil dihapus');
    }
}
