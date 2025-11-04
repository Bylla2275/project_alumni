<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    // Papar borang login khas
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login dengan role & kod admin
    public function login(Request $request)
    {
        $admin_secret_code = "SMALQ2025";

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:student,alumni,admin',
        ], [
            'role.required' => 'Sila pilih peranan.',
        ]);

        $email = $request->email;
        $password = $request->password;
        $role = $request->role;
        $admin_code = $request->admin_code ?? '';

        // Jika admin, semak kod
        if ($role === 'admin' && $admin_code !== $admin_secret_code) {
            return back()->withErrors(['error' => 'Kod admin tidak sah.']);
        }

        // Cari pengguna
        $user = DB::table('users')
            ->where('email', $email)
            ->where('role', $role)
            ->first();

        if ($user && Hash::check($password, $user->password)) {
            // 🔑 Ambil nama dari 'fullname', jika tiada, cuba 'name'
            $displayName = $user->fullname ?? $user->name ?? 'Admin Tidak Diketahui';
            // Pastikan tidak kosong
            if (empty(trim($displayName))) {
                $displayName = 'Admin Tidak Diketahui';
            }

            Session::put('user', [
                'id'       => $user->id,
                'name'     => $user->fullname ?? 'Admin Tidak Diketahui',
                'email'    => $user->email,
                'role'     => $user->role,
            ]);
            return redirect()->intended($this->redirectPath());
        }
        return back()->withErrors(['error' => 'Emel, kata laluan, atau peranan tidak sah.']);
    }
    // Logout
    public function logout(Request $request)
    {
        Session::flush();
        return redirect('/login');
    }

    // Helper untuk redirect path
    public function redirectPath()
    {
        return property_exists($this, 'redirectTo') ? $this->redirectTo : '/home';
    }
}
