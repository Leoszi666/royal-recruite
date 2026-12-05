<?php

namespace App\Support;

use App\Models\Chapter;
use App\Models\JoinRequest;
use App\Models\Member;
use Illuminate\Support\Str;

class RrCodes
{
    /**
     * Nomor member berurutan per chapter: RR-{KODE}-{SEQ} (Q3).
     * Menghitung baris terhapus (soft delete) agar kode tidak bentrok.
     */
    public static function memberCodeForChapter(Chapter $chapter): string
    {
        $prefix = 'RR-'.$chapter->code.'-';

        $maxSequence = Member::withTrashed()
            ->where('member_code', 'like', $prefix.'%')
            ->get()
            ->map(fn (Member $member) => (int) Str::after($member->member_code, $prefix))
            ->max();

        return $prefix.sprintf('%03d', ($maxSequence ?? 0) + 1);
    }

    public static function joinRequestCode(): string
    {
        $maxSequence = JoinRequest::query()
            ->get(['request_code'])
            ->map(fn (JoinRequest $request) => (int) Str::after($request->request_code, 'JR-'))
            ->max();

        return 'JR-'.str_pad((string) (($maxSequence ?? 0) + 1), 4, '0', STR_PAD_LEFT);
    }
}
