<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs'; // ← Ganti dari 'barang' ke 'barangs'

    protected $fillable = ['nama_barang', 'harga', 'stok'];
}
