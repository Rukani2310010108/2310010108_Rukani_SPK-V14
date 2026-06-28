<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ObatUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'kode_obat' => [
                'required',
                'string',
                'max:50',
                Rule::unique('obats')->ignore($this->obat->id),
            ],
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'stok_saat_ini' => 'required|integer|min:0',
            'stok_minimal' => 'required|integer|min:0',
            'stok_maksimal' => 'required|integer|min:0',
            'lead_time' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'tanggal_kadaluarsa' => 'required|date',
        ];
    }
}
