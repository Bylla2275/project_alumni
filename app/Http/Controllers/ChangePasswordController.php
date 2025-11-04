<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class ChangePasswordController extends Controller
{
    public function index()
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $user = Session::get('user');
        return view('change-password', ['user' => $user, 'message' => '']);
    }

    public function update(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $user = Session::get('user');
        $currentPassword = $request->input('currentPassword');
        $newPassword = $request->input('newPassword');
        $confirmPassword = $request->input('confirmPassword');

        // Ambil password dari DB
        $dbUser = DB::table('users')->where('id', $user['id'])->first();
        if (!$dbUser) {
            return redirect('/login');
        }

        // Semak kata laluan semasa
        if (!Hash::check($currentPassword, $dbUser->password)) {
            $message = "<p class='message error'>❌ Kata laluan semasa tidak tepat.</p>";
            return view('change-password', compact('user', 'message'));
        }

        // Semak pengesahan
        if ($newPassword !== $confirmPassword) {
            $message = "<p class='message error'>❌ Kata laluan baharu dan pengesahan tidak sepadan.</p>";
            return view('change-password', compact('user', 'message'));
        }

        // Validasi format kata laluan
        if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}$/", $newPassword)) {
            $message = "<p class='message error'>❌ Kata laluan mesti 8+ aksara, ada huruf besar, kecil & simbol.</p>";
            return view('change-password', compact('user', 'message'));
        }

        // Simpan password baharu
        DB::table('users')->where('id', $user['id'])->update([
            'password' => Hash::make($newPassword),
            'updated_at' => now(),
        ]);

        // Update session (optional)
        $updatedUser = DB::table('users')->where('id', $user['id'])->first();
        Session::put('user', (array) $updatedUser);

        // Papar mesej & redirect selepas 1.5 saat
        return view('change-password', [
            'user' => $updatedUser,
            'message' => "<p class='message success'>✅ Kata laluan berjaya dikemaskini!</p>",
            'redirect' => true
        ]);
    }
}
