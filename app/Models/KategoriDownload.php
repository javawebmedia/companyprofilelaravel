<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriDownload extends Model
{
    use HasFactory;

    protected $table = 'kategori_download';

    protected $primaryKey = 'id_kategori_download';

    protected $fillable = [
        'nama_kategori_download',
        'status_kategori_download',
        'keterangan',
    ];

    public function download(): HasMany
    {
        return $this->hasMany(
            Arsip::class,
            'id_kategori_download',
            'id_kategori_download'
        );
    }

    public function scopeListing($query, $keywords, $pagination)
    {
        return $query
            ->when($keywords, function ($query) use ($keywords) {
                $query->where('nama_kategori_download', 'LIKE', "%{$keywords}%")
                    ->orWhere('kode_kategori_download', 'LIKE', "%{$keywords}%")
                    ->orWhere('keterangan', 'LIKE', "%{$keywords}%");
            })
            ->orderBy('id_kategori_download', 'DESC')
            ->paginate($pagination);
    }

    public function scopeAktif($query)
    {
        return $query->where('status_kategori_download', 'Aktif')->orderBy('nama_kategori_download', 'ASC');
    }
}
