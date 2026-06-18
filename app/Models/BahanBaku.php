<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_baku';

    protected $fillable = [
        'nama_bahan',
        'satuan',
        'stok',
        'stok_minimum',
    ];

    public function stokMasuk()
    {
        return $this->hasMany(StokMasuk::class);
    }

    public function stokKeluar()
    {
        return $this->hasMany(StokKeluar::class);
    }

    public function prediksi()
    {
        return $this->hasMany(Prediksi::class);
    }

    public function isStokMenipis(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}