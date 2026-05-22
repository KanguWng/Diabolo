<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers\Control;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->search);
        
        // IMPORTANTE: Añadir 'created_at' al array de campos permitidos
        $field = in_array($request->field, ['username', 'content', 'created_at', 'id']) 
                ? $request->field 
                : 'created_at'; // Ordenar por fecha por defecto

        $direction = in_array($request->direction, ['asc', 'desc']) 
                    ? $request->direction 
                    : 'desc';

        $comments = Comment::query()
            ->with('user')
            ->when($search, function ($query) use ($search) {
                $query->where('content', 'like', "%{$search}%")
                      ->orWhereHas('user', function($q) use ($search) {
                          $q->where('username', 'like', "%{$search}%");
                      });
            })
            ->orderBy($field, $direction)
            ->paginate(10);

        return view('control.comments', compact('comments'));
    }

    public function destroy($id)
    {
        $comments = Comment::findOrFail($id);

        $comments->delete();

        return back()->with('success', 'Comentario eliminado correctamente');

    }
    public function edit(Comment $comment)
    {
        return view('control.edit.editComment', compact('comment'));
    }
    public function show($id)
    {
        $comment = Comment::findOrFail($id);
        return view('control.show.showComments', compact('comment'));
    }
    public function store(Request $request)
    {
        $request->validate([
        'comment' => 'required|string|max:500',
        'post_id' => 'required|exists:posts,id',
        ]);

        Comment::create([
            'content' => $request->comment,
            'user_id' => auth()->id(),
            'post_id' => $request->post_id,
        ]);

        return back(); 
    }

}