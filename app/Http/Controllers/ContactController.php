<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Message;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'objet' => 'required',
            'message' => 'required',
        ]);

        Message::create([
            'name' => $request->nom,
            'email' => $request->email,
            'objet' => $request->objet,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message envoyé !');
    }
}

