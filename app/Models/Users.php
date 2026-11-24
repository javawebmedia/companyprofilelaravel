<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Users extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    protected $guarded = [];

    public $timestamps = false;

    public static function login($username, $password)
    {
        return self::where('username', $username)
            ->where('password', sha1($password))
            ->first();
    }

    public static function listAktifKecuali(int $exceptId)
    {
        return self::where('status_user', 'Aktif')
            ->where('id_user', '!=', $exceptId)
            ->orderBy('nama', 'ASC')
            ->get();
    }

    public static function targetOptions(): array
    {
        return self::where('status_user', 'Aktif')
            ->distinct()
            ->orderBy('akses_level', 'ASC')
            ->pluck('akses_level')
            ->map(fn ($level) => ['value' => $level, 'label' => str_replace('-', ' ', $level)])
            ->push(['value' => 'pegawai', 'label' => 'Pegawai Tertentu'])
            ->push(['value' => 'semua_pegawai', 'label' => 'Semua Pegawai'])
            ->all();
    }

    // listing
    public static function listing($keywords = null, $perPage = 10)
    {
        return self::with([
            'aksesLevel:id_akses_level,nama_akses_level',
            'unitKerja:id_unit_kerja,nama_unit_kerja',
        ])
            ->when($keywords, function ($query) use ($keywords) {
                $query->where(function ($q) use ($keywords) {
                    $q->where('nama', 'LIKE', "%{$keywords}%")
                        ->orWhere('email', 'LIKE', "%{$keywords}%")
                        ->orWhere('username', 'LIKE', "%{$keywords}%")
                        ->orWhereHas('aksesLevel', function ($sub) use ($keywords) {
                            $sub->where(
                                'nama_akses_level',
                                'LIKE',
                                "%{$keywords}%"
                            );
                        })
                        ->orWhereHas('unitKerja', function ($sub) use ($keywords) {
                            $sub->where(
                                'nama_unit_kerja',
                                'LIKE',
                                "%{$keywords}%"
                            );
                        });
                });
            })
            ->orderBy('id_user', 'DESC')
            ->paginate($perPage);
    }

    public function aksesLevel()
    {
        return $this->belongsTo(
            AksesLevel::class,
            'id_akses_level',
            'id_akses_level'
        );
    }

    public function unitKerja()
    {
        return $this->belongsTo(
            UnitKerja::class,
            'id_unit_kerja',
            'id_unit_kerja'
        );
    }
}
