<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Favorit extends Model
{

    protected $fillable = [


        'user_id',

        'ternak_id'


    ];




    public function ternak()
    {

        return $this->belongsTo(Ternak::class);

    }



}