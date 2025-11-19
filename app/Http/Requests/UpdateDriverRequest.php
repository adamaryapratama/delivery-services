<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDriverRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'nama_driver' => 'required|string|max:100',
            'no_hp'       => 'required|max:20',
            'alamat'      => 'nullable|string|max:255',
            'type_sim'    => 'nullable|string',
            'sim_number'  => 'nullable|string',
            'sim_expired' => 'nullable',
        ];
    }

}
