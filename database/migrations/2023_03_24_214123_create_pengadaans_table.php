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
        Schema::create('pengadaans', function (Blueprint $table) {
            $table->id('id_pengadaan');
            $table->string('nama_pengadaan', 20);
            $table->text('deskripsi', 100);
            $table->unsignedInteger('quantity');
            $table->date('tanggal_pengajuan');  
            // $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // $table->foreignId('lokasi_id')->nullable()->constrained()->onDelete('set null');
            // $table->foreignId('barang_id')->nullable()->constrained()->onDelete('cascade');
            // $table->foreignId('kategori_id')->constrained()->onDelete('cascade');

                        $table->foreignId('user_id')->constrained('users', 'id_user')->onDelete('cascade');
            $table->foreignId('lokasi_id')->nullable()->constrained('lokasis', 'id_lokasi')->onDelete('set null');
            $table->foreignId('barang_id')->nullable()->constrained('barangs', 'id_barang')->onDelete('cascade');
            $table->foreignId('kategori_id')->constrained('kategoris', 'id_kategori')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengadaans');
    }
};
