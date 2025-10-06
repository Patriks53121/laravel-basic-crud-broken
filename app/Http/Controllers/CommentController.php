<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function index() {
        $comments = Comment::all();
        return view('comments.index', ['comments' => $comments]);
    }

    public function create() {
        return view('comments.create');
    }

    public function store(Request $request) {
        Comment::create([
            'content' => $request["content"]
        ]);
        return redirect('/comments');
        //return redirect('/comments/list');
    }

    public function delete($id){
        Comment::destroy($id);
        return redirect('/comments');
    }




    // delete functionality has to be implemented
}
