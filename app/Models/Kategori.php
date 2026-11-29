<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'status_kategori',
        'keterangan',
    ];

    /**
     * Relasi ke User (Satu Unit Kerja punya banyak User)
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_kategori', 'id_kategori');
    }

    /**
     * Satu JenisBerita memiliki banyak Unit Kerja
     */
    public function berita(): HasMany
    {
        return $this->hasMany(
            Berita::class,
            'id_kategori',
            'id_kategori'
        );
    }

    // --- SCOPES (Pengganti manual Query di Laravel 12) ---

    public function scopeListing($query, $keywords, $pagination)
    {
        return $query
            ->when($keywords, function ($query) use ($keywords) {
                $query->where('nama_kategori', 'LIKE', "%{$keywords}%")
                    ->orWhere('kode_kategori', 'LIKE', "%{$keywords}%")
                    ->orWhere('keterangan', 'LIKE', "%{$keywords}%");
            })
            ->orderBy('id_kategori', 'DESC')
            ->paginate($pagination);
    }

    public function scopeAktif($query)
    {
        return $query->where('status_kategori', 'Aktif')->orderBy('nama_kategori', 'ASC');
    }
}
