<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHargaTbsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $hargaTbs = $this->route('hargaTbs');

        return [
            'tanggal' => [
                'required',
                'date',
                Rule::unique('harga_tbs', 'tanggal')
                    ->ignore($hargaTbs?->id)
                    ->whereNull('deleted_at'),
            ],
            'harga_per_kg' => ['required', 'integer', 'min:500', 'max:20000'],
            'catatan' => ['nullable', 'string', 'max:150'],
            'alasan' => ['required', 'string', 'min:5', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal berlaku wajib diisi.',
            'tanggal.unique' => 'Tanggal ini sudah punya harga.',
            'harga_per_kg.min' => 'Harga per kg minimal Rp500.',
            'harga_per_kg.max' => 'Harga per kg maksimal Rp20.000.',
            'alasan.required' => 'Alasan perubahan wajib diisi.',
            'alasan.min' => 'Alasan perubahan minimal 5 karakter.',
        ];
    }
}