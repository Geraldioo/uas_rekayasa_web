<?php

namespace App\Http\Requests\Concerns;

trait PesanIndonesia
{
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'numeric' => ':attribute harus berupa angka.',
            'email' => 'Format :attribute tidak valid.',
            'unique' => ':attribute sudah digunakan.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'in' => ':attribute yang dipilih tidak valid.',
            'date' => ':attribute bukan tanggal yang valid.',
            'after' => ':attribute harus setelah waktu sekarang.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'regex' => 'Format :attribute tidak valid.',
            'file' => ':attribute harus berupa berkas.',
            'mimes' => ':attribute harus berupa berkas dengan format :values.',
            'max' => [
                'string' => ':attribute maksimal :max karakter.',
                'file' => 'Ukuran :attribute maksimal :max KB.',
                'numeric' => ':attribute maksimal :max.',
            ],
            'min' => [
                'string' => ':attribute minimal :min karakter.',
                'numeric' => ':attribute minimal :min.',
            ],
        ];
    }
}
