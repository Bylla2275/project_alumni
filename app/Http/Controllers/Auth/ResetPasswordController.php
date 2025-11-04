<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class ResetPasswordController extends Controller
{
    public function showResetForm(Request $request)
    {
        $token = $request->query('token');
        $message = "";

        if (!$token) {
            $message = "<p class='error'>❌ No tokens given.</p>";
            return view('auth.reset-password', compact('message'));
        }

        // Cari token dalam DB
        $user = DB::table('password_reset_tokens')
                  ->where('token', $token)
                  ->first();

        if (!$user) {
            $message = "<p class='error'>❌ Token is invalid or expired..</p>";
            return view('auth.reset-password', compact('message'));
        }

        // Semak expiry
        if (now() > $user->expires_at) {
            $message = "<p class='error'>❌ Token has expired..</p>";
            return view('auth.reset-password', compact('message'));
        }

        // Jika form dihantar
        if ($request->isMethod('post')) {
            $request->validate([
                'newPassword' => 'required|string|min:8',
                'confirmPassword' => 'required|same:newPassword'
            ], [
                'confirmPassword.same' => '❌ Passwords do not match.',
                'newPassword.min' => '❌ Minimum 8 characters required.'
            ]);

            // Update password
            DB::table('users')
              ->where('email', $user->email)
              ->update(['password' => Hash::make($request->newPassword)]);

            // Padam token
            DB::table('password_reset_tokens')
              ->where('email', $user->email)
              ->delete();

            $message = "<p class='success'>✅ Password successfully reset!</p>";

            // Redirect ke login selepas 2 saat
            Session::flash('reset_success', $message);
            return view('auth.reset-password', compact('message'));
        }

        return view('auth.reset-password', compact('message'));
    }
}
