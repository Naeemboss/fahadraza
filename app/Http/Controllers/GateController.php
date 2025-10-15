<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class GateController extends Controller
{
    public function loginPage()
    {
        if (Auth::id()) {
            return redirect()->route('dashboard');
        }

        return view('gate/login'); // blade file: resources/views/gate/login.blade.php
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        }

        return redirect()->back()->withErrors([
            'email' => 'Invalid login credentials.',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }

    public function dashboardPage()
    {
        if(Gate::allows('isAdmin')){
            return "Hello You are Admin in this Error.";
        }else{

            return "Try Again You are Not Elligable in This Website.";
        }

        // return view('gate.dashboard'); // blade file: resources/views/gate/dashboard.blade.php
    }

    public function viewProfile()
    {
        return view('gate/profile'); // blade file: resources/views/gate/profile.blade.php
    }

    public function viewPost()
    {
        return view('gate.post'); // blade file: resources/views/gate/post.blade.php
    }
}

