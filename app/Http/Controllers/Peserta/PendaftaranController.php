<?php

namespace App\Http\Controllers\Peserta;

use App\Exceptions\PendaftaranException;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Pendaftaran;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function index(Request $request): View
    {
        $pendaftaran = $request->user()
            ->pesertaAtauGagal()
            ->pendaftaran()
            ->with(['event.kategori', 'pembayaran'])
            ->latest()
            ->paginate(10);

        return view('peserta.pendaftaran.index', compact('pendaftaran'));
    }

    public function store(Request $request, Event $event, PendaftaranService $service): RedirectResponse
    {
        $peserta = $request->user()->pesertaAtauGagal();

        try {
            $pendaftaran = $service->daftar($event, $peserta);
        } catch (PendaftaranException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('peserta.pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil. Kode tiket Anda: '.$pendaftaran->kode_tiket);
    }

    public function destroy(Pendaftaran $pendaftaran): RedirectResponse
    {
        Gate::authorize('kelola', $pendaftaran);

        if ($pendaftaran->status !== 'menunggu') {
            return back()->with('error', 'Hanya pendaftaran berstatus menunggu yang dapat dibatalkan.');
        }

        $pendaftaran->load('pembayaran');

        if ($pendaftaran->pembayaran) {
            Storage::disk('local')->delete($pendaftaran->pembayaran->bukti_path);
        }

        $pendaftaran->delete();

        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
