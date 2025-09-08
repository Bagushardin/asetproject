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
    Schema::create('barangs', function (Blueprint $table) {
        $table->id('id_barang');
        $table->string('kode_barang', 23)->unique();
        $table->string('gambar',50);
        $table->string('nama', 20);
        $table->text('deskripsi', 100);
        $table->double('harga', 15, 2);
        $table->unsignedInteger('quantity');
        $table->datetime('tanggal');

        // Foreign keys dengan constraint
         $table->foreignId('user_id')->constrained('users', 'id_user')->onDelete('cascade');
         $table->foreignId('kategori_id')->nullable();
         $table->foreignId('lokasi_id')->nullable();
         $table->foreignId('satuan_id')->nullable();

        //      $table->foreignId('user_id')->constrained('users', 'id_user')->onDelete('cascade');
        //    // $table->foreignId('kategori_id')->nullable()->constrained('kategoris', 'id_kategori')->onDelete('set null');
        //     $table->foreignId('lokasi_id')->nullable()->constrained('lokasis', 'id_lokasi')->onDelete('set null');
        //     $table->foreignId('satuan_id')->nullable()->constrained('satuans', 'id_satuan')->onDelete('set null');
            
        
        $table->softDeletes();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('barangs');
}
};
