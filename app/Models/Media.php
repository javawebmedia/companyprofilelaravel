<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $primaryKey = 'id_media';

    protected $guarded = [];

    // listing
    public static function listing()
    {
        return self::orderBy('id_media','DESC')->get();
    }
}
