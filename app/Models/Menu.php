<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    protected $table = 'menus';

    protected $primaryKey = 'id_menu';

    protected $guarded = [];

    /**
     * Parent menu
     */
    public function parent()
    {
        return $this->belongsTo(
            Menu::class,
            'parent_id',
            'id_menu'
        );
    }

    /**
     * Sub menu
     */
    public function children()
    {
        return $this->hasMany(
            Menu::class,
            'parent_id',
            'id_menu'
        )->orderBy('urutan');
    }

    /**
     * Relasi ke akses level
     */
    public function aksesLevels()
    {
        return $this->belongsToMany(
            AksesLevel::class,
            'menu_akses',
            'id_menu',
            'id_akses_level'
        );
    }

    public function menuAkses()
    {
        return $this->hasMany(
            MenuAkses::class,
            'id_menu'
        );
    }

    /**
     * Scope menu aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('is_active', 1);
    }

    /**
     * Scope menu utama
     */
    public function scopeUtama($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSidebar($query, $id_akses_level)
    {
        return $query->with([
            'children' => function ($q) use ($id_akses_level) {
                $q->aktif()
                    ->whereHas('aksesLevels', function ($x) use ($id_akses_level) {
                        $x->where('id_akses_level', $id_akses_level);
                    })
                    ->orderBy('urutan');
            },
        ])
            ->utama()
            ->aktif()
            ->whereHas('aksesLevels', function ($q) use ($id_akses_level) {
                $q->where('id_akses_level', $id_akses_level);
            })
            ->orderBy('urutan');
    }
}
