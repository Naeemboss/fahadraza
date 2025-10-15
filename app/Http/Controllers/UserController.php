<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

public function index(Request $request)
{
    // Whitelist allowed view names
    $allowedViews = ['index', 'home', 'dashboard', 'inner'];

    // Get 'page' query param and sanitize it
    $view = trim($request->input('page', 'index'));

    // If the view name is invalid or empty, fallback to 'index'
    if ($view === '' || !in_array($view, $allowedViews)) {
        $view = 'index';
    }

    return view($view);
}


    public function register(Request $request)
    {
        // Validate input
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
        ]);

        // Create user
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if($user){
            return redirect()->route('login');
        }

        // Return response
        return response()->json([
            'message' => 'User registered successfully!',
            'user'    => $user,
        ], 201);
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

    return back()->withErrors([
        'email' => 'Invalid credentials.',
    ]);
}

    // it can use and check the user are login my website
    public function dashboardPage(){
        
        // if (Auth::check()){
        //     return view('dashboard');
        // }
        // else
        //     {
        //     return redirect()->route('login');
        // }
        return view('dashboard');


    }
      public function innerPage(){
        
        // if (Auth::check()){
        //     return view('inner');
        // }else{
        //     return redirect()->route('login');
        // }
       
        return view('inner');

    }

     public function logout(){
        
        Auth::logout();
            return view('login');
        
    }
}
