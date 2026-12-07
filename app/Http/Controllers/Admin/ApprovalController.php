<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JoinRequest;
use App\Models\Member;
use App\Models\MemberNotice;
use App\Models\MembershipCard;
use App\Models\RegistrationPayment;
use App\Models\RenewalRequest;
use App\Models\User;
use App\Support\RrCodes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index()
    {
        return view('admin.approvals', [
            'pending' => JoinRequest::with('chapter')
                ->where('status', JoinRequest::STATUS_PENDING)
                ->orderBy('submitted_at')
                ->get(),
            'decided' => JoinRequest::with('chapter')
                ->whereIn('status', [JoinRequest::STATUS_APPROVED, JoinRequest::STATUS_REJECTED])
                ->orderByDesc('decided_at')
                ->get(),
            'pendingRenewals' => RenewalRequest::query()
                ->with(['member.chapter', 'member.cards'])
                ->where('status', RenewalRequest::STATUS_PENDING)
                ->orderBy('created_at')
                ->get(),
            'decidedRenewals' => RenewalRequest::query()
                ->with(['member.chapter', 'member.cards'])
                ->whereIn('status', [RenewalRequest::STATUS_APPROVED, RenewalRequest::STATUS_REJECTED])
                ->orderByDesc('decided_at')
                ->get(),
            'pendingRegistrations' => RegistrationPayment::query()
                ->with(['member.chapter'])
                ->where('status', RegistrationPayment::STATUS_PENDING)
                ->orderBy('created_at')
                ->get(),
            'decidedRegistrations' => RegistrationPayment::query()
                ->with(['member.chapter'])
                ->whereIn('status', [RegistrationPayment::STATUS_APPROVED, RegistrationPayment::STATUS_REJECTED])
                ->orderByDesc('decided_at')
                ->get(),
        ]);
    }

    public function approve(Request $request, JoinRequest $joinRequest)
    {
        if ($joinRequest->status !== JoinRequest::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan '.$joinRequest->request_code.' sudah diputuskan.');
        }

        $member = DB::transaction(function () use ($joinRequest) {
            $user = $joinRequest->user;

            // The join form made the account as pending. Approval activates it.
            if ($user !== null && $user->approved_at === null) {
                $user->update(['approved_at' => now()]);
            }

            $member = Member::create([
                'user_id' => $user?->id,
                'chapter_id' => $joinRequest->chapter_id,
                'name' => $joinRequest->name,
                'phone' => $joinRequest->phone,
                'bike' => $joinRequest->bike,
                'member_code' => RrCodes::memberCodeForChapter($joinRequest->chapter),
                'jabatan' => 'member',
                'joined_at' => now()->toDateString(),
            ]);

            $joinRequest->update([
                'status' => JoinRequest::STATUS_APPROVED,
                'decided_at' => now(),
            ]);

            return $member;
        });

        $message = $member->user_id !== null
            ? 'Pengajuan '.$joinRequest->request_code.' disetujui. Akun login '.$joinRequest->user->email.' aktif — rider dapat login dan mengaktifkan Rider Pass.'
            : 'Pengajuan '.$joinRequest->request_code.' disetujui. Profil rider '.$member->member_code.' dibuat tanpa akun — buat akun login di menu Riders.';

        return back()->with('status', $message);
    }

    public function reject(Request $request, JoinRequest $joinRequest)
    {
        if ($joinRequest->status !== JoinRequest::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan '.$joinRequest->request_code.' sudah diputuskan.');
        }

        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($joinRequest, $validated) {
            $joinRequest->update([
                'status' => JoinRequest::STATUS_REJECTED,
                'decided_at' => now(),
                'note' => $validated['note'] ?? null,
            ]);

            // Rejection deletes the pending account from the submit step.
            // Approved accounts and admin accounts stay.
            $user = $joinRequest->user;
            if ($user !== null
                && $user->approved_at === null
                && ! $user->member()->exists()
                && $user->role !== User::ROLE_ADMIN) {
                $user->delete();
            }
        });

        return back()->with('status', 'Pengajuan '.$joinRequest->request_code.' ditolak.');
    }

    public function approveRenewal(Request $request, RenewalRequest $renewal)
    {
        if ($renewal->status !== RenewalRequest::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan perpanjangan sudah diputuskan.');
        }

        $member = $renewal->member;
        $card = $member->cards()->orderByDesc('id')->first();

        if (! $card) {
            return back()->with('error', 'Rider Pass untuk '.$member->member_code.' belum ada — aktifkan dulu lewat menu Riders.');
        }

        // Approval adds one year to the current expiry date.
        // An expired card starts its new term from today.
        $expiredAt = DB::transaction(function () use ($renewal, $card) {
            $base = $card->expired_at->isFuture() ? $card->expired_at : now();

            $card->update([
                'expired_at' => $base->copy()->addYear(),
                'status' => MembershipCard::STATUS_ACTIVE,
            ]);

            $renewal->update([
                'status' => RenewalRequest::STATUS_APPROVED,
                'decided_at' => now(),
            ]);

            return $card->expired_at;
        });

        if ($member->user_id) {
            MemberNotice::create([
                'user_id' => $member->user_id,
                'type' => MemberNotice::TYPE_RENEWAL_APPROVED,
                'title' => 'Perpanjangan Disetujui',
                'body' => 'Membership '.$member->member_code.' diperpanjang hingga '.$expiredAt->translatedFormat('d F Y').'. Rider Pass Anda kini aktif.',
            ]);
        }

        return back()->with('status', 'Perpanjangan membership '.$member->member_code.' disetujui — berlaku hingga '.$card->expired_at->translatedFormat('d F Y').'.');
    }

    public function approveRegistration(Request $request, RegistrationPayment $payment)
    {
        if ($payment->status !== RegistrationPayment::STATUS_PENDING) {
            return back()->with('error', 'Pembayaran registrasi sudah diputuskan.');
        }

        $member = $payment->member;

        if ($member->cards()->where('status', MembershipCard::STATUS_ACTIVE)->exists()) {
            return back()->with('error', 'Rider Pass untuk '.$member->member_code.' sudah aktif.');
        }

        $expiredAt = DB::transaction(function () use ($payment, $member) {
            $card = MembershipCard::create([
                'member_id' => $member->id,
                'card_number' => $member->member_code,
                'issued_at' => now(),
                'expired_at' => now()->addYear(),
                'status' => MembershipCard::STATUS_ACTIVE,
            ]);

            $payment->update([
                'status' => RegistrationPayment::STATUS_APPROVED,
                'decided_at' => now(),
            ]);

            return $card->expired_at;
        });

        if ($member->user_id) {
            MemberNotice::create([
                'user_id' => $member->user_id,
                'type' => MemberNotice::TYPE_REGISTRATION_APPROVED,
                'title' => 'Pembayaran Registrasi Disetujui',
                'body' => 'Pembayaran untuk '.$member->member_code.' terverifikasi. Rider Pass Anda aktif berlaku hingga '.$expiredAt->translatedFormat('d F Y').'.',
            ]);
        }

        return back()->with('status', 'Pembayaran registrasi '.$member->member_code.' disetujui — Rider Pass aktif berlaku hingga '.$expiredAt->translatedFormat('d F Y').'.');
    }

    public function rejectRegistration(Request $request, RegistrationPayment $payment)
    {
        if ($payment->status !== RegistrationPayment::STATUS_PENDING) {
            return back()->with('error', 'Pembayaran registrasi sudah diputuskan.');
        }

        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $payment->update([
            'status' => RegistrationPayment::STATUS_REJECTED,
            'decided_at' => now(),
            'note' => $validated['note'] ?? null,
        ]);

        $member = $payment->member;

        if ($member->user_id) {
            MemberNotice::create([
                'user_id' => $member->user_id,
                'type' => MemberNotice::TYPE_REGISTRATION_REJECTED,
                'title' => 'Pembayaran Registrasi Ditolak',
                'body' => 'Bukti pembayaran registrasi untuk '.$member->member_code.' ditolak.'
                    .(isset($validated['note']) ? ' Alasan: '.$validated['note'] : '')
                    .' Silakan unggah ulang bukti pembayaran.',
            ]);
        }

        return back()->with('status', 'Pembayaran registrasi '.$member->member_code.' ditolak — rider dapat mengunggah ulang bukti.');
    }

    public function rejectRenewal(Request $request, RenewalRequest $renewal)
    {
        if ($renewal->status !== RenewalRequest::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan perpanjangan sudah diputuskan.');
        }

        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $renewal->update([
            'status' => RenewalRequest::STATUS_REJECTED,
            'decided_at' => now(),
            'note' => $validated['note'] ?? null,
        ]);

        $member = $renewal->member;

        if ($member->user_id) {
            MemberNotice::create([
                'user_id' => $member->user_id,
                'type' => MemberNotice::TYPE_RENEWAL_REJECTED,
                'title' => 'Perpanjangan Ditolak',
                'body' => 'Pengajuan perpanjangan untuk '.$member->member_code.' ditolak.'
                    .(isset($validated['note']) ? ' Alasan: '.$validated['note'] : ''),
            ]);
        }

        return back()->with('status', 'Pengajuan perpanjangan '.$renewal->member->member_code.' ditolak.');
    }
}
