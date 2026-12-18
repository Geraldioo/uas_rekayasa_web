<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Models\KategoriEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::with('kategori')
            ->denganTerisi()
            ->cari($request->string('q')->toString())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->orderByDesc('tanggal_event')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.events.create', [
            'event' => new Event(['status' => 'buka', 'harga' => 0]),
            'kategori' => KategoriEvent::orderBy('nama')->get(),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        Event::create($request->validated());

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function show(Event $event): View
    {
        $event->load(['kategori', 'pendaftaran.peserta', 'pendaftaran.pembayaran']);

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', [
            'event' => $event,
            'kategori' => KategoriEvent::orderBy('nama')->get(),
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $data = $request->validated();

        if ((int) $data['kuota'] < $event->terisi) {
            return back()
                ->withInput()
                ->withErrors(['kuota' => 'Kuota tidak boleh lebih kecil dari jumlah pendaftar aktif ('.$event->terisi.').']);
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->pendaftaran()->exists()) {
            return back()->with('error', 'Event yang sudah memiliki pendaftar tidak dapat dihapus.');
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }
}
