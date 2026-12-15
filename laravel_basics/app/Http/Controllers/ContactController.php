<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $title = "Contact Us";
        $message = "Get in touch with us.";

        return view('contact', compact('title', 'message'));
    }

    public function submit(Request $request)
    {
        $name = $request->input('name');

        return "Thank you, " . htmlspecialchars($name ?? 'Guest') . "!";
    }
}