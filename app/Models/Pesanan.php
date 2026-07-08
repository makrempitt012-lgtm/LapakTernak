<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Pesanan extends Model
{

    protected $fillable = [
        
        'user_id',
        'ternak_id',
        'nama_pembeli',
        'no_hp',
        'alamat',
        'metode',
        'total',
        'status'

    ];



    public function ternak()
    {

        return $this->belongsTo(Ternak::class);

    }

    public function user()
{

return $this->belongsTo(User::class);

}


}