<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function showUser()
{
    // Get 'name' from session
    $value = session('name');

    // Load view with the value
    return view('welcome', compact('value'));



        // $value = session()->all();
        // echo"<pre>";
        // print_r($value);
        // echo"</pre>";

        // $value=session()->get('name');
        // $value = session('name');
        // echo $value;
        // return view('index'); // Or whatever view you have
    }

  public function storeSession(Request $request)
{
    // // Store session values
    // session([
    //     'user' => 'JohnDoe',
    //     'class' => 'NaeemAbbas',
    // ]);

    
    session(['name' => 'Naeem abbas',
         'name'=>'Matloob Hussain',
         'name'=>'Haji Vahid Baksh',
]);


    // Flash a success message (lasts for one request)
    session()->flash('status', 'Session stored successfully!');

    // Redirect to home (or wherever you need)
    return redirect('/showUser');
}


    public function deleteSession()
    {
        // session()->forget('user','class');
        
        // return 'Session deleted';

        // 
        
        session()->invalidate();

       return redirect('/showUser')->with('status', 'Session deleted.');
    }
}


