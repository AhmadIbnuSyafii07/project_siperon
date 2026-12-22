<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHargaTbsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal' => [
                'required',
                'date',
                Rule::unique('harga_tbs', 'tanggal')->whereNull('deleted_at'),
            ],
            'harga_per_kg' => ['required', 'integer', 'min:500', 'max:20000'],
            'catatan' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal berlaku wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.unique' => 'Tanggal ini sudah punya harga.',
            'harga_per_kg.required' => 'Harga per kg wajib diisi.',
            'harga_per_kg.integer' => 'Harga per kg harus berupa angka bulat.',
            'harga_per_kg.min' => 'Harga per kg minimal Rp500.',
            'harga_per_kg.max' => 'Harga per kg maksimal Rp20.000.',
            'catatan.max' => 'Catatan maksimal 150 karakter.',
        ];
    }
}