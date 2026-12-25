<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $loginError = $request->session()->pull('login_error');

        return view('pages.auth.login', compact('loginError'));
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->put('login_error', __('fixnear.auth.invalid_credentials'));

            return redirect()->route('login')->withInput($request->only('email'));
        }

        $request->session()->forget('login_error');
        $request->session()->regenerate();

        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.reports');
        }

        return redirect()->intended(route('my-reports'));
    }

    public function showRegister()
    {
        return view('pages.auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
        ]);

        // The model/database default is always citizen; role is never client-controlled.
        $user->forceFill(['role' => UserRole::Citizen])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('my-reports');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
