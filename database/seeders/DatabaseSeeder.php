<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;

use App\Models\Ternak;



class DatabaseSeeder extends Seeder
{

    public function run()
    {


        Ternak::create([

            'nama'=>'Sapi Limosin Super',

            'kategori'=>'Sapi',

            'harga'=>25000000,

            'berat'=>'1 Ton',

            'umur'=>'2 Tahun',

            'lokasi'=>'Bengkalis',

            'gambar'=>'sapi.jpg',

            'status'=>'Tersedia'

        ]);



        Ternak::create([

            'nama'=>'Kambing Etawa',

            'kategori'=>'Kambing',

            'harga'=>3500000,

            'berat'=>'80 Kg',

            'umur'=>'1 Tahun',

            'lokasi'=>'Pekanbaru',

            'gambar'=>'kambing.jpg',

            'status'=>'Tersedia'

        ]);


    }

}