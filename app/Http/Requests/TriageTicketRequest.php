<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TriageTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isKoordinator() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'assignee_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_PETUGAS),
            ],
            'impact' => ['required', 'integer', 'between:1,3'],
            'urgency' => ['required', 'integer', 'between:1,3'],
            'triage_note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'assignee_id.required' => 'Petugas penanggung jawab wajib dipilih saat triase.',
            'assignee_id.exists' => 'Pengguna yang dipilih bukan Petugas yang valid.',
            'impact.between' => 'Tingkat dampak harus bernilai 1 sampai 3.',
            'urgency.between' => 'Tingkat urgensi harus bernilai 1 sampai 3.',
        ];
    }
}
