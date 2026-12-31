<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function loginForm()
    {
        return view('front.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->remember)) {

            $request->session()->regenerate();

            UserActivity::log('login', 'User logged in from frontend');

            if ($request->expectsJson()) {
                return response()->json(['user' => $this->userPayload(Auth::user())]);
            }

            return redirect()->intended('/');
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Incorrect email or password.'], 422);
        }

        return back()->withErrors([
            'email' => 'Incorrect email or password.',
        ]);
    }

    public function registerForm()
    {
        return view('front.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('user');
        Auth::login($user);

        UserActivity::log('register', "New user \"{$user->name}\" registered", $user);

        if ($request->expectsJson()) {
            return response()->json(['user' => $this->userPayload($user)]);
        }

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        UserActivity::log('logout', 'User logged out from frontend');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect('/login');
    }

    




    public static function userPayload(User $user): array
    {
        $parts = preg_split('/\s+/', trim($user->name), 2);

        return [
            'first' => $parts[0] ?? '',
            'last' => $parts[1] ?? '',
            'email' => $user->email,
        ];
    }
}
