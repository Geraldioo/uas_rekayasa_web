<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PesanIndonesia;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriEventRequest extends FormRequest
{
    use PesanIndonesia;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori_event', 'nama')->ignore($this->route('kategori')),
            ],
            'deskripsi' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'Nama kategori',
            'deskripsi' => 'Deskripsi',
        ];
    }
}
