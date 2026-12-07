<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialRequest extends FormRequest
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
            'file'        => 'required|file|mimes:pdf,ppt,pptx,doc,docx,zip,mp4|max:51200',
            'password'    => 'required|string|min:4',
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'title.required'       => 'Judul wajib diisi.',
            'file.required'        => 'File materi wajib diunggah.',
            'file.mimes'           => 'Format file harus pdf, ppt, pptx, doc, docx, zip, atau mp4.',
            'file.max'             => 'Ukuran file maksimal 50 MB.',
            'password.required'    => 'Password materi wajib diisi.',
            'password.min'         => 'Password minimal 4 karakter.',
        ];
    }
}