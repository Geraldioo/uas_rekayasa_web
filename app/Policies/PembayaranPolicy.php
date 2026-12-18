<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\User;

class PembayaranPolicy
{
    public function download(User $user, Pembayaran $pembayaran): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $pembayaran->pendaftaran->peserta->user_id === $user->id;
    }
}
