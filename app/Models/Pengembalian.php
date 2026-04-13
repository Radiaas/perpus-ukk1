<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $guarded = ['id'];

    public function peminjaman() { 
        return $this->belongsTo(Peminjaman::class); 
    }
    public function admin() { 
        return $this->belongsTo(User::class, 'admin_id'); 
    }

    protected static function booted()
    {
        static::created(function ($pengembalian) {
            // 1. Cari data peminjaman yang dipilih, terus ubah statusnya
            if ($pengembalian->peminjaman) {
                $pengembalian->peminjaman->update([
                    'status' => 'dikembalikan'
                ]);

                // 2. Bonus: Stok bukunya otomatis nambah lagi
                $pengembalian->peminjaman->buku->increment('stok');
            }
        });
    }
}