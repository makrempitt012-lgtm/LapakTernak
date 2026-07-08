<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Ternak;


class AdminTernakController extends Controller
{


    public function index()
    {

        $ternaks = Ternak::latest()->get();


        return view(
            'admin.ternak.index',
            compact('ternaks')
        );

    }





    public function create()
    {

        return view('admin.ternak.tambah');

    }





    public function store(Request $request)
    {


        $gambar = $request
        ->file('gambar')
        ->getClientOriginalName();



        $request
        ->file('gambar')
        ->move(
            public_path('img'),
            $gambar
        );



        Ternak::create([


            'nama'=>$request->nama,

            'kategori'=>$request->kategori,

            'harga'=>$request->harga,

            'berat'=>$request->berat,

            'umur'=>$request->umur,

            'lokasi'=>$request->lokasi,

            'gambar'=>$gambar,

            'status'=>'Tersedia'


        ]);



        return redirect('/admin/ternak');


    }







    public function edit($id)
    {

        $ternak = Ternak::findOrFail($id);


        return view(
            'admin.ternak.edit',
            compact('ternak')
        );

    }








    public function update(Request $request,$id)
    {


        $ternak = Ternak::findOrFail($id);


        $data = $request->all();



        if($request->hasFile('gambar')){


            $gambar = $request
            ->file('gambar')
            ->getClientOriginalName();


            $request
            ->file('gambar')
            ->move(
                public_path('img'),
                $gambar
            );


            $data['gambar']=$gambar;


        }



        $ternak->update($data);



        return redirect('/admin/ternak');


    }








    public function destroy($id)
    {

        Ternak::destroy($id);


        return back();

    }


}