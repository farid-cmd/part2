<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return redirect()->route('filament.user.auth.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        $response = Http::withHeaders([
            'x-api-key' => env('SSO_API_KEY'),
            'Accept'    => 'application/json',
        ])->post(env('SSO_API_BASE_URL') . '/login', [
            'username' => $username,
            'password' => $password,
        ]);

        if ($response->failed()) {
            return back()->withErrors([
                'username' => 'Login gagal! (status: ' . $response->status() . ')',
            ])->withInput();
        }

        $data = $response->json();
        $userData = $data['user'] ?? null;

        if (! $userData || ! isset($userData['email'])) {
            return back()->withErrors([
                'username' => 'Respon dari SSO tidak valid.',
            ])->withInput();
        }

        // Simpan / update user
        $user = User::updateOrCreate(
            ['email' => $userData['email']],
            [
                'name'     => $userData['username'] ?? 'Guest',
                'username' => $userData['username'] ?? null,
                'role'     => $userData['role'] ?? 'mahasiswa',
                'password' => Hash::make($password),
            ]
        );

        // Login user
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('filament.user.pages.dashboard'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('sso_user');
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('filament.user.auth.login');
    }
}
