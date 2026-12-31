<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Auth\AuthController;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;







class AccountController extends Controller
{
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => $user ? AuthController::userPayload($user) : null,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'first' => 'required|string|max:120',
            'last' => 'nullable|string|max:120',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|string',
        ]);

        $newEmail = trim($request->email);
        if (strcasecmp($newEmail, $user->email) !== 0) {
            if (!$request->filled('current_password') || !Hash::check($request->current_password, $user->password)) {
                return response()->json(['message' => 'Please enter your password to change your email.'], 422);
            }
        }

        $user->name = trim($request->first . ' ' . $request->last);
        $user->email = $newEmail;
        $user->save();

        UserActivity::log('update', "User \"{$user->name}\" updated their profile", $user);

        return response()->json(['user' => AuthController::userPayload($user)]);
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Your current password is incorrect.'], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        UserActivity::log('update', "User \"{$user->name}\" changed their password", $user);

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        UserActivity::log('delete', "User \"{$user->name}\" deleted their own account", $user);

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['success' => true]);
    }
}
