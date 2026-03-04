<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = [
        'kode_buku', 'judul_buku', 'pengarang', 'penerbit', 'tahun',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_buku');
    }
}