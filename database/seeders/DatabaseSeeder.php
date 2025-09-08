<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Lokasi;
use App\Models\Satuan;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name'      => 'Hardino',
            'email'     => 'hardino@gmail.com',
            'password'  => bcrypt('1234'),
            'roles'     => 'purchase'
        ]);

        User::create([
            'name'      => 'Bagus Wartabola',
            'email'     => 'baguswartabola@gmail.com',
            'password'  => bcrypt('1234'),
            'roles'     => 'staff'
        ]);

        User::create([
            'name'      => 'Mujiyono',
            'email'     => 'mujiyono@gmail.com',
            'password'  => bcrypt('1234'),
            'roles'     => 'kepalabagianumum'
        ]);

        Kategori::create([
            'nama_kategori'      => 'Elektronik',
            'deskripsi' => 'Deskripsi dari kategori elektronik',
            'user_id'   => 1
        ]);

    
       
    }
}
