<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (
            !$user ||
            !Hash::check($validated['password'], $user->password)
        ) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password tidak sesuai.');
        }

        $request->session()->regenerate();

        $request->session()->put([
            'admin_id' => $user->id,
            'admin_name' => $user->name,
            'admin_email' => $user->email,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Selamat datang, ' . $user->name . '.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_id',
            'admin_name',
            'admin_email',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Kamu berhasil logout.');
    }
}