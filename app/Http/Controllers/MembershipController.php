<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActivateMembershipRequest;
use App\Models\Chapter;
use App\Models\MembershipCard;
use App\Support\RrCodes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MembershipController extends Controller
{
    public function activate(ActivateMembershipRequest $request)
    {
        $member = $request->user()->member;

        if (! $member) {
            return back()->with('error', 'Profil keanggotaan Anda belum dibuat oleh pengurus.');
        }

        if ($member->cards()->where('status', MembershipCard::STATUS_ACTIVE)->exists()) {
            return back()->with('error', 'Rider Pass Anda sudah aktif.');
        }

        $data = $request->validated();

        $chapter = Chapter::findOrFail($data['chapter_id']);

        // Pindah chapter saat aktivasi menyesuaikan nomor member (RR-{KODE}-{SEQ}).
        if ($member->chapter_id !== $chapter->id) {
            $member->chapter_id = $chapter->id;
            $member->member_code = RrCodes::memberCodeForChapter($chapter);
        }

        $member->fill([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'bike' => $data['bike'],
        ]);
        $member->save();

        MembershipCard::create([
            'member_id' => $member->id,
            'card_number' => $member->member_code,
            'issued_at' => now(),
            'expired_at' => now()->addYear(),
            'status' => MembershipCard::STATUS_ACTIVE,
        ]);

        return redirect()
            ->to(route('home').'#iuran')
            ->with('status', 'Rider Pass berhasil diaktifkan! Nomor member Anda '.$member->member_code.'.');
    }

    public function renew(Request $request)
    {
        $member = $request->user()->member;

        $card = $member?->cards()->orderByDesc('id')->first();

        if (! $card) {
            return back()->with('error', 'Aktifkan Rider Pass terlebih dahulu.');
        }

        // Perpanjangan menambah 1 tahun dari masa berlaku berjalan;
        // kartu yang sudah kedaluwarsa dihitung dari hari ini.
        $base = $card->expired_at->isFuture() ? $card->expired_at : now();

        $card->update([
            'expired_at' => $base->copy()->addYear(),
            'status' => MembershipCard::STATUS_ACTIVE,
        ]);

        return redirect()
            ->to(route('home').'#iuran')
            ->with('status', 'Membership diperpanjang hingga '.$card->expired_at->translatedFormat('d F Y').'.');
    }

    public function edit(Request $request)
    {
        $member = $request->user()->member;

        if (! $member) {
            return redirect()->to(route('home').'#iuran')->with('error', 'Profil keanggotaan Anda belum dibuat oleh pengurus.');
        }

        return view('membership.edit', ['member' => $member]);
    }

    public function updatePhoto(Request $request)
    {
        $member = $request->user()->member;

        if (! $member) {
            return back()->with('error', 'Profil keanggotaan Anda belum dibuat oleh pengurus.');
        }

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Pilih berkas foto terlebih dahulu.',
            'photo.image' => 'Berkas harus berupa gambar.',
            'photo.mimes' => 'Foto harus berupa JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $member->photo_path = $this->storeReplacement($request, 'photo', $member->photo_path, 'members/photos');
        $member->save();

        return back()->with('status', 'Foto kartu member diperbarui.');
    }

    public function updateSignature(Request $request)
    {
        $member = $request->user()->member;

        if (! $member) {
            return back()->with('error', 'Profil keanggotaan Anda belum dibuat oleh pengurus.');
        }

        $request->validate([
            'signature' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'signature.required' => 'Pilih berkas tanda tangan terlebih dahulu.',
            'signature.image' => 'Berkas harus berupa gambar.',
            'signature.mimes' => 'Tanda tangan harus berupa JPG, PNG, atau WEBP.',
            'signature.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $member->signature_path = $this->storeReplacement($request, 'signature', $member->signature_path, 'members/signatures');
        $member->save();

        return back()->with('status', 'Tanda tangan kartu member diperbarui.');
    }

    private function storeReplacement(Request $request, string $key, ?string $currentPath, string $directory): string
    {
        if ($currentPath) {
            Storage::disk('public')->delete($currentPath);
        }

        return $request->file($key)->store($directory, 'public');
    }
}
