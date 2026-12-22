<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');
        $media = $this->route('media');
        $mediaId = is_object($media) ? $media->id : $media;

        return [
            'title' => [
                ...($isUpdate ? ['sometimes'] : []),
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($mediaId),
            ],
            'type' => ($isUpdate ? 'sometimes|' : '') . 'required|string|max:100',
            'genre' => ($isUpdate ? 'sometimes|' : '') . 'required|string|max:100',
            'rating' => 'nullable|numeric|min:0|max:10',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media ini sudah ada di katalog FlipPlay. Gunakan judul lain.',
            'type.required' => 'Tipe media wajib diisi.',
            'genre.required' => 'Genre media wajib diisi.',
            'thumbnail.image' => 'File yang diunggah harus berupa gambar.',
            'thumbnail.mimes' => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
            'thumbnail.max' => 'Ukuran maksimal file thumbnail adalah 2 MB (2048 KB).',
        ];
    }
}
