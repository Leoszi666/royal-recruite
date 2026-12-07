<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActivateMembershipRequest;
use App\Models\Chapter;
use App\Models\Member;
use App\Models\MembershipCard;
use App\Models\RegistrationPayment;
use App\Models\RenewalRequest;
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

        // A chapter change at activation sets a new member code (RR-{CODE}-{SEQ}).
        // Safe before the card exists — no printed card references the old code.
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

        // Pengurus benefit: the admin card is issued free of charge.
        if ($request->user()->isAdmin()) {
            $this->issueCard($member);

            return redirect()
                ->to(route('home').'#iuran')
                ->with('status', 'Rider Pass berhasil diaktifkan! Nomor member Anda '.$member->member_code.'.');
        }

        $hasPendingPayment = $member->registrationPayments()
            ->where('status', RegistrationPayment::STATUS_PENDING)
            ->exists();

        if ($hasPendingPayment) {
            return back()->with('error', 'Masih ada bukti pembayaran registrasi yang menunggu verifikasi pengurus.');
        }

        RegistrationPayment::create([
            'member_id' => $member->id,
            'amount' => config('royalrecruite.registration_fee'),
            'proof_path' => $request->file('proof')->store('registrations', 'public'),
            'status' => RegistrationPayment::STATUS_PENDING,
        ]);

        return redirect()
            ->to(route('home').'#iuran')
            ->with('status', 'Bukti pembayaran registrasi terkirim — menunggu verifikasi pengurus.');
    }

    private function issueCard(Member $member): MembershipCard
    {
        return MembershipCard::create([
            'member_id' => $member->id,
            'card_number' => $member->member_code,
            'issued_at' => now(),
            'expired_at' => now()->addYear(),
            'status' => MembershipCard::STATUS_ACTIVE,
        ]);
    }

    public function requestRenewal(Request $request)
    {
        // Pengurus benefit: renewal runs automatically — no proof needed.
        if ($request->user()->isAdmin()) {
            return back()->with('error', 'Perpanjangan pengurus diproses otomatis oleh sistem.');
        }

        $member = $request->user()->member;

        if (! $member) {
            return back()->with('error', 'Profil keanggotaan Anda belum dibuat oleh pengurus.');
        }

        if (! $member->cards()->exists()) {
            return back()->with('error', 'Aktifkan Rider Pass terlebih dahulu.');
        }

        $hasPending = RenewalRequest::query()
            ->where('member_id', $member->id)
            ->where('status', RenewalRequest::STATUS_PENDING)
            ->exists();

        if ($hasPending) {
            return back()->with('error', 'Masih ada pengajuan perpanjangan yang menunggu verifikasi pengurus.');
        }

        $request->validate([
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'proof.required' => 'Unggah bukti pembayaran terlebih dahulu.',
            'proof.image' => 'Bukti pembayaran harus berupa gambar.',
            'proof.mimes' => 'Bukti pembayaran harus berupa JPG, PNG, atau WEBP.',
            'proof.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        RenewalRequest::create([
            'member_id' => $member->id,
            'proof_path' => $request->file('proof')->store('renewals', 'public'),
            'status' => RenewalRequest::STATUS_PENDING,
        ]);

        return redirect()
            ->to(route('home').'#iuran')
            ->with('status', 'Bukti pembayaran terkirim — menunggu verifikasi pengurus.');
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

        return redirect()
            ->to(route('home').'#iuran')
            ->with('status', 'Tanda tangan kartu member diperbarui.')
            ->with('card-updated', true);
    }

    private function storeReplacement(Request $request, string $key, ?string $currentPath, string $directory): string
    {
        if ($currentPath) {
            Storage::disk('public')->delete($currentPath);
        }

        return $request->file($key)->store($directory, 'public');
    }
}
