<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{

    Schema::create('pesanans', function (Blueprint $table) {


        $table->id();


        $table->unsignedBigInteger('ternak_id');


        $table->string('nama_pembeli');


        $table->string('no_hp');


        $table->text('alamat');


        $table->string('metode');


        $table->integer('total');


        $table->string('status')
              ->default('Menunggu Pembayaran');


        $table->timestamps();



        $table->foreign('ternak_id')
              ->references('id')
              ->on('ternaks')
              ->cascadeOnDelete();


    });

}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
