<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'id_product' => ['required', 'integer', 'exists:products,id'],
            'jumlah'     => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_product.required' => 'Produk wajib dipilih.',
            'id_product.integer'  => 'ID produk tidak valid.',
            'id_product.exists'   => 'Produk tidak ditemukan.',
            'jumlah.required'     => 'Jumlah produk wajib diisi.',
            'jumlah.integer'      => 'Jumlah produk harus berupa angka bulat.',
            'jumlah.min'          => 'Jumlah produk minimal 1.',
        ];
    }
}