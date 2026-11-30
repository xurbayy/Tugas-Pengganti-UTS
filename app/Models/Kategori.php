<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    // Nama tabel ditulis manual karena bentuk jamak otomatis Laravel tidak cocok.
    protected $table = 'kategori';

    protected $fillable = ['nama', 'keterangan'];

    /** Satu kategori punya banyak buku. */
    public function buku(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}
