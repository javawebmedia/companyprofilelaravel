<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AksesLevel extends Model
{
    use SoftDeletes;

    protected $table = 'akses_level';

    protected $primaryKey = 'id_akses_level';

    protected $guarded = [];

    public function users()
    {
        return $this->hasMany(
            User::class,
            'id_akses_level',
            'id_akses_level'
        );
    }

    public function scopeListing($query, $keywords, $pagination)
    {
        return $query
            ->when($keywords, function ($query) use ($keywords) {
                $query->where('nama_akses_level', 'LIKE', "%{$keywords}%")
                    ->orWhere('keterangan', 'LIKE', "%{$keywords}%")
                    ->orWhere('alamat_url', 'LIKE', "%{$keywords}%")
                    ->orWhere('status_akses_level', 'LIKE', "%{$keywords}%");
            })
            ->orderBy('urutan', 'ASC')
            ->paginate($pagination);
    }

    // get menu
    public function menus()
    {
        return $this->belongsToMany(
            Menu::class,
            'menu_akses',
            'id_akses_level',
            'id_menu'
        );
    }

    // get menu akses
    public function menuAkses()
    {
        return $this->hasMany(MenuAkses::class, 'id_akses_level');
    }
}
