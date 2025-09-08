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
         Schema::create('lokasis', function (Blueprint $table) {
        $table->id('id_lokasi');
        $table->string('kode_lokasi', 20)->unique(); // tambahkan ini
        $table->string('nama_lokasi', 20);
        $table->string('gedung', 20); 
        $table->string('lantai', 20); 
        $table->string('ruang', 20); 
        $table->string('jenis_ruang', 20); 
        $table->text('deskripsi', 100);
        // $table->foreignId('user_id')->nullable();
         $table->foreignId('user_id')->nullable()->constrained('users', 'id_user')->onDelete('set null'); 
        $table->timestamps();
        $table->softDeletes(); 
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasis');
    }
};
