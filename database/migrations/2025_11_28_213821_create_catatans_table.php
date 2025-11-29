<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void // membuat tabel catatans
    {
        Schema::create('catatans', function (Blueprint $table) { // membuat tabel catatans
            $table->id(); // kolom id sebagai primary key
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade'); // kolom kategori_id sebagai foreign key yang terhubung ke tabel kategoris
            $table->string('judul'); // kolom judul bertipe string
            $table->text('isi'); // kolom isi bertipe text
            $table->date('tanggal'); // kolom tanggal bertipe date
            $table->timestamps(); // kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void // menghapus tabel catatans
    {
        Schema::dropIfExists('catatans'); // menghapus tabel catatans jika ada
    }
};
