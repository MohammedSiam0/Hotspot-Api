<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');
if (Auth::attempt($credentials, $remember)) {
    $request->session()->regenerate();
/** @var \App\Models\User $user */
    $user = Auth::user();

    if (!$user->is_active) {
        Auth::logout();
        return back()->withErrors(['email' => 'حسابك غير مفعّل.']);
    }

    if ($user->isAdmin()) {
        return redirect()->intended(route('admin.dashboard' ));
    } else {
        return redirect()->intended(route('dashboard'));
    }
}


        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة.',
        ])->withInput($request->only('email'));
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
