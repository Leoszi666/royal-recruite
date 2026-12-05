<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJoinRequestRequest;
use App\Models\Chapter;
use App\Models\JoinRequest;
use App\Support\RrCodes;

class JoinRequestController extends Controller
{
    public function create()
    {
        return view('join', [
            'chapters' => Chapter::query()->where('is_active', true)->orderBy('name')->get(),
            'bikeModels' => config('royalrecruite.bike_models'),
        ]);
    }

    public function store(StoreJoinRequestRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('stnk')) {
            $data['stnk_path'] = $request->file('stnk')->store('join-requests/stnk', 'public');
        }
        unset($data['stnk']);

        $joinRequest = JoinRequest::create([
            ...$data,
            'request_code' => RrCodes::joinRequestCode(),
            'status' => JoinRequest::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('join.create')
            ->with('status', 'Pengajuan '.$joinRequest->request_code.' berhasil dikirim. Pengurus akan meninjau berkas Anda; akun dibuat manual oleh admin setelah disetujui.');
    }
}
