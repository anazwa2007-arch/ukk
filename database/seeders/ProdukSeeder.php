<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Produk::create([
            'nama' => 'Tas Ransel wd 1000',
            'kategori_id' => 1,
            'deskripsi' => 'Memiliki bahan tahan air',
            'harga' => 50000,
            'stock' => 14,
            'berat' => 200,
            'foto' => 'fotoKue/5k7NtGgAD2s3GusCJ0hKObewAGHQq7Lij4xDhrJu.jpg'
        ]);
    }
}
