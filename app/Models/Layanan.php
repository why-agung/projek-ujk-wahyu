<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'nama_layanan',
        'harga',
        'estimasi_hari',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }
}
