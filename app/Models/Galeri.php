<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    protected $table = 'galeri';

    protected $primaryKey = 'id_galeri';

    protected $fillable = [
        'nama_galeri',
        'status_galeri',
        'keterangan',
        'link_galeri',
        'text_link_galeri',
        'jenis_galeri'
    ];

    // jenisStatus
    public static function jenisStatus($jenis_galeri,$status_galeri)
    {
        $query = self::where([  'jenis_galeri'  => $jenis_galeri, 
                                'status_galeri' => $status_galeri
                                ])
            ->orderBy('id_galeri', 'DESC')
            ->first();
        return $query;    
    }

    public function scopeListing($query, $keywords, $pagination)
    {
        return $query
            ->when($keywords, function ($query) use ($keywords) {
                $query->where('nama_galeri', 'LIKE', "%{$keywords}%")
                    ->orWhere('link_galeri', 'LIKE', "%{$keywords}%")
                    ->orWhere('keterangan', 'LIKE', "%{$keywords}%");
            })
            ->orderBy('id_galeri', 'DESC')
            ->paginate($pagination);
    }

    public function scopeAktif($query)
    {
        return $query->where('status_galeri', 'Aktif')->orderBy('nama_galeri', 'ASC');
    }
}
