<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Peminjaman;

class Barang extends Model
{
    protected $fillable = [
        'nama_barang',
        'deskripsi',
        'stok',
        'harga',
        'foto',
        'link'
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}