<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JoinRequest;
use App\Models\Member;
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
            $member = Member::create([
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

        return back()->with('status', 'Pengajuan '.$joinRequest->request_code.' disetujui. Profil rider '.$member->member_code.' dibuat tanpa akun — buat akun login di menu Riders.');
    }

    public function reject(Request $request, JoinRequest $joinRequest)
    {
        if ($joinRequest->status !== JoinRequest::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan '.$joinRequest->request_code.' sudah diputuskan.');
        }

        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $joinRequest->update([
            'status' => JoinRequest::STATUS_REJECTED,
            'decided_at' => now(),
            'note' => $validated['note'] ?? null,
        ]);

        return back()->with('status', 'Pengajuan '.$joinRequest->request_code.' ditolak.');
    }
}
