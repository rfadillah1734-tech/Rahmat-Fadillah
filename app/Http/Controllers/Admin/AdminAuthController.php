<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email institusi wajib diisi.',
            'email.email' => 'Format email institusi tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $configuredEmail = (string) config('admin.email');
        $configuredPassword = (string) config('admin.password');

        if (
            $configuredPassword === ''
            || ! hash_equals($configuredEmail, $credentials['email'])
            || ! hash_equals($configuredPassword, $credentials['password'])
        ) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => $configuredEmail],
            [
                'name' => config('admin.name'),
                'password' => $configuredPassword,
            ],
        );

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
