<?php

namespace App\Http\Controllers;


use App\Models\Ternak;
use App\Models\Pesanan;
use Illuminate\Http\Request;


class PesananController extends Controller
{


    // halaman pembayaran

    public function checkout($id)
    {

        $ternak = Ternak::findOrFail($id);


        return view(
            'user.pembayaran',
            compact('ternak')
        );

    }






    // simpan pesanan

    public function store(Request $request)
    {


        Pesanan::create([
            
    'user_id' => auth()->id(),

    'ternak_id' => $request->ternak_id,

    'nama_pembeli' => $request->nama_pembeli,

    'no_hp' => $request->no_hp,

    'alamat' => $request->alamat,

    'metode' => $request->metode,

    'total' => $request->total,


    'status' => $request->metode == 'COD'
        ? 'Pesanan Sedang Dikirim'
        : 'Pesanan Sedang Diproses',


]);




        return redirect('/pesanan')
->with(
'success',
'Pesanan berhasil dibuat'
);


    }

    public function index()
{

    $pesanans = Pesanan::with('ternak')

->where(
'user_id',
auth()->id()
)

->latest()

->get();


    return view(
        'user.pesanan',
        compact('pesanans')
    );

}
public function batal($id)
{


    $pesanan = Pesanan::findOrFail($id);


    $pesanan->update([

        'status' => 'Pesanan Dibatalkan'

    ]);


    return redirect('/pesanan');


}


public function detail($id)
{


    $pesanan = Pesanan::with('ternak')

->where('id',$id)

->where(
'user_id',
auth()->id()
)

->firstOrFail();


}
}