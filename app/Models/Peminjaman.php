<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peminjaman extends Model
{
    protected $table = 'peminjamans';
    public function anggota()
    {
        return
    $this->belongsTo(Anggota::class,'id_anggota');
    }

    public function buku()
    {
        return
    $this->belongsTo(Buku::class,'id_buku');
    }
}