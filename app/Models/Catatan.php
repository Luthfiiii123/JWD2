<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Catatan extends Model
{
    use HasFactory;
    protected $fillable = ['kategori_id', 'judul', 'isi', 'tanggal']; // menambahkan atribut kategori_id, judul, isi, dan tanggal yang dapat diisi massal

    public function kategori()
    {
        return $this->belongsTo(Kategori::class); // mendefinisikan relasi many-to-one dengan model Kategori
    }
}
