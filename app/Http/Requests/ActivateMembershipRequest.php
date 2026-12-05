<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActivateMembershipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^[0-9+\-\s().]+$/'],
            'bike' => ['required', 'string', 'max:64'],
            'chapter_id' => ['required', 'integer', 'exists:chapters,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama (sesuai KTP) wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid.',
            'bike.required' => 'Model Royal Enfield wajib dipilih.',
            'chapter_id.required' => 'Chapter wajib dipilih.',
            'chapter_id.exists' => 'Chapter tidak ditemukan.',
        ];
    }
}
