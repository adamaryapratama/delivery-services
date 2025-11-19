<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArmadaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_armada' => 'required|string|max:100',
            'kategori'    => 'required|in:Kecil,Besar',
            'kapasitas'   => 'nullable|numeric',
            'stock'       => 'required|integer|min:0'
        ];
    }
}
