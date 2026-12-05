<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJoinRequestRequest extends FormRequest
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
            'stnk' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid.',
            'bike.required' => 'Model Royal Enfield wajib dipilih.',
            'chapter_id.required' => 'Chapter wajib dipilih.',
            'chapter_id.exists' => 'Chapter tidak ditemukan.',
            'stnk.file' => 'Berkas STNK tidak valid.',
            'stnk.mimes' => 'STNK harus berupa berkas JPG, PNG, WEBP, atau PDF.',
            'stnk.max' => 'Ukuran berkas STNK maksimal 4 MB.',
        ];
    }
}
