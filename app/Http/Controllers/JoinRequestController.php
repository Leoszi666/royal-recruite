<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJoinRequestRequest;
use App\Models\JoinRequest;
use App\Models\User;
use App\Support\RrCodes;
use Illuminate\Support\Facades\DB;

class JoinRequestController extends Controller
{
    public function store(StoreJoinRequestRequest $request)
    {
        $data = $request->validated();

        $joinRequest = DB::transaction(function () use ($request, $data) {
            // Registration is a membership request. The system makes the
            // account as pending. Admin approval activates the account.
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone' => $data['phone'],
                'role' => User::ROLE_MEMBER,
                'approved_at' => null,
            ]);

            if ($request->hasFile('stnk')) {
                $data['stnk_path'] = $request->file('stnk')->store('join-requests/stnk', 'public');
            }
            unset($data['stnk'], $data['email'], $data['password']);

            return JoinRequest::create([
                ...$data,
                'user_id' => $user->id,
                'request_code' => RrCodes::joinRequestCode(),
                'status' => JoinRequest::STATUS_PENDING,
                'submitted_at' => now(),
            ]);
        });

        return redirect()
            ->to(route('home').'#iuran')
            ->with('status', 'Pengajuan berhasil dikirim — menunggu persetujuan pengurus.');
    }
}
