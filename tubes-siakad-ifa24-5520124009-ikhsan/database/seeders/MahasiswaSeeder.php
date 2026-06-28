<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::insert([
            ['npm' => '5520124009', 'nama' => 'Ikhsan Salman Alfaris', 'nidn' => null],
            ['npm' => '5520124010', 'nama' => 'Budi Prasetyo', 'nidn' => null],
        ]);
    }
}