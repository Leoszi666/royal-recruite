<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Member;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /** @var Member|null $member */
        $member = $request->user()->member()->with('chapter')->first();

        $card = $member?->cards()->orderByDesc('id')->first();

        return view('dashboard', [
            'member' => $member,
            'card' => $card,
            'chapters' => $member && ! $card
                ? Chapter::query()->where('is_active', true)->orderBy('name')->get()
                : collect(),
            'bikeModels' => config('royalrecruite.bike_models'),
        ]);
    }
}
