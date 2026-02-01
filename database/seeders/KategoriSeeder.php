<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Kategori::create([
            'nama' => 'Sekolah'
        ]);
        Kategori::create([
            'nama' => 'Laptop'
        ]);
        Kategori::create([
            'nama' => 'Outdoor'
        ]);
        Kategori::create([
            'nama' => 'Travel'
        ]);
        Kategori::create([
            'nama' => 'Casual'
        ]);
    }
}
