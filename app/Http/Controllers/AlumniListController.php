<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use App\Models\Kaunseling;
use App\Models\BahanKaunseling;

class AlumniListController extends Controller
{
    public function index(Request $request)
    {
        // ✅ Pastikan user dah login (ikut sistem session kamu)
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $currentUser = Session::get('user');
        $role = $currentUser['role'] ?? null;
        $search = $request->get('search', '');

        // ✅ Dapatkan senarai alumni
        $query = User::where('role', 'alumni');
        if ($search) {
            $query->where('fullname', 'like', "%{$search}%");
        }
        $alumniList = $query->orderBy('fullname')->get();

        return view('kaunseling.senarai', compact('alumniList', 'search', 'role', 'currentUser'));
    }

    public function destroy(Request $request, $id)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $role = Session::get('user')['role'] ?? '';

        if (!in_array($role, ['admin', 'kaunselor'])) {
            return back()->with('error', 'Access denied! You do not have permission to delete..');
        }

        $user = User::where('role', 'alumni')->findOrFail($id);
        $user->delete();

        return back()->with('success', 'Record successfully deleted.!');
    }

    public function showProfile($id)
    {
        // ✅ Optional: Semak user dah login (ikut sistem session kamu)
        if (!session()->has('user')) {
            return redirect('/login');
        }

        // ✅ Dapatkan data user berdasarkan ID
        $user = \App\Models\User::where('id', $id)->first();

        if (!$user) {
            return response()->view('errors.profile-not-found', [], 404)
                ->header('Content-Type', 'text/html');
            // Atau return HTML terus seperti asal:
            die("<div style='text-align:center;margin-top:50px;color:red;'>Profile not found.</div>");
        }

        return view('kaunseling.profile', compact('user'));
    }

    public function kaunselingIndex()
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $user = session()->get('user');
        return view('unit_kaunseling.index', compact('user')); // ✅ Perhatikan titik: unit_kaunseling.index
    }

    public function indexPermohonan()
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $user = session()->get('user');

        // Ambil data ikut role
        if ($user['role'] === 'admin') {
            $permohonan = Kaunseling::orderBy('id', 'desc')->get();
        } else {
            $permohonan = Kaunseling::where('user_id', $user['id'])
                                    ->orderBy('id', 'desc')
                                    ->get();
        }

        return view('kaunseling.index', compact('user', 'permohonan'));
    }

    // Papar borang permohonan
    public function showBorang()
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $user = session()->get('user');
        return view('kaunseling.borang', compact('user'));
    }

    // Simpan permohonan
    public function simpanPermohonan(Request $request)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        // Validasi semua field wajib
        $request->validate([
            'nama_pelajar' => 'required|string',
            'tajuk'        => 'required|string',
            'perkara'      => 'required|string',
        ]);

        try {
            \App\Models\Kaunseling::create([
                'nama_pelajar' => $request->nama_pelajar,
                'tajuk'        => $request->tajuk,
                'perkara'      => $request->perkara,
                'status'       => 'Waiting',
            ]);

            // Redirect ke senarai dengan mesej berjaya
            return redirect()->route('kaunseling.senarai')
                            ->with('success', 'Counseling application successfully sent!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error while submitting application.');
        }
    }

    public function showButiran($id)
    {
        // Optional: Semak user login (ikut sistem session kamu)
        // if (!session()->has('user')) {
        //     return redirect('/login');
        // }

        $data = Kaunseling::find($id);

        return view('kaunseling.butiran', compact('data'));
    }

    public function updateStatus(Request $request)
    {
        // ✅ Semak user login & role
        if (!session()->has('user') || session()->get('user')['role'] !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied'
            ], 403);
        }

        // ✅ Validation
        $request->validate([
            'id'     => 'required|integer|exists:kaunseling,id',
            'status' => 'required|in:Waiting for Approval,Approve,Reject'
        ]);

        // ✅ Update status
        try {
            Kaunseling::where('id', $request->id)->update(['status' => $request->status]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error while updating status.'
            ]);
        }
    }

    //Papar senarai bahan
    public function senaraiBahan()
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $user = session()->get('user');
        $bahan_kaunseling =BahanKaunseling::orderBy('id', 'desc')->get();

        return view('unit_kaunseling.material_list', compact('user', 'bahan_kaunseling'));
    }

    // Padam bahan (hanya admin)
    public function padamBahan($id)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $user = session()->get('user');
        if ($user['role'] !== 'admin') {
            return back()->with('error', 'Access denied!');
        }

        BahanKaunseling::where('id', $id)->delete();

        return redirect()->route('unit_kaunseling.material_list')
        ->with('success', 'Material deleted successfully.!');
    }

        // Papar borang muat naik
    public function showMuatNaik()
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $user = session()->get('user');
        if ($user['role'] !== 'admin') {
            return redirect()->route('home')->with('error', 'Access denied! Only admins can upload.');
        }

        return view('unit_kaunseling.material_upload', [
            'message' => session('message') ?? '',
            'user' => $user,
        ]);
    }

    // Simpan bahan
    public function simpanBahan(Request $request)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $user = session()->get('user');
        if ($user['role'] !== 'admin') {
            return redirect()->route('home')->with('error', 'Access denied!');
        }

        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'fail' => 'required|file|extensions:pdf,csv,jpeg,jpg,png|max:20480',
            'description' => 'nullable|string', // ✅ Tambah validation untuk keterangan
        ]);

        if ($request->hasFile('fail') && $request->file('fail')->isValid()) {

            $file = $request->file('fail');
            $fileName = time() . '_' . $file->getClientOriginalName(); // ✅ Gunakan nama asal fail
            $destinationPath = public_path('uploads');

            if (!is_dir($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);

            BahanKaunseling::create([
                'title' => $request->nama_bahan,
                'description' => $request->description ?? '', // ✅ Simpan keterangan
                'file_path' => 'uploads/' . $fileName,
                'uploaded_by' => $user['name'] ?? 'Admin Unknown',
                'created_at' => now(),
            ]);

            return redirect()->route('unit_kaunseling.material_list')
                            ->with('message', '✅ File uploaded successfully.!');
        }

        return back()->with('message', '⚠️ Please select a file to upload.');
    }
}
