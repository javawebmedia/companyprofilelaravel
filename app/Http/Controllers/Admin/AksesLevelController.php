<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AksesLevel;
use App\Models\Konfigurasi;
// panggil model
use App\Models\Menu;
use App\Models\MenuAkses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AksesLevelController extends Controller
{
    // index
    public function index(Request $request)
    {
        $konfigurasi = Konfigurasi::first();
        $keywords = $request->keywords ?? '';
        $akses_levels = AksesLevel::listing($keywords, $konfigurasi->paginasi_admin);
        $urutan = AksesLevel::max('urutan') + 1;

        $data = ['title' => 'Data Akses Level',
            'akses_levels' => $akses_levels,
            'urutan' => $urutan,
            'content' => 'admin/akses-level/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // urutkan
    public function urutkan()
    {
        $akses_levels = AksesLevel::orderBy('urutan', 'ASC')->get();

        $data = ['title' => 'Urutkan Data Akses Level',
            'akses_levels' => $akses_levels,
            'content' => 'admin/akses-level/urutkan',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // menu
    public function menu($id_akses_level)
    {
        $akses_level = AksesLevel::find($id_akses_level);
        $menus = Menu::with('children')->whereNull('parent_id')->orderBy('urutan')->get();

        $data = ['title' => 'Kelola Menu: '.$akses_level->nama_akses_level,
            'akses_level' => $akses_level,
            'menus' => $menus,
            'content' => 'admin/akses-level/menu',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // updateUrutan
    public function updateUrutan(Request $request)
    {
        try {
            foreach ($request->order as $item) {
                AksesLevel::where(
                    'id_akses_level',
                    $item['id']
                )->update([
                    'urutan' => $item['urutan'],
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Urutan berhasil diperbarui',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);

        }
    }

    // updateMenu
    public function updateMenu(Request $request)
    {
        $request->validate([
            'id_akses_level' => 'required',
        ]);

        $id_akses_level = $request->id_akses_level;
        DB::transaction(function () use ($request, $id_akses_level) {
            MenuAkses::where('id_akses_level', $id_akses_level)->delete();
            if ($request->filled('id_menu')) {
                foreach ($request->id_menu as $id_menu) {
                    MenuAkses::create([
                        'id_akses_level' => $id_akses_level,
                        'id_menu' => $id_menu,
                        'created_by' => session('id_user'),
                    ]);
                }
            }
        });

        return redirect('admin/akses-level/menu/'.$id_akses_level)->with(['success' => 'Data berhasil ditambahkan']);
    }

    // edit
    public function edit($id)
    {
        $akses_level = AksesLevel::find($id);
        if (! $akses_level) {
            return redirect('admin/akses-level')->with(['error' => 'Data tidak ditemukan']);
        }

        $data = ['title' => 'Edit Akses Level',
            'akses_level' => $akses_level,
            'content' => 'admin/akses-level/edit',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // proses tambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'nama_akses_level' => 'required|unique:akses_level',
            'alamat_url' => 'required',
        ]);

        AksesLevel::insert([
            'nama_akses_level' => $request->nama_akses_level,
            'status_akses_level' => $request->status_akses_level,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'alamat_url' => $request->alamat_url,
            'created_by' => session()->get('id_user'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect('admin/akses-level')->with(['success' => 'Data berhasil ditambahkan']);
    }

    // proses edit
    public function prosesEdit(Request $request)
    {
        $request->validate([
            'nama_akses_level' => 'required',
            'alamat_url' => 'required',
        ]);
        $id_akses_level = $request->id_akses_level;
        $akses_level = AksesLevel::find($id_akses_level);
        if (! $akses_level) {
            return redirect('admin/akses-level')->with(['error' => 'Data tidak ditemukan']);
        }
        $akses_level->update([
            'nama_akses_level' => $request->nama_akses_level,
            'status_akses_level' => $request->status_akses_level,
            'keterangan' => $request->keterangan,
            'urutan' => $request->urutan,
            'alamat_url' => $request->alamat_url,
            'updated_by' => session()->get('id_user'),
        ]);

        return redirect('admin/akses-level')->with(['success' => 'Data berhasil diubah ']);
    }

    // delete
    public function delete($id)
    {
        $akses_level = AksesLevel::find($id);
        if ($akses_level) {
            $akses_level->delete();

            return redirect('admin/akses-level')->with(['success' => 'Data berhasil dihapus']);
        } else {
            return redirect('admin/akses-level')->with(['error' => 'Data tidak ditemukan']);
        }
    }
}
