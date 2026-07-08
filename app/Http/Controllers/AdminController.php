<?php

namespace App\Http\Controllers;


use App\Models\Ternak;
use App\Models\Pesanan;
use App\Models\User;


class AdminController extends Controller
{


public function index()
{


$totalTernak = Ternak::count();



$totalPesanan = Pesanan::count();



$totalUser = User::where(
'role',
'user'
)
->count();




$totalTransaksi = Pesanan::where(
'status',
'Selesai'
)
->sum('total');






// DATA CHART


$proses = Pesanan::where(
'status',
'Pesanan Sedang Diproses'
)
->count();




$kirim = Pesanan::where(
'status',
'Pesanan Sedang Dikirim'
)
->count();




$selesai = Pesanan::where(
'status',
'Selesai'
)
->count();




$batal = Pesanan::where(
'status',
'Pesanan Dibatalkan'
)
->count();








// PESANAN TERBARU


$pesananTerbaru = Pesanan::with('ternak')

->latest()

->take(5)

->get();








return view(

'admin.dashboard',

compact(


'totalTernak',

'totalPesanan',

'totalUser',

'totalTransaksi',


'proses',

'kirim',

'selesai',

'batal',


'pesananTerbaru'


)

);



}


}