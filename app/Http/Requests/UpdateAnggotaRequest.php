<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAnggotaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'id' => [
                Rule::unique('anggotas')->ignore($this->route('anggota')),
            ],
            'nama'=>['required','max:100'],
            'jeniskelamin'=>['required'],
            'usia'=>['required'],
            'ttl'=>['required'],
            'tgl'=>['required'],
            'alamat'=>['required'],
            'pekerjaan'=>['required'],
            'nohp'=>['required'],
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keahlian_ids'=>['required','array','min:2'],
            'pendidikan_id'=>['required'],
        ];
    }
}
