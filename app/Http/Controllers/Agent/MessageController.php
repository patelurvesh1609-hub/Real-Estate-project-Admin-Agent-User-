<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    public function index()
    {
        // later you can load messages from DB
        return view('agent.messages.index');
    }
}