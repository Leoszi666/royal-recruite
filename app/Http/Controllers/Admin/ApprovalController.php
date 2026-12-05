<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JoinRequest;
use App\Models\Member;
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
        ]);
    }

    public function approve(Request $request, JoinRequest $joinRequest)
    {
        if ($joinRequest->status !== JoinRequest::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan '.$joinRequest->request_code.' sudah diputuskan.');
        }

        $member = DB::transaction(function () use ($joinRequest) {
            $user = $joinRequest->user;

            // Akun dibuat sejak submit pengajuan (pending);
            // approval langsung mengaktifkannya.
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

            // Penolakan menghapus akun pending yang dibuat saat submit;
            // akun lama (sudah aktif) dan pengurus tetap dipertahankan.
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
}
