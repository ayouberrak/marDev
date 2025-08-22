<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        return view('teacher.messages.index');
    }

    public function show($id)
    {
        return view('teacher.messages.show');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        // Logique pour envoyer un message

        return redirect()->route('teacher.messages.index')
            ->with('success', 'Message envoyé');
    }
}