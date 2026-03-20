<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HeroMailController extends Controller
{
    public function create()
    {
        return view('hero.form');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Invia la mail
        Mail::send('hero.mail', $data, function($message) use ($data) {
            $message->to('tuamail@esempio.com') // sostituisci con la tua email
                    ->subject('Nuovo Hero in arrivo!');
        });

        return redirect()->route('hero.form')->with('success', 'Grazie! La tua richiesta è stata inviata.');
    }
}
