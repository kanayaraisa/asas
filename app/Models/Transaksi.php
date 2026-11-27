<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = ['layanan_id', 'nama_pelanggan', 'no_hp', 'berat_kg', 'total_harga', 'status_pengerjaan'];

    public function layanan() {
        return $this->belongsTo(Layanan::class);
    }
}
