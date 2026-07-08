<?php

namespace App\Http\Controllers;


use App\Models\Favorit;
use Illuminate\Support\Facades\Auth;



class FavoritController extends Controller
{


    public function tambah($id)
    {


        $cek = Favorit::where('user_id',Auth::id())
        ->where('ternak_id',$id)
        ->first();



        if($cek)
        {

            $cek->delete();

        }
        else
        {


            Favorit::create([


                'user_id'=>Auth::id(),


                'ternak_id'=>$id


            ]);


        }



        return back();


    }






    public function index()
    {


        $favorits = Favorit::with('ternak')
        ->where('user_id',Auth::id())
        ->get();



        return view(
            'user.favorit',
            compact('favorits')
        );


    }


}