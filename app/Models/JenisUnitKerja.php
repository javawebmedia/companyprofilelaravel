<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisUnitKerja extends Model
{
    use HasFactory;

    protected $table = 'jenis_unit_kerja';

    protected $primaryKey = 'id_jenis_unit_kerja';

    protected $fillable = [
        'nama_jenis_unit_kerja',
        'status_jenis_unit_kerja',
        'keterangan',
    ];

    /**
     * Relasi ke User (Satu Unit Kerja punya banyak User)
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_jenis_unit_kerja', 'id_jenis_unit_kerja');
    }

    /**
     * Satu JenisUnitKerja memiliki banyak Unit Kerja
     */
    public function unitKerja(): HasMany
    {
        return $this->hasMany(
            UnitKerja::class,
            'id_jenis_unit_kerja',
            'id_jenis_unit_kerja'
        );
    }

    // --- SCOPES (Pengganti manual Query di Laravel 12) ---

    public function scopeListing($query, $keywords, $pagination)
    {
        return $query
            ->when($keywords, function ($query) use ($keywords) {
                $query->where('nama_jenis_unit_kerja', 'LIKE', "%{$keywords}%")
                    ->orWhere('kode_jenis_unit_kerja', 'LIKE', "%{$keywords}%")
                    ->orWhere('keterangan', 'LIKE', "%{$keywords}%");
            })
            ->orderBy('id_jenis_unit_kerja', 'DESC')
            ->paginate($pagination);
    }

    public function scopeAktif($query)
    {
        return $query->where('status_jenis_unit_kerja', 'Aktif')->orderBy('nama_jenis_unit_kerja', 'ASC');
    }
}
