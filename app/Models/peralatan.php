<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peralatan extends Model
{
    protected $table = 'peralatan';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'stok',
        'kondisi',
    ];

    public function transaksi_peminjaman()
    {
        return $this->hasMany(transaksi_peminjaman::class, 'peralatan_id', 'id');
    }
}