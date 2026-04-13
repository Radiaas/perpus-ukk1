<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';
    protected $guarded = ['id'];

    public function siswa() { 
        return $this->belongsTo(Siswa::class); 
    }
    public function buku() { 
        return $this->belongsTo(Buku::class); 
    }
    public function admin() { 
        return $this->belongsTo(User::class, 'admin_id'); 
    }

    
}