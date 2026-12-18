<?php

namespace App\Policies;

use App\Models\Pendaftaran;
use App\Models\User;

class PendaftaranPolicy
{
    public function kelola(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->isPeserta() && $user->peserta?->id === $pendaftaran->peserta_id;
    }
}
