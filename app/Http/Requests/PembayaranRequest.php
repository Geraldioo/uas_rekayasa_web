<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PesanIndonesia;
use Illuminate\Foundation\Http\FormRequest;

class PembayaranRequest extends FormRequest
{
    use PesanIndonesia {
        messages as pesanUmum;
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return array_merge($this->pesanUmum(), [
            'bukti.mimes' => 'Bukti pembayaran harus berupa berkas JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);
    }

    public function attributes(): array
    {
        return [
            'bukti' => 'Bukti pembayaran',
        ];
    }
}
