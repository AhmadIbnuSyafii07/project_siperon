<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class HargaTbs extends Model
{
    use SoftDeletes;

    protected $table = 'harga_tbs';

    protected $fillable = [
        'tanggal',
        'harga_per_kg',
        'catatan',
        'dibuat_oleh',
        'diubah_oleh',
    ];

    public ?int $harga_sebelumnya = null;
    public ?int $perubahan_nominal = null;
    public ?float $perubahan_persen = null;

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'harga_per_kg' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }

    public function getStatusAttribute(): string
    {
        $maxDate = static::query()->max('tanggal');
        if (! $maxDate || ! $this->tanggal) {
            return 'Riwayat';
        }

        return $this->tanggal->toDateString() === (string) $maxDate ? 'Aktif' : 'Riwayat';
    }
}