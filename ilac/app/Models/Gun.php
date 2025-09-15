<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gun extends Model
{
    use HasFactory;

    protected $table = 'gunler';

    protected $fillable = [
        'gun_adi',
        'gun_sira',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    // İlaçlar ilişkisi
    public function ilaclar()
    {
        return $this->hasMany(Ilac::class, 'gun_id');
    }
}
