<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_records', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('jenis_kendaraan', ['Mobil', 'Motor']);
            $table->string('plat_nomor')->nullable();
            $table->string('nama_penyuci_1');
            $table->string('nama_penyuci_2')->nullable(); // Hanya untuk mobil
            $table->integer('harga');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_records');
    }
};