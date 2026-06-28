<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Matakuliah;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        Matakuliah::insert([
            ['kode_matakuliah' => 'IF53413', 'nama_matakuliah' => 'Web II', 'sks' => 3],
            ['kode_matakuliah' => 'IF53414', 'nama_matakuliah' => 'Basis Data', 'sks' => 3],
            ['kode_matakuliah' => 'IF53415', 'nama_matakuliah' => 'Algoritma', 'sks' => 2],
        ]);
    }
}