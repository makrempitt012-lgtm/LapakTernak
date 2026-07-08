<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Ternak extends Model
{

    protected $fillable = [

        'nama',
        'kategori',
        'harga',
        'berat',
        'umur',
        'lokasi',
        'gambar',
        'status'

    ];



    public function pesanans()
    {

        return $this->hasMany(Pesanan::class);

    }

}