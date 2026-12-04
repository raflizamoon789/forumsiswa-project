<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $leaders = User::query()
            ->where('role', 'siswa')
            ->select('id', 'name', 'username', 'points')
            ->orderByDesc('points')
            ->orderBy('id')
            ->limit(10)
            ->get();

        $me = $request->user();
        $myRank = null;

        if ($me && $me->role === 'siswa') {
            $myRank = User::where('role', 'siswa')
                ->where(function ($q) use ($me) {
                    $q->where('points', '>', $me->points)
                        ->orWhere(fn ($q2) => $q2->where('points', $me->points)->where('id', '<', $me->id));
                })
                ->count() + 1;
        }

        return view('leaderboard.index', compact('leaders', 'me', 'myRank'));
    }
}
