<?php

namespace App\Http\Controllers;


use App\Models\Ternak;
use Illuminate\Http\Request;

use App\Models\Favorit;

use Illuminate\Support\Facades\Auth;


class TernakController extends Controller
{


    public function index(Request $request)
{


    $ternaks = Ternak::query();



    if($request->search)
    {


        $ternaks->where(
            'nama',
            'LIKE',
            '%'.$request->search.'%'
        );


    }





    if($request->kategori)
    {


        $ternaks->where(
            'kategori',
            $request->kategori
        );


    }

    if($request->promo)
{


    $ternaks->where(
        'status',
        'Promo'
    );


}






    $ternaks = $ternaks
    ->latest()
    ->get();






    $favoritIds = Favorit::where(
'user_id',
Auth::id()
)
->pluck('ternak_id')
->toArray();




return view(
'user.home',
compact(
'ternaks',
'favoritIds'
)
);


}




    public function detail($id)
    {

        $ternak = Ternak::findOrFail($id);


        return view(
            'user.detail',
            compact('ternak')
        );

    }


}