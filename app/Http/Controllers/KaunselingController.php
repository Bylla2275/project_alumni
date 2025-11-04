<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PermohonanKaunseling;

class KaunselingController extends Controller
{
    public function indexPermohonan()
    {
        $sessionUser = session('user');

        if (!$sessionUser) {
            return redirect('/login');
        }

        $user = [
            'fullname' => $sessionUser['name']
                ?? $sessionUser['fullname']
                ?? $sessionUser['username']
                ?? 'Tetamu',
            'role' => $sessionUser['role'] ?? 'pelajar',
            'id' => $sessionUser['id'] ?? null,
        ];

        if ($user['role'] === 'admin') {
            $permohonan = PermohonanKaunseling::latest()->get();
        } else {
            $permohonan = PermohonanKaunseling::where('nama_pelajar', $user['fullname'])
                ->latest()
                ->get();
        }

        return view('kaunseling.index', compact('user', 'permohonan'));
    }

    // 🟡 2. Borang permohonan
    public function borang()
    {
        $sessionUser = session('user');

        if (!$sessionUser) {
            return redirect('/login')->with('error', 'Please log in first..');
        }

        $user = [
            'fullname' => $sessionUser['name']
                ?? $sessionUser['fullname']
                ?? $sessionUser['username']
                ?? 'Tetamu',
            'role' => $sessionUser['role'] ?? 'pelajar',
            'id' => $sessionUser['id'] ?? 0,
        ];

        return view('kaunseling.borang', compact('user'));
    }


   public function simpan(Request $request)
    {
        $request->validate([
            'nama_pelajar' => 'required|string|max:255',
            'tajuk' => 'required|string|max:255',
            'perkara' => 'required|string',
        ]);

        $sessionUser = session('user');

        PermohonanKaunseling::create([
            'user_id' => $sessionUser['id'] ?? 0,
            'nama_pelajar' => $sessionUser['name']
                ?? $sessionUser['fullname']
                ?? $sessionUser['username']
                ?? 'Tetamu',
            'tajuk' => $request->tajuk,
            'perkara' => $request->perkara,
            'status' => 'Waiting',
        ]);


        return redirect()->route('kaunseling.index')->with('success', 'Application successfully sent!');
    }

    // 🔵 4. Kemas kini status permohonan (admin)
    public function updateStatus(Request $request)
    {
        $sessionUser = session('user');

        if (!$sessionUser || $sessionUser['role'] !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Access denied.']);
        }

        $validated = $request->validate([
            'id' => 'required|exists:permohonan_kaunselings,id',
            'status' => 'required|in:Waiting,Approve,Reject',
        ]);

        PermohonanKaunseling::where('id', $validated['id'])->update([
            'status' => $validated['status'],
        ]);

        return response()->json(['success' => true]);
    }

    // 🔍 5. Papar butiran permohonan
    public function showButiran($id)
    {
        $permohonan = PermohonanKaunseling::findOrFail($id);
        $user = session('user');

        return view('kaunseling.butiran', compact('permohonan', 'user'));
    }
}
