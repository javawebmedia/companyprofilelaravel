<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitKerja extends Model
{
    protected $table = 'unit_kerja';

    protected $primaryKey = 'id_unit_kerja';

    public function users()
    {
        return $this->hasMany(
            User::class,
            'id_unit_kerja',
            'id_unit_kerja'
        );
    }

    public function arsip(): HasMany
    {
        return $this->hasMany(
            Arsip::class,
            'id_unit_kerja',
            'id_unit_kerja'
        );
    }

    public function pejabat(): HasMany
    {
        return $this->hasMany(
            Pejabat::class,
            'id_unit_kerja',
            'id_unit_kerja'
        );
    }

    // detail
    public static function detail($id_unit_kerja)
    {
        $query = self::join('users', 'users.id_unit_kerja', '=', 'unit_kerja.id_unit_kerja', 'LEFT')
            ->select('unit_kerja.*', 'users.akses_level', 'users.nama')
            ->orderBy('unit_kerja.id_user', 'DESC')
            ->where(['unit_kerja.id_unit_kerja' => $id_unit_kerja])
            ->orderBy('unit_kerja.id_user', 'DESC')
            ->first();

        return $query;
    }

    public function scopeListing($query, $keywords, $pagination)
    {
        return $query
            ->with(['jenis_unit_kerja', 'users'])
            ->when($keywords, function ($query) use ($keywords) {
                $query->where('nama_unit_kerja', 'LIKE', "%{$keywords}%")
                    ->orWhere('kode_unit_kerja', 'LIKE', "%{$keywords}%")
                    ->orWhere('keterangan', 'LIKE', "%{$keywords}%")
                    ->orWhereHas('jenis_unit_kerja', function ($q) use ($keywords) {
                        $q->where('nama_jenis_unit_kerja', 'LIKE', "%{$keywords}%");
                    });
            })
            ->orderBy('id_unit_kerja', 'DESC')
            ->paginate($pagination);
    }

    public function jenis_unit_kerja(): BelongsTo
    {
        return $this->belongsTo(
            JenisUnitKerja::class,
            'id_jenis_unit_kerja',
            'id_jenis_unit_kerja'
        );
    }

    public function scopeAktif($query)
    {
        return $query->where('status_unit_kerja', 'Aktif')->orderBy('nama_unit_kerja', 'ASC');
    }
}
