<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => '❌ Email does not exist in the system.'
        ]);

        // Cipta token
        $token = Str::random(100);
        $expiry = now()->addMinutes(30);

        // Simpan token ke database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now(), 'expires_at' => $expiry]
        );

        // Hantar emel DENGAN PAUTAN
        try {
            Mail::to($request->email)->send(new \App\Mail\PasswordResetMail($token, $request->email));

            return back()->with('success', '✅ A reset link has been sent to your email.');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Email error: ' . $e->getMessage());
        }
    }
}
