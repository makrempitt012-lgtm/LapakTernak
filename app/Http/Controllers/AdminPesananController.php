<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Pesanan;


class AdminPesananController extends Controller
{


    public function index()
    {


        $pesanans = Pesanan::with('ternak')
        ->latest()
        ->get();



        return view(
            'admin.pesanan.index',
            compact('pesanans')
        );


    }






    public function updateStatus(
        Request $request,
        $id
    )
    {


        $pesanan = Pesanan::findOrFail($id);



        $pesanan->update([


            'status' => $request->status


        ]);



        return back();


    }



}