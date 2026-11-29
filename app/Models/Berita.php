<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Berita extends Model
{
    protected $table = 'berita';

    protected $primaryKey = 'id_berita';

    public function users()
    {
        return $this->hasMany(
            Users::class,
            'id_user',
            'id_user'
        );
    }


    // detail
    public static function detail($id_berita)
    {
        $query = self::join('users', 'users.id_user', '=', 'berita.id_user', 'LEFT')
            ->select('berita.*', 'users.akses_level', 'users.nama')
            ->orderBy('berita.id_user', 'DESC')
            ->where(['berita.id_berita' => $id_berita])
            ->orderBy('berita.id_user', 'DESC')
            ->first();

        return $query;
    }

    // slug
    public static function berita($jenis_berita, $status_berita = 'Publish', $pagination = 6)
    {
        $query = self::join('users', 'users.id_user', '=', 'berita.id_user', 'LEFT')
            ->select('berita.*', 'users.akses_level', 'users.nama')
            ->orderBy('berita.id_user', 'DESC')
            ->whereIn('berita.jenis_berita', $jenis_berita)
            ->where(['berita.status_berita' => $status_berita])
            ->orderBy('berita.id_user', 'DESC')
            ->paginate($pagination);

        return $query;
    }

    // slug
    public static function slug($slug_berita, $status_berita = 'Publish')
    {
        $query = self::join('users', 'users.id_user', '=', 'berita.id_user', 'LEFT')
            ->select('berita.*', 'users.akses_level', 'users.nama')
            ->orderBy('berita.id_user', 'DESC')
            ->where(['berita.slug_berita' => $slug_berita])
            ->where(['berita.status_berita' => $status_berita])
            ->orderBy('berita.id_user', 'DESC')
            ->first();

        return $query;
    }

    // jenisStatus
    public static function jenisStatus($jenis_berita,$status_berita)
    {
        $query = self::join('users', 'users.id_user', '=', 'berita.id_user', 'LEFT')
            ->select('berita.*', 'users.akses_level', 'users.nama')
            ->orderBy('berita.id_user', 'DESC')
            ->where(['berita.jenis_berita' => $jenis_berita])
            ->where(['berita.status_berita' => $status_berita])
            ->orderBy('berita.urutan', 'ASC')
            ->get();

        return $query;
    }

    public function scopeListing($query, $keywords, $pagination)
    {
        return $query
            ->with(['kategori', 'users'])
            ->when($keywords, function ($query) use ($keywords) {
                $query->where('judul_berita', 'LIKE', "%{$keywords}%")
                    ->orWhere('isi', 'LIKE', "%{$keywords}%")
                    ->orWhere('ringkasan', 'LIKE', "%{$keywords}%")
                    ->orWhereHas('kategori', function ($q) use ($keywords) {
                        $q->where('nama_kategori', 'LIKE', "%{$keywords}%");
                    });
            })
            ->orderBy('id_berita', 'DESC')
            ->paginate($pagination);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori'
        );
    }

    public function scopeAktif($query)
    {
        return $query->where('status_berita', 'Publsih')->orderBy('judul_berita', 'ASC');
    }
}
