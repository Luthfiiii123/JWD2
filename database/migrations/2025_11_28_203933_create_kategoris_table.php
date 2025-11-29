<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void // membuat tabel kategoris
    {
        Schema::create('kategoris', function (Blueprint $table) { // membuat tabel kategoris
            $table->id(); // kolom id sebagai primary key
            $table->string('nama_kategori'); // kolom nama_kategori bertipe string
            $table->string('kode')->unique(); // kolom kode bertipe string dan unik
            $table->timestamps(); // kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};
