<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function edit(Request $request)
    {
        return view('admin.akun', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($request->user()->id)],
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Password saat ini tidak cocok.',
            'current_password.required_with' => 'Masukkan password saat ini untuk mengganti password.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $request->user()->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
        ])->save();

        if (! empty($data['new_password'])) {
            $request->user()->forceFill([
                'password' => Hash::make($data['new_password']),
            ])->save();

            $request->session()->regenerate();

            return back()->with('success', 'Profil & password berhasil diperbarui.');
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
