<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UserLogs extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'user_logs';

    protected $primaryKey = 'id_user_log';

    protected $guarded = [];

    // ambil aktivitas user berdasarkan tanggal dan id_user
    public function scopeAktivitas($query, $id_user, $tanggal_mulai, $tanggal_selesai)
    {
        return $query->where('id_user', $id_user)
            ->whereDate('tanggal_updates', '>=', $tanggal_mulai)
            ->whereDate('tanggal_updates', '<=', $tanggal_selesai);
    }

    public function user()
    {
        return $this->belongsTo(Users::class, 'id_user', 'id_user');
    }
}
