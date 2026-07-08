<?php

namespace App\Http\Controllers;


use App\Models\User;


class AdminUserController extends Controller
{


    public function index()
    {


        $users = User::latest()
        ->get();


        return view(
            'admin.user.index',
            compact('users')
        );


    }






    public function destroy($id)
    {


        User::destroy($id);


        return back();


    }



}