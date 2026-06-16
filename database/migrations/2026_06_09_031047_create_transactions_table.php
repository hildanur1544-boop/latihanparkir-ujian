<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_lokasi')->unsigned();
            $table->string('no_tiket', 255);
            $table->string('no_polisi', 15);
            $table->bigInteger('id_jenis')->unsigned();
            $table->dateTime('masuk');
            $table->dateTime('keluar');
            $table->integer('perjam_pertama');
            $table->integer('perjam_berikutnya');
            $table->integer('max_perhari');
            $table->integer('total_jam');
            $table->integer('total_bayar');
            $table->timestamps();

            $table->foreign('id_lokasi')->references('id')->on('locations')->onDelete('cascade');
            $table->foreign('id_jenis')->references('id')->on('vehicle_types')->onDelete('cascade');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
