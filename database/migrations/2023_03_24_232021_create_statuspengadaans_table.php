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
        Schema::create('statuspengadaans', function (Blueprint $table) {
            $table->id('id_statuspengadaan');
             $table->enum('approval_level', ['kepalabagianumum', 'purchase', 'completed'])->default('kepalabagianumum');
            $table->boolean('kepalabagian_approved')->default(false);
            $table->boolean('purchase_approved')->default(false);
            $table->enum('status', ['pending', 'disetujui', 'ditolak']);
            $table->text('catatan', 100)->nullable();
            // $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            // $table->foreignId('pengadaan_id')->constrained()->onDelete('cascade');

             $table->foreignId('user_id')->nullable()->constrained('users', 'id_user')->onDelete('set null');
            $table->foreignId('pengadaan_id')->constrained('pengadaans', 'id_pengadaan')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statuspengadaans');
    }
};
