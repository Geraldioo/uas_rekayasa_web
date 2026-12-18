<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\PendaftaranException;
use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Http\Resources\EventResource;
use App\Http\Resources\PendaftaranResource;
use App\Models\Event;
use App\Services\PendaftaranService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $perPage = min(max($request->integer('per_page', 10), 1), 50);

        $paginator = Event::with('kategori')
            ->denganTerisi()
            ->cari($request->string('q')->toString())
            ->when($request->filled('kategori_event_id'), fn ($q) => $q->where('kategori_event_id', $request->integer('kategori_event_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->when($request->boolean('mendatang'), fn ($q) => $q->where('tanggal_event', '>=', now()))
            ->orderBy('tanggal_event')
            ->paginate($perPage)
            ->withQueryString();

        $data = $paginator->getCollection()
            ->map(fn ($event) => (new EventResource($event))->resolve())
            ->all();

        return $this->sukses($data, 'Daftar event berhasil diambil.', 200, [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ]);
    }

    public function show(Event $event): JsonResponse
    {
        $event->load('kategori');

        return $this->sukses((new EventResource($event))->resolve(), 'Detail event berhasil diambil.');
    }

    public function store(EventRequest $request): JsonResponse
    {
        $event = Event::create($request->validated());
        $event->load('kategori');

        return $this->sukses((new EventResource($event))->resolve(), 'Event berhasil dibuat.', 201);
    }

    public function update(EventRequest $request, Event $event): JsonResponse
    {
        $data = $request->validated();

        if ((int) $data['kuota'] < $event->terisi) {
            return $this->gagal('Kuota tidak boleh lebih kecil dari jumlah pendaftar aktif.', 422, [
                'kuota' => ['Kuota tidak boleh lebih kecil dari jumlah pendaftar aktif ('.$event->terisi.').'],
            ]);
        }

        $event->update($data);
        $event->load('kategori');

        return $this->sukses((new EventResource($event))->resolve(), 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event): JsonResponse
    {
        if ($event->pendaftaran()->exists()) {
            return $this->gagal('Event yang sudah memiliki pendaftar tidak dapat dihapus.');
        }

        $event->delete();

        return $this->sukses(null, 'Event berhasil dihapus.');
    }

    public function daftar(Request $request, Event $event, PendaftaranService $service): JsonResponse
    {
        $peserta = $request->user()->pesertaAtauGagal();

        try {
            $pendaftaran = $service->daftar($event, $peserta);
        } catch (PendaftaranException $e) {
            return $this->gagal($e->getMessage(), 422);
        }

        $pendaftaran->load('event');

        return $this->sukses((new PendaftaranResource($pendaftaran))->resolve(), 'Pendaftaran berhasil.', 201);
    }
}
