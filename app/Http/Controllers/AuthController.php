<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{

    // halaman register
    public function registerPage()
    {
        return view('auth.register');
    }


    // proses register
    public function register(Request $request)
    {

        User::create([

            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make($request->password)

        ]);


        return redirect('/login');

    }



    // halaman login
    public function loginPage()
    {

        return view('auth.login');

    }



    // proses login
    public function login(Request $request)
{


    $request->validate([

        'email'=>'required',

        'password'=>'required'

    ]);




    if(Auth::attempt($request->only('email','password')))
    {



        if(Auth::user()->role == 'admin')
        {


            return redirect('/admin');


        }
        else
        {


            return redirect('/home');


        }



    }




    return back()
    ->with('error','Email atau password salah');



}



    // logout
    public function logout()
    {

        Auth::logout();

        return redirect('/login');

    }


}