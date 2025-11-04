<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    // Papar borang lupa kata laluan
    public function showForm()
    {
        return view('auth.forgot-password');
    }

    // Proses permintaan reset
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => '❌ Email does not exist in the system..'
        ]);

        // Cipta token
        $token = Str::random(100);
        $expiry = now()->addMinutes(30);

        // Simpan token ke database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now(), 'expires_at' => $expiry]
        );

        // Hantar emel
        try {
            Mail::send('emails.password-reset', ['token' => $token], function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Your Password Reset Link')
                        ->from('lughatsystem59@gmail.com', 'SMA Lughatul Quran');
            });

            return back()->with('success', '✅ Pautan reset telah dihantar ke emel anda.');
        } catch (\Exception $e) {
            return back()->with('error', '❌Email error: ' . $e->getMessage());
        }
    }
}
