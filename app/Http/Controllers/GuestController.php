<?php

namespace App\Http\Controllers;

class GuestController extends Controller
{
    // Halaman Home (/)
    public function index()
    {
        return view('guest.home');
    }

    // Halaman Login (/auth)
    public function login()
    {
        return view('guest.auth');
    }

    // Halaman Register (/register)
    public function register()
    {
        return view('guest.register');
    }
}
