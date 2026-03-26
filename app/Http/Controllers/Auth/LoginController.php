<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }

        // Dev autofill: all roles, one active user per role (null if none)
        $devAccounts = [];
        if (app()->environment('local', 'development')) {
            Role::with('users')->get()->each(function ($role) use (&$devAccounts) {
                $user = $role->users()->where('is_active', true)->first();
                $devAccounts[] = [
                    'role'      => $role->name,
                    'login'     => $user ? ($user->username ?? $user->email) : null,
                    'password'  => $user ? 'password' : null,
                    'has_user'  => $user !== null,
                ];
            });
        }

        return view('auth.login', compact('devAccounts'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $attempt = Auth::attempt([
            $loginField => $credentials['login'],
            'password' => $credentials['password'],
            'is_active' => true,
        ], $request->boolean('remember'));

        if ($attempt) {
            $request->session()->regenerate();
            Auth::user()->update(['last_login_at' => now()]);
            return $this->redirectBasedOnRole();
        }

        return back()->withErrors([
            'login' => 'Username/email atau kata sandi tidak valid.',
        ])->withInput($request->only('login', 'remember'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('portal');
    }

    protected function redirectBasedOnRole()
    {
        // Semua user diarahkan ke /dashboard
        // Konten dashboard disesuaikan berdasarkan permission
        return redirect()->route('dashboard');
    }
}
