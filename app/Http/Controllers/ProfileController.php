<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        $pointLogs = $user->pointLogs()
            ->latest('created_at')
            ->latest('id')
            ->paginate(15);

        return view('profile.show', compact('user', 'pointLogs'));
    }
}
