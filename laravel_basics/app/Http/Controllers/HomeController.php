<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $name = "Welcome to Laravel";
        $message = "This is my Laravel Basics project.";

        return view('home', compact('name', 'message'));
    }
}