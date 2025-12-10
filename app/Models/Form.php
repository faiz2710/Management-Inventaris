<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = [
        'product_id',
        'nama_produk',
        'nama_peminjam',
        'tanggal_pinjam',
        'tanggal_kembali'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }


}
