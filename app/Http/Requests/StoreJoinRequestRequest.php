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
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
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
            'email.required' => 'Email wajib diisi — akan menjadi akun login Anda.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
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
