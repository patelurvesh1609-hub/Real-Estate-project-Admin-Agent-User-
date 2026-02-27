<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $property)
    {
        Comment::create([
            'property_id' => $property,
            'user_id' => auth()->id(),
            'comment' => $request->comment
        ]);

        return back()->with('success','Comment added');
    }
}
