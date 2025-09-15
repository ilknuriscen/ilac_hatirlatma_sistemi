<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IlacAdi extends Model
{
    use HasFactory;

    protected $table = 'ilac_adlari';
    protected $fillable = ['ad'];
}
