<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ilac extends Model
{
    use HasFactory;

    protected $table = 'ilaclar';

    protected $fillable = [
        'ad',
        'gun_id',
        'saat',
        'dozaj',
        'kutu',
        'alindi',
    ];

    protected $casts = [
        'saat' => 'datetime',
        'alindi' => 'boolean',
    ];

    // Gun ilişkisi
    public function gun()
    {
        return $this->belongsTo(Gun::class, 'gun_id');
    }

    // Geriye dönük uyumluluk için gun_adi özelliği
    public function getGunAdiAttribute()
    {
        // Eğer gun ilişkisi varsa, onun adını kullan
        if ($this->gun) {
            return $this->gun->gun_adi;
        }

        // Yoksa eski yöntemi kullan
        $gunler = [
            1 => 'Pazartesi',
            2 => 'Salı',
            3 => 'Çarşamba',
            4 => 'Perşembe',
            5 => 'Cuma',
            6 => 'Cumartesi',
            7 => 'Pazar'
        ];

        return $gunler[$this->gun_id] ?? 'Bilinmeyen Gün';
    }
}
