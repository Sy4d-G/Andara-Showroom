<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShowroomSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_showroom',
        'tagline',
        'no_whatsapp',
        'alamat',
        'jam_operasional',
        'maps_embed_url',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'template_pesan_wa',
    ];
}
