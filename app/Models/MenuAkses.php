<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MenuAkses extends Model
{
    protected $table = 'menu_akses';

    protected $primaryKey = 'id_menu_akses';

    protected $guarded = [];

    public function menu()
    {
        return $this->belongsTo(
            Menu::class,
            'id_menu',
            'id_menu'
        );
    }

    public function aksesLevel()
    {
        return $this->belongsTo(
            AksesLevel::class,
            'id_akses_level',
            'id_akses_level'
        );
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', 1);
    }

    // check
    public static function checkLevel($id_akses_level, $link)
    {
        return DB::table('menu_akses')
            ->select(
                'menu_akses.*',
                'menus.nama_menu',
                'menus.link',
                'menus.icon',
                'menus.parent_id',
                'menus.urutan'
            )
            ->join(
                'menus',
                'menus.id_menu',
                '=',
                'menu_akses.id_menu'
            )
            ->where('menu_akses.id_akses_level', $id_akses_level)
            ->where('menus.link', $link)
            ->where('menus.is_active', 1)
            ->orderBy('menus.urutan', 'ASC')
            ->count();
    }

    // main menu
    public static function menuAksesLevel($id_akses_level)
    {
        return DB::table('menu_akses')
            ->select(
                'menu_akses.*',
                'menus.nama_menu',
                'menus.link',
                'menus.icon',
                'menus.parent_id',
                'menus.urutan'
            )
            ->join(
                'menus',
                'menus.id_menu',
                '=',
                'menu_akses.id_menu'
            )
            ->where('menu_akses.id_akses_level', $id_akses_level)
            ->where('menus.is_active', 1)
            ->whereNull('menus.parent_id')
            ->orderBy('menus.urutan', 'ASC')
            ->get();
    }

    // sub menu
    public static function subMenuAksesLevel($parent_id, $id_akses_level)
    {
        $query = DB::table('menu_akses')
            ->select('menu_akses.*',
                'menus.nama_menu',
                'menus.link',
                'menus.icon')
            ->join('menus', 'menus.id_menu', '=', 'menu_akses.id_menu')
            ->where(['menu_akses.id_akses_level' => $id_akses_level,
                'menus.parent_id' => $parent_id,
                'menus.is_active' => 1,
            ])
            ->where('menus.is_active', 1)
            ->orderBy('menus.urutan', 'ASC')
            ->get();

        return $query;
    }
}
