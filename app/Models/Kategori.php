<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory;
    protected $fillable = ['kode', 'nama_kategori']; // menambahkan atribut kode dan nama_kategori yang dapat diisi massal
}
