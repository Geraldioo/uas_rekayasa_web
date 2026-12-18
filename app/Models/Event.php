<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Event extends Model
{
    use HasFactory;

    protected $table = 'event';

    protected $fillable = [
        'kategori_event_id',
        'judul',
        'deskripsi',
        'lokasi',
        'tanggal_event',
        'harga',
        'kuota',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_event' => 'datetime',
            'harga' => 'integer',
            'kuota' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriEvent::class, 'kategori_event_id');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'event_id');
    }

    public function peserta(): BelongsToMany
    {
        return $this->belongsToMany(Peserta::class, 'pendaftaran', 'event_id', 'peserta_id')
            ->withPivot('kode_tiket', 'status')
            ->withTimestamps();
    }

    public function pembayaran(): HasManyThrough
    {
        return $this->hasManyThrough(Pembayaran::class, Pendaftaran::class, 'event_id', 'pendaftaran_id');
    }

    public function scopeDenganTerisi(Builder $query): Builder
    {
        return $query->withCount([
            'pendaftaran as terisi_count' => fn ($q) => $q->where('status', '!=', 'batal'),
        ]);
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return $query->when($kata, function ($q) use ($kata) {
            $q->where(function ($w) use ($kata) {
                $w->where('judul', 'like', '%'.$kata.'%')
                    ->orWhere('lokasi', 'like', '%'.$kata.'%');
            });
        });
    }

    public function getTerisiAttribute(): int
    {
        if (array_key_exists('terisi_count', $this->attributes)) {
            return (int) $this->attributes['terisi_count'];
        }

        return $this->pendaftaran()->where('status', '!=', 'batal')->count();
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->terisi);
    }

    public function alasanTutup(): ?string
    {
        if ($this->status === 'tutup') {
            return 'Pendaftaran ditutup oleh panitia.';
        }

        if ($this->tanggal_event->isPast()) {
            return 'Tanggal event sudah terlewat.';
        }

        if ($this->sisaKuota() <= 0) {
            return 'Kuota event sudah penuh.';
        }

        return null;
    }

    public function pendaftaranDibuka(): bool
    {
        return $this->alasanTutup() === null;
    }
}
