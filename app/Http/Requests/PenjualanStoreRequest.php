<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class PenjualanStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'apoteker';
    }

    public function rules(): array
    {
        return [
            'tanggal_penjualan' => 'required|date',
            'obat_id' => 'required|exists:obats,id',
            'jumlah' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'obat_id.required' => 'Pilih salah satu obat.',
            'jumlah.min' => 'Jumlah penjualan minimal 1.',
        ];
    }
}
