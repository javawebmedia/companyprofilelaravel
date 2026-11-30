<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
// panggil model
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // index
    public function index()
    {
        $menus = Menu::with('children')->whereNull('parent_id')->orderBy('urutan')->get();
        $parentMenus = Menu::whereNull('parent_id')->orderBy('nama_menu')->get();
        $urutan = Menu::max('urutan') + 1;

        $data = ['title' => 'Data Menu dan Submenu',
            'menus' => $menus,
            'parentMenus' => $parentMenus,
            'urutan' => $urutan,
            'content' => 'admin/menu/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // activate
    public function activate($id_menu)
    {
        $menu = Menu::where('id_menu', $id_menu)->first();
        if ($_GET['status'] == 'Disable') {
            $is_active = 0;
        } elseif ($_GET['status'] == 'Activate') {
            $is_active = 1;
        }
        Menu::where('id_menu', $id_menu)->update([
            'updated_by' => Session()->get('id_user'),
            'is_active' => $is_active,
        ]);

        return redirect('admin/menu')->with(['sukses' => 'Data status menu: '.$menu->nama_menu.' telah diupdate']);
    }

    // proses
    public function proses(Request $request)
    {
        $request->validate([
            'id_menu' => 'required',
        ]);

        $submit = $request->update;
        $id_menunya = $request->id_menu;
        if (empty($id_menunya)) {
            return redirect()->back()->with(['warning' => 'Anda belum memilih data untuk diproses.']);
        }
        if ($submit == 'Hapus') {
            for ($i = 0; $i < count($id_menunya); $i++) {
                Menu::where('id_menu', $id_menunya[$i])->delete();
            }

            return redirect()->back()->with(['sukses' => 'Data telah dihapus']);
        } elseif ($submit == '1') {
            $data = ['is_active' => 1];
            for ($i = 0; $i < count($id_menunya); $i++) {
                Menu::where('id_menu', $id_menunya[$i])->update($data);
            }

            return redirect()->back()->with(['sukses' => 'Data telah diupdate']);
        } elseif ($submit == '0') {
            $data = ['is_active' => 0];
            for ($i = 0; $i < count($id_menunya); $i++) {
                Menu::where('id_menu', $id_menunya[$i])->update($data);
            }

            return redirect()->back()->with(['sukses' => 'Data telah diupdate']);
        }
    }

    // urutan
    public function urutan($id_menu = null)
    {
        if (empty($id_menu)) {
            $urutan = Menu::whereNull('parent_id')->max('urutan');
            $urutan = ($urutan ?? 0) + 1;
        } else {
            $urutan = Menu::where('parent_id', $id_menu)->max('urutan');
            $urutan = ($urutan ?? 0) + 1;
        }

        return response()->json([
            'status' => 'success',
            'urutan' => $urutan,
        ]);
    }

    // urutkan
    public function urutkan()
    {
        $menus = Menu::with('children')->whereNull('parent_id')->orderBy('urutan')->get();

        $data = ['title' => 'Urutkan Data Menu dan Submenu',
            'menus' => $menus,
            'content' => 'admin/menu/urutkan',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // update urutan
    public function updateUrutan(Request $request)
    {
        $order = $request->order;
        $tipe = $request->tipe;
        $parent_id = $request->parent_id;
        foreach ($order as $item) {
            $query = Menu::where('id_menu', $item['id']);
            if ($tipe == 'menu') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $parent_id);
            }
            $query->update([
                'urutan' => $item['urutan'],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Urutan berhasil diperbarui',
        ]);
    }

    // edit
    public function edit($id)
    {
        $menu = Menu::find($id);
        if (! $menu) {
            return redirect('admin/menu')->with(['error' => 'Data tidak ditemukan']);
        }
        $menus = Menu::with('children')->whereNull('parent_id')->orderBy('nama_menu')->get();

        $data = ['title' => 'Edit Menu dan Submenu',
            'menu' => $menu,
            'menus' => $menus,
            'content' => 'admin/menu/edit',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // proses tambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required',
            'link' => 'required',
        ]);

        Menu::create([
            'parent_id' => $request->parent_id,
            'nama_menu' => $request->nama_menu,
            'link' => $request->link,
            'icon' => $request->icon,
            'urutan' => $request->urutan,
            'is_active' => $request->is_active,
        ]);

        return redirect('admin/menu')->with(['success' => 'Data berhasil ditambahkan']);
    }

    // proses edit
    public function prosesEdit(Request $request, $id)
    {
        $request->validate([
            'nama_menu' => 'required',
            'link' => 'required',
        ]);
        $menu = Menu::find($id);
        if (! $menu) {
            return redirect('admin/menu')->with(['error' => 'Data tidak ditemukan']);
        }
        $menu->update([
            'parent_id' => $request->parent_id,
            'nama_menu' => $request->nama_menu,
            'link' => $request->link,
            'icon' => $request->icon,
            'urutan' => $request->urutan,
            'is_active' => $request->is_active,
        ]);

        return redirect('admin/menu')->with(['success' => 'Data berhasil diubah ']);
    }

    // delete
    public function delete($id)
    {
        $menu = Menu::find($id);
        if ($menu) {
            $menu->delete();

            return redirect('admin/menu')->with(['success' => 'Data berhasil dihapus']);
        } else {
            return redirect('admin/menu')->with(['error' => 'Data tidak ditemukan']);
        }
    }
}
