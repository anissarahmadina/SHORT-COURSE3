<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyMaterialPasswordRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'password' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'password.required' => 'Password wajib diisi.',
        ];
    }
}