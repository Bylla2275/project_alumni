<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Statement;
use App\Models\Comment;
use Illuminate\Support\Facades\Session;

class AlumniActivityController extends Controller
{
    public function index(Request $request)
    {
        // Semak login (manual)
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $search = $request->query('search', '');

        $query = Statement::with(['user', 'comments.user'])
            ->orderBy('created_at', 'desc');

        if ($search) {
            $query->whereHas('user', fn($q) => $q->where('fullname', 'like', "%{$search}%"))
                  ->orWhere('text', 'like', "%{$search}%");
        }

        $statements = $query->get();

        return view('alumni.aktiviti', compact('statements', 'search'));
    }

    public function storeStatement(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $request->validate([
            'text' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Session::get('user');
        $user_id = $user['id'];

        $imagePath = null;
        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads');
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move($uploadDir, $fileName);
            $imagePath = 'uploads/' . $fileName;
        }

        Statement::create([
            'user_id' => $user_id,
            'text' => $request->text,
            'image' => $imagePath,
        ]);

        return redirect()->route('alumni.aktiviti');
    }

    public function storeComment(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $request->validate([
            'statement_id' => 'required|exists:statements,id',
            'comment' => 'required|string',
        ]);

        $user = Session::get('user');
        $user_id = $user['id'];

        Comment::create([
            'statement_id' => $request->statement_id,
            'user_id' => $user_id,
            'comment' => $request->comment,
        ]);

        return redirect()->route('alumni.aktiviti');
    }
}
