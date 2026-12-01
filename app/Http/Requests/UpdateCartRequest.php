<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'jumlah' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'jumlah.required' => 'Jumlah produk wajib diisi.',
            'jumlah.integer'  => 'Jumlah produk harus berupa angka bulat.',
            'jumlah.min'      => 'Jumlah produk minimal 1.',
        ];
    }
}