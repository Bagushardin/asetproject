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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id('id_user_profile');
            $table->foreignId('user_id')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->string('photo_path', 100)->nullable();
            // $table->string('position')->nullable(); // Jabatan/posisi
            $table->string('phone', 12)->nullable();
            $table->text('address', 100)->nullable();
            $table->date('birthdate', 10)->nullable();
            // $table->text('bio')->nullable(); // Deskripsi singkat
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
