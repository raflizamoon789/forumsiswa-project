<?php

namespace App\Http\Controllers;

use App\Support\UserRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('auth.password-edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => array_merge(UserRules::password(true), ['confirmed', 'different:current_password']),
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.different'                => 'Password baru harus berbeda dari password lama.',
        ]);

        $request->user()->forceFill([
            'password' => Hash::make($request->password),
        ])->save();

        return redirect()->route('password.edit')->with('status', 'Password berhasil diubah.');
    }
}
