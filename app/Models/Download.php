<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Download extends Model
{
    protected $table = 'download';

    protected $primaryKey = 'id_download';

    protected $fillable = [
        'id_user',
        'id_kategori_download',
        'id_unit_kerja',
        'tahun_kinerja',
        'kode_dokumen',
        'nama_download',
        'keterangan',
        'gambar',
        'extension',
        'ukuran_file',
        'tanggal_post',
    ];

    public function kategori_download(): BelongsTo
    {
        return $this->belongsTo(
            KategoriDownload::class,
            'id_kategori_download',
            'id_kategori_download'
        );
    }

    public function scopelistingKategoriDownload($query, $id_kategori_download, $pagination)
    {
        return $query
            ->with('kategori_download')
            // filter unit kerja
            ->where('id_kategori_download', $id_kategori_download)
            ->orderBy('id_download', 'DESC')
            ->paginate($pagination);
    }

    public function scopeListing($query, $keywords, $pagination)
    {
        return $query
            ->with('kategori_download')
            ->when($keywords, function ($query) use ($keywords) {
                $query->where('nama_download', 'LIKE', "%{$keywords}%")
                    ->orWhere('keterangan', 'LIKE', "%{$keywords}%")
                    ->orWhereHas('kategori_download', function ($q) use ($keywords) {
                        $q->where(
                            'nama_kategori_download',
                            'LIKE',
                            "%{$keywords}%"
                        );
                    });
            })
            ->orderBy('id_download', 'DESC')
            ->paginate($pagination);
    }

    public function scopePublished($query, $keywords, $pagination)
    {
        return $query
            ->with('kategori_download')
            ->where('status_download', 'Publish')
            ->when($keywords, function ($query) use ($keywords) {
                $query->where('nama_download', 'LIKE', "%{$keywords}%")
                    ->orWhere('keterangan', 'LIKE', "%{$keywords}%")
                    ->orWhereHas('kategori_download', function ($q) use ($keywords) {
                        $q->where(
                            'nama_kategori_download',
                            'LIKE',
                            "%{$keywords}%"
                        );
                    });
            })
            ->orderBy('id_download', 'DESC')
            ->paginate($pagination);
    }
}
