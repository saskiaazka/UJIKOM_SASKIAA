<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'admin_id',
        'tanggal_penjualan',
        'gambar',
        'jumlah',
        'total_harga',
        'diskon',
        'total_setelah_diskon',
        'status',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class);
    }
}
