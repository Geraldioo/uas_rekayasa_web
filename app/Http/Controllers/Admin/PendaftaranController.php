<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function index(Request $request): View
    {
        $kata = $request->string('q')->toString();

        $pendaftaran = Pendaftaran::with(['event', 'peserta', 'pembayaran'])
            ->when($kata, function ($q) use ($kata) {
                $q->where(function ($w) use ($kata) {
                    $w->where('kode_tiket', 'like', '%'.$kata.'%')
                        ->orWhereHas('peserta', fn ($p) => $p->where('nama', 'like', '%'.$kata.'%'))
                        ->orWhereHas('event', fn ($e) => $e->where('judul', 'like', '%'.$kata.'%'));
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pendaftaran.index', compact('pendaftaran'));
    }

    public function konfirmasi(Pendaftaran $pendaftaran): RedirectResponse
    {
        $pendaftaran->load(['event', 'pembayaran']);

        if ($pendaftaran->status !== 'menunggu') {
            return back()->with('error', 'Hanya pendaftaran berstatus menunggu yang dapat dikonfirmasi.');
        }

        if ($pendaftaran->event->harga > 0 && ! $pendaftaran->pembayaran) {
            return back()->with('error', 'Peserta belum mengunggah bukti pembayaran.');
        }

        DB::transaction(function () use ($pendaftaran) {
            $pendaftaran->update(['status' => 'terkonfirmasi']);
            $pendaftaran->pembayaran?->update(['status' => 'terverifikasi']);
        });

        return back()->with('success', 'Pendaftaran berhasil dikonfirmasi.');
    }

    public function batal(Pendaftaran $pendaftaran): RedirectResponse
    {
        $pendaftaran->load('pembayaran');

        if ($pendaftaran->status === 'batal') {
            return back()->with('error', 'Pendaftaran sudah dibatalkan.');
        }

        DB::transaction(function () use ($pendaftaran) {
            $pendaftaran->update(['status' => 'batal']);
            $pendaftaran->pembayaran?->update(['status' => 'ditolak']);
        });

        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
