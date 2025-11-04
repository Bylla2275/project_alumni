<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Statement;
use App\Models\Comment;

class AdminActivityController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $query = Statement::with('user')
            ->with(['comments' => fn($q) => $q->with('user')->orderBy('created_at', 'desc')])
            ->orderBy('created_at', 'desc');

        if ($search) {
            $query->whereHas('user', fn($q) => $q->where('fullname', 'like', "%{$search}%"))
                  ->orWhere('text', 'like', "%{$search}%");
        }

        $statements = $query->get();

        return view('admin.aktiviti', compact('statements', 'search'));
    }

     public function deleteComment(Request $request)
    {
        $request->validate([
            'comment_id' => 'required|integer|exists:comments,id',
        ]);

        Comment::findOrFail($request->comment_id)->delete();

        return redirect()->back()->with('success', 'Comment deleted successfully.');
    }

    public function deleteStatement(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:statements,id',
        ]);

        Statement::destroy($request->id);

        return back()->with('success', 'Statement deleted successfully.');
    }
}
