<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request, $agent)
    {
        Message::create([
            'from_user_id' => auth()->id(),
            'to_user_id' => $agent,
            'subject' => $request->subject,
            'body' => $request->message
        ]);

        return back()->with('success','Message sent');
    }
}

