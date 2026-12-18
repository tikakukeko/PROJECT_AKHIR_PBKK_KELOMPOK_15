<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPelapor() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'impact' => ['required', 'integer', 'between:1,3'],
            'urgency' => ['required', 'integer', 'between:1,3'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori layanan wajib dipilih.',
            'category_id.exists' => 'Kategori layanan tidak valid atau tidak aktif.',
            'title.required' => 'Judul laporan wajib diisi.',
            'title.min' => 'Judul laporan minimal 5 karakter.',
            'description.required' => 'Deskripsi kendala wajib diisi.',
            'description.min' => 'Deskripsi kendala minimal 10 karakter.',
            'impact.between' => 'Tingkat dampak harus bernilai 1 (Rendah), 2 (Sedang), atau 3 (Tinggi).',
            'urgency.between' => 'Tingkat urgensi harus bernilai 1 (Rendah), 2 (Sedang), atau 3 (Tinggi).',
        ];
    }
}
