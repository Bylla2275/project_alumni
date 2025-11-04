<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class MyProfileController extends Controller
{
    public function index()
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $sessionUser = Session::get('user');
        $userId = $sessionUser['id'];

        // Ambil data penuh dari database (termasuk 'image')
        $user = DB::table('users')->where('id', $userId)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'Pengguna tidak dijumpai.');
        }

        return view('my-profile', compact('user'));
    }

    public function update(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $user = Session::get('user');
        $userId = $user['id'];

        // Validasi asas
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $userId,
        ]);

        // Dapatkan data pengguna semasa dari database
        $currentUser = DB::table('users')->where('id', $userId)->first();

        // Upload gambar peribadi
        $imagePath = $user['image'] ?? null;
        if ($request->hasFile('profileImage') && $request->file('profileImage')->isValid()) {
            $file = $request->file('profileImage');
            $ext = $file->getClientOriginalExtension();
            $newName = 'user_' . $userId . '_' . time() . '.' . $ext;
            $path = $file->move(public_path('uploads'), $newName);
            $imagePath = 'uploads/' . $newName;
        }

        // Upload gambar umum
        $publicImagePath = $user['public_image'] ?? null;
        if ($request->hasFile('publicImage') && $request->file('publicImage')->isValid()) {
            $file = $request->file('publicImage');
            $ext = $file->getClientOriginalExtension();
            $newName = 'public_' . $userId . '_' . time() . '.' . $ext;
            $path = $file->move(public_path('uploads'), $newName);
            $publicImagePath = 'uploads/' . $newName;
        }

        // Data asas
        $data = [
            'fullname' => $request->fullname,
            'email' => $request->email,
            'image' => $imagePath,
            'public_image' => $publicImagePath,
            'pekerjaan' => $request->pekerjaan,
            'jawatan' => $request->jawatan,
            'target' => $request->target,
            'is_public' => $request->has('is_public') ? 1 : 0,
        ];

         if ($user['role'] === 'alumni') {
        $data['batch'] = $request->batch;
    }

        // Update database
        DB::table('users')->where('id', $userId)->update($data);

        // 🔄 REFRESH SESSION DENGAN DATA TERKINI
        $updatedUser = DB::table('users')->where('id', $userId)->first();

        // Pastikan session simpan medan yang betul
        Session::put('user', [
            'id' => $updatedUser->id,
            'name' => $updatedUser->fullname, // ✅ Guna 'fullname' sebagai 'name'
            'email' => $updatedUser->email,
            'role' => $updatedUser->role,
            'image' => $updatedUser->image,
            'public_image' => $updatedUser->public_image,
        ]);

        return redirect('/')->with('status', 'Profil berjaya dikemaskini!✅');
    }
}
