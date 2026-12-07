<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMaterialRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'file'        => 'nullable|file|mimes:pdf,mp4|max:51200',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'password'    => 'nullable|string|min:4',
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'title.required'       => 'Judul wajib diisi.',
            'file.mimes'           => 'Format file harus pdf atau mp4.',
            'file.max'             => 'Ukuran file maksimal 50 MB.',
            'cover.image'          => 'Cover harus berupa gambar.',
            'cover.mimes'          => 'Cover harus JPG, PNG, atau WEBP.',
            'cover.max'            => 'Ukuran cover maksimal 2 MB.',
            'password.min'         => 'Password minimal 4 karakter.',
        ];
    }
}