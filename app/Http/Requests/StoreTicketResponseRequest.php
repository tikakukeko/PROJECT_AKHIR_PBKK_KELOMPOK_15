<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ticket = $this->route('ticket');

        return $ticket && ($this->user()?->can('respond', $ticket) ?? false);
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:2', 'max:2000'],
            'is_internal_note' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Pesan tanggapan tidak boleh kosong.',
            'message.min' => 'Pesan tanggapan minimal 2 karakter.',
            'message.max' => 'Pesan tanggapan maksimal 2000 karakter.',
        ];
    }
}
