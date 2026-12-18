<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::with('kategori')
            ->denganTerisi()
            ->cari($request->string('q')->toString())
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_event_id', $request->integer('kategori')))
            ->where('tanggal_event', '>=', now())
            ->orderBy('tanggal_event')
            ->paginate(9)
            ->withQueryString();

        return view('peserta.events.index', [
            'events' => $events,
            'kategori' => KategoriEvent::orderBy('nama')->get(),
        ]);
    }

    public function show(Request $request, Event $event): View
    {
        $event->load('kategori');

        $pendaftaran = $request->user()
            ->pesertaAtauGagal()
            ->pendaftaran()
            ->where('event_id', $event->id)
            ->first();

        return view('peserta.events.show', compact('event', 'pendaftaran'));
    }
}
