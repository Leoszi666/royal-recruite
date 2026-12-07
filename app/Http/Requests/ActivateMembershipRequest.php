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
        // Pengurus activates the card without a payment; members submit
        // a QRIS payment proof that an admin verifies afterwards.
        $proofRequired = ! $this->user()?->isAdmin();

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^[0-9+\-\s().]+$/'],
            'bike' => ['required', 'string', 'max:64'],
            'chapter_id' => ['required', 'integer', 'exists:chapters,id'],
            'proof' => [$proofRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
            'proof.required' => 'Unggah bukti pembayaran registrasi terlebih dahulu.',
            'proof.image' => 'Bukti pembayaran harus berupa gambar.',
            'proof.mimes' => 'Bukti pembayaran harus berupa JPG, PNG, atau WEBP.',
            'proof.max' => 'Ukuran berkas maksimal 2 MB.',
        ];
    }
}
