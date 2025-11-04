<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Statement;
use App\Models\Comment;
use Illuminate\Support\Facades\Session;

class StudentActivityController extends Controller
{
    public function index(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $search = $request->query('search', '');

        $query = Statement::with('user', 'comments')
            ->orderBy('created_at', 'desc');

        if ($search) {
            $query->whereHas('user', fn($q) => $q->where('fullname', 'like', "%{$search}%"))
                  ->orWhere('text', 'like', "%{$search}%");
        }

        $statements = $query->get();

        return view('student.aktiviti', compact('statements', 'search'));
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

        return redirect()->route('student.aktiviti');
    }
}
