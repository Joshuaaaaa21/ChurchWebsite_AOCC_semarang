<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()?->is_active) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function authenticate(AdminLoginRequest $request): RedirectResponse
    {
        $credentials = [
            'username' => Str::lower(trim((string) $request->validated('username'))),
            'password' => (string) $request->validated('password'),
            'is_active' => true,
        ];

        $remember = (bool) $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors([
                    'username' => 'Username atau kata sandi salah, atau akun tidak aktif.',
                ]);
        }

        $request->session()->regenerate();

        /** @var User|null $user */
        $user = Auth::user();
        if ($user !== null) {
            $user->forceFill(['last_login_at' => now()])->save();
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('status', 'Anda berhasil keluar dari panel admin.');
    }
}
