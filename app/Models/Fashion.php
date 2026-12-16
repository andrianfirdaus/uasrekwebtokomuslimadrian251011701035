<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fashion extends Model
{
    use HasFactory;

    protected $table = 'fashions';
    protected $primaryKey = 'id_fashion';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_fashion',
        'gambar',
        'nama_item',
        'ukuran',
        'warna',
        'brand',
    ];
}
