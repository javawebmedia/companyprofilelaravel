<?php

namespace App\Libraries;

use App\Models\MenuAkses;
use App\Models\UserLogs;
use App\Models\Users;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login
        if ($request->session()->get('username') == '') {
            return redirect('login')->with('warning', 'Anda belum login atau sesi Anda telah berakhir.');
        }
        // Jika status user non aktif
        $user = Users::where('username', $request->session()->get('username'))->first();
        if (! $user) {
            $request->session()->flush();

            return redirect('login')->with('warning', 'Akun Anda tidak ditemukan.');
        }
        if ($user->status_user == 'Non Aktif') {
            $request->session()->flush();

            return redirect('login')->with('warning', 'Akun Anda telah dinonaktifkan.');
        }

        UserLogs::insert([
            'id_user' => $user->id_user,
            'ip_address' => $request->ip(),
            'username' => $request->session()->get('username'),
            'url' => request()->fullUrl(),
            'user_agent' => $request->userAgent(),
        ]);

        // check akses
        $aksesLevelPrev = $request->session()->get('akses_level_prev');
        $id_akses_level = $request->session()->get('id_akses_level');

        if ($aksesLevelPrev !== 'Admin') {
            $uriSegment1 = $request->segment(1);
            $uriSegment2 = $request->segment(2);
            $link = trim($uriSegment1.'/'.$uriSegment2);

            if ($id_akses_level) {
                $checkMenuAkses = MenuAkses::checkLevel($id_akses_level, $link);
            } else {
                $checkMenuAkses = 0;
            }

            if ($checkMenuAkses < 1 && $link !== 'admin/akun') {
                return redirect('login')->with('warning', 'Anda tidak memiliki izin untuk mengakses halaman ini.');
                abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
            }
        }

        return $next($request);
    }
}
