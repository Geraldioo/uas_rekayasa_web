<?php

namespace App\Http\Controllers;

use App\Http\Requests\PembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PembayaranController extends Controller
{
    public function store(PembayaranRequest $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        Gate::authorize('kelola', $pendaftaran);

        $pendaftaran->load(['event', 'pembayaran']);

        if ($pendaftaran->status !== 'menunggu') {
            return back()->with('error', 'Bukti pembayaran hanya dapat diunggah saat status pendaftaran menunggu.');
        }

        if ($pendaftaran->event->harga <= 0) {
            return back()->with('error', 'Event ini gratis, tidak perlu mengunggah pembayaran.');
        }

        $file = $request->file('bukti');
        $path = $file->storeAs('bukti-pembayaran', Str::uuid()->toString().'.'.$file->extension(), 'local');
        $pathLama = $pendaftaran->pembayaran?->bukti_path;

        DB::transaction(function () use ($pendaftaran, $path) {
            $pendaftaran->pembayaran()->updateOrCreate([], [
                'jumlah' => $pendaftaran->event->harga,
                'bukti_path' => $path,
                'status' => 'menunggu',
                'dibayar_at' => now(),
            ]);
        });

        if ($pathLama) {
            Storage::disk('local')->delete($pathLama);
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    public function download(Pembayaran $pembayaran): StreamedResponse
    {
        Gate::authorize('download', $pembayaran);

        abort_unless(Storage::disk('local')->exists($pembayaran->bukti_path), 404, 'Berkas tidak ditemukan.');

        $ekstensi = pathinfo($pembayaran->bukti_path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download(
            $pembayaran->bukti_path,
            'bukti-'.$pembayaran->pendaftaran->kode_tiket.'.'.$ekstensi
        );
    }
}
