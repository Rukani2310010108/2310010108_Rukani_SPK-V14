<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KriteriaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'kode_kriteria' => [
                'required',
                'string',
                'max:10',
                Rule::unique('kriteria_smarts')->ignore($this->kriterium->id ?? $this->route('kriterium')),
            ],
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0|max:100',
            'jenis' => 'required|in:benefit,cost',
        ];
    }
}
