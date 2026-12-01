<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Konfigurasi;
use App\Models\Users;
use App\Models\UnitKerja;
use App\Models\AksesLevel;
use Illuminate\Http\Request;
// panggil fungsi lain
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    // index
    public function index()
    {
        $site = Konfigurasi::listing();

        $data = ['title' => 'Halaman Login',
            'keywords' => $site->keywords,
            'description' => $site->description,
            'site' => $site,
            'content' => 'login/index',
        ];

        return view('login/wrapper', $data);
    }

    // reset
    public function reset()
    {
        $konfigurasi = Konfigurasi::listing();

        $data = ['title' => 'Reset Password',
            'konfigurasi' => $konfigurasi,
            'content' => 'login/reset',
        ];

        return view('login/wrapper', $data);
    }

    // gantiPassword
    public function gantiPassword($kode_rahasia)
    {
        $konfigurasi = Konfigurasi::listing();
        $user = Users::where('kode_rahasia', $kode_rahasia)->first();

        if (! $user || $user->kode_rahasia == '') {
            return redirect()->to('login')->with('warning', 'User tidak ditemukan.');
        }
        if (! $user || Carbon::parse($user->tanggal_kode_rahasia)->isPast()) {
            return redirect()->to('login')->with('warning', 'Token ganti kata sandi sudah kadaluarsa.');
        }

        $data = ['title' => 'Ganti Password',
            'konfigurasi' => $konfigurasi,
            'user' => $user,
            'content' => 'login/ganti-password',
        ];

        return view('login/wrapper', $data);
    }

    // prosesGantiPassword
    public function prosesGantiPassword(Request $request)
    {
        $request->validate([
            'kode_rahasia' => 'required',
            'password' => 'required|min:8|max:32|confirmed',
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ]);

        $user = Users::where('kode_rahasia', $request->kode_rahasia)->first();

        if (! $user) {
            return redirect()->to('reset')->with('warning', 'Link reset kata sandi tidak valid.');
        }

        if (! $user || Carbon::parse($user->tanggal_kode_rahasia)->isPast()) {
            return redirect()->to('reset')->with('warning', 'Link reset kata sandi telah kedaluwarsa.');
        }

        $user->update([
            'password' => sha1($request->password),
            // hapus token agar tidak dapat digunakan kembali
            'kode_rahasia' => null,
            'tanggal_kode_rahasia' => null,
            'ip_address_update' => $request->ip(),
            'tanggal_update_password' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('login')->with('sukses', 'Kata sandi berhasil diubah. Silakan login menggunakan kata sandi baru.');
    }

    // proses
    public function proses(Request $request)
    {
        $request->validate([
            'username' => 'required|min:6',
            'password' => 'required|min:6'
        ]);
        $username = $request->input('username');
        $password = $request->input('password');
        $user = Users::login($username, $password);
        if (! $user) {
            return redirect()->to('login')->with('warning', 'Pengguna atau kata sandi Anda sepertinya salah.');
        }
        $user = Users::where('username', $request->username)->first();
        if (! $user) {
            return redirect('login')
                ->withInput($request->except('password'))
                ->with('warning', 'Pengguna atau kata sandi salah');
        }
        // cek status user
        if ($user->status_user == 'Non Aktif') {
            return redirect('login')->with('warning', 'Akun Anda Non Aktif.');
        }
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
            // previous for login as
            'id_user_prev' => $user->id_user,
            'id_unit_kerja_prev' => $user->id_unit_kerja,
            'nama_prev' => $user->nama,
            'username_prev' => $user->username,
            'akses_level_prev' => $user->akses_level,
            'id_akses_level_prev' => $user->id_akses_level,
            'nama_unit_kerja_prev' => $nama_unit_kerja,
            'nama_akses_level_prev' => $nama_akses_level,
        ]);

        return redirect()->to('admin/dasbor')->with('sukses', 'Masuk ke Dalam Sistem Berhasil. Selamat Datang '.$user->nama);
    }

    // prosesReset
    public function prosesReset(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Cari user berdasarkan email
        $user = Users::where('email', $request->email)->first();

        if (! $user) {
            return redirect()->to('reset')->with('warning', 'Email tidak ditemukan.');
        }

        // Ambil konfigurasi
        $konfigurasi = Konfigurasi::listing();
        $konfigurasi = Konfigurasi::listing();

        config([
            'mail.default' => $konfigurasi->protocol,
            'mail.mailers.smtp.transport' => $konfigurasi->protocol,
            'mail.mailers.smtp.host' => $konfigurasi->smtp_host,
            'mail.mailers.smtp.port' => $konfigurasi->smtp_port,
            'mail.mailers.smtp.encryption' => $konfigurasi->smtp_encryption,
            'mail.mailers.smtp.username' => $konfigurasi->smtp_user,
            'mail.mailers.smtp.password' => $konfigurasi->smtp_password,
            'mail.from.address' => $konfigurasi->smtp_user,
            'mail.from.name' => $konfigurasi->namaweb,
        ]);
        // Generate token reset
        $kode_rahasia = Str::random(64);

        // Hitung masa berlaku token
        $tanggal_kode_rahasia = now()->addMinutes(
            (int) $konfigurasi->tanggal_batas_kode_rahasia
        );

        // Simpan token ke database
        $user->update([
            'kode_rahasia' => $kode_rahasia,
            'tanggal_kode_rahasia' => $tanggal_kode_rahasia,
            'ip_address_reset' => $request->ip(),
        ]);

        // Update object user agar data terbaru tersedia di email
        $user->kode_rahasia = $kode_rahasia;
        $user->tanggal_kode_rahasia = $tanggal_kode_rahasia;

        // Buat URL reset password
        $linkReset = route('reset.password', [
            'token' => $kode_rahasia,
        ]);

        try {
            Mail::to($user->email)->send(new ResetPasswordMail($user, $linkReset));

        } catch (\Exception $e) {
            \Log::error('Reset Password Email Error', [
                'email' => $user->email,
                'message' => $e->getMessage(),
            ]);

            return redirect()->to('reset')->with('warning', 'Gagal mengirim email reset kata sandi. Silakan coba beberapa saat lagi.');
        }

        return redirect()->to('reset')->with('sukses', 'Link reset kata sandi telah dikirim ke email terdaftar. Silakan periksa inbox atau folder spam kemudian ikuti petunjuk yang diberikan.');
    }

    // logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Session::flush();

        return redirect()->to('login')->with('sukses', 'Anda berhasil keluar dari sistem. Terima kasih telah menggunakan aplikasi kami.');
    }
}
