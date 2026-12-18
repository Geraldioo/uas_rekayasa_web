<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PesanIndonesia;
use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    use PesanIndonesia;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tanggal = ['required', 'date'];

        if ($this->isMethod('POST')) {
            $tanggal[] = 'after:now';
        }

        return [
            'kategori_event_id' => ['required', 'integer', 'exists:kategori_event,id'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tanggal_event' => $tanggal,
            'harga' => ['required', 'integer', 'min:0'],
            'kuota' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:buka,tutup'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori_event_id' => 'Kategori',
            'judul' => 'Judul event',
            'deskripsi' => 'Deskripsi',
            'lokasi' => 'Lokasi',
            'tanggal_event' => 'Tanggal event',
            'harga' => 'Harga',
            'kuota' => 'Kuota',
            'status' => 'Status',
        ];
    }
}
