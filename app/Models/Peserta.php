<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peserta extends Model
{
    use HasFactory;

    protected $table = 'peserta';

    protected $fillable = ['nama', 'no_hp', 'instansi'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'peserta_id');
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'pendaftaran', 'peserta_id', 'event_id')
            ->withPivot('kode_tiket', 'status')
            ->withTimestamps();
    }
}
