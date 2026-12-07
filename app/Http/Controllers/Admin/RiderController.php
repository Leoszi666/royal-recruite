<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiderController extends Controller
{
    public function index()
    {
        return view('admin.riders', [
            'members' => Member::with(['user', 'chapter'])
                ->orderBy('member_code')
                ->get(),
            'jabatanOptions' => Member::JABATAN_LABELS,
        ]);
    }

    /**
     * The admin makes login accounts manually. Approval of a join request
     * makes only a member profile, without an account.
     */
    public function storeAccount(Request $request, Member $member)
    {
        if ($member->user_id && $member->user) {
            return back()->with('error', $member->name.' sudah memiliki akun login.');
        }

        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($member, $validated) {
            $user = User::create([
                'name' => $member->name,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'phone' => $member->phone,
                'role' => User::ROLE_MEMBER,
            ]);

            $member->update(['user_id' => $user->id]);
        });

        return back()->with('status', 'Akun login untuk '.$member->name.' ('.$validated['email'].') berhasil dibuat.');
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'jabatan' => [
                'required',
                'in:'.implode(',', Member::JABATAN),
                function (string $attribute, mixed $value, Closure $fail) use ($member): void {
                    if (! in_array($value, Member::JABATAN_SINGLE, true)) {
                        return;
                    }

                    $taken = Member::query()
                        ->where('chapter_id', $member->chapter_id)
                        ->where('jabatan', $value)
                        ->whereKeyNot($member->getKey())
                        ->exists();

                    if ($taken) {
                        $fail(Member::JABATAN_LABELS[$value]
                            .' untuk Chapter '.$member->chapter->name
                            .' sudah diisi rider lain.');
                    }
                },
            ],
        ]);

        $member->update(['jabatan' => $validated['jabatan']]);

        return back()->with('status', 'Jabatan '.$member->name.' diperbarui.');
    }
}
