<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Note extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal
     */
  protected $fillable = [
    'user_id',
    'kategori',
    'nama_toko',
    'subtotal',
    'metode_pembayaran',
    'catatan',
    'foto',
    'tanggal_nota',
];

    /**
     * Relasi:
     * Satu Note dimiliki oleh satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}