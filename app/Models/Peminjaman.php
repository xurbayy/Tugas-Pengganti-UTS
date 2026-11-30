<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    public const STATUS_DIPINJAM = 'dipinjam';

    public const STATUS_DIKEMBALIKAN = 'dikembalikan';

    protected $fillable = [
        'anggota_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'tanggal_kembali' => 'date',
        ];
    }

    /** Peminjaman ini milik satu anggota. */
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    /** Peminjaman ini untuk satu buku. */
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    /** Masih dipinjam alias belum dikembalikan. */
    public function sedangDipinjam(): bool
    {
        return $this->status === self::STATUS_DIPINJAM;
    }
}
