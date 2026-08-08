<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{

    //memberi tahu laravael bahwa tabel yang digunakan adalah tabel peminjaman
    protected $table = 'peminjaman';

    //mengizinkan mass asignment untuk kolom berikut
    protected $fillable = [
        'nis',
        'nama_siswa',
        'kelas',
        'judul_buku',
        'foto_buku',
        'foto_kartu',
        'status',
        'catatan_admin'
    ];

}