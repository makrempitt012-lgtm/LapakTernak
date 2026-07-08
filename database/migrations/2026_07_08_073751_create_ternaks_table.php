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
    Schema::create('ternaks', function (Blueprint $table) {

        $table->id();

        $table->string('nama');

        $table->string('kategori');

        $table->integer('harga');

        $table->string('berat');

        $table->string('umur');

        $table->string('lokasi');

        $table->string('gambar');

        $table->string('status')
              ->default('Tersedia');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ternaks');
    }
};
