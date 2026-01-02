<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:100',
            'password' => 'nullable|string|max:100',
        ]);

        session(['user_name' => $data['username'], 'logged_in' => true]);
        return redirect()->route('home');
    }
}
