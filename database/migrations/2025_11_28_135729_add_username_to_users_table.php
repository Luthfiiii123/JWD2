<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void // menambahkan kolom username pada tabel users
    {
        Schema::table('users', function (Blueprint $table) { // menambahkan kolom username pada tabel users
            $table->string('username')->unique()->after('id'); // kolom username bertipe string, unik, dan ditempatkan setelah kolom id
        });
    }

    /**
     * Reverse the migrations.
     */ 
    public function down(): void // menghapus kolom username dari tabel users
    {
        Schema::table('users', function (Blueprint $table) { // menghapus kolom username dari tabel users
            $table->dropColumn('username');  // menghapus kolom username
        });
    }
};
