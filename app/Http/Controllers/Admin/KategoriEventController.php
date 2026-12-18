<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KategoriEventRequest;
use App\Models\KategoriEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriEventController extends Controller
{
    public function index(Request $request): View
    {
        $kata = $request->string('q')->toString();

        $kategori = KategoriEvent::withCount('events')
            ->when($kata, fn ($q) => $q->where('nama', 'like', '%'.$kata.'%'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create(): View
    {
        return view('admin.kategori.create', ['kategori' => new KategoriEvent()]);
    }

    public function store(KategoriEventRequest $request): RedirectResponse
    {
        KategoriEvent::create($request->validated());

        return redirect()->route('admin.kategori-event.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(KategoriEvent $kategori): View
    {
        $kategori->load(['events' => fn ($q) => $q->orderBy('tanggal_event')]);

        return view('admin.kategori.show', compact('kategori'));
    }

    public function edit(KategoriEvent $kategori): View
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(KategoriEventRequest $request, KategoriEvent $kategori): RedirectResponse
    {
        $kategori->update($request->validated());

        return redirect()->route('admin.kategori-event.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriEvent $kategori): RedirectResponse
    {
        if ($kategori->events()->exists()) {
            return back()->with('error', 'Kategori yang masih memiliki event tidak dapat dihapus.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori-event.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
