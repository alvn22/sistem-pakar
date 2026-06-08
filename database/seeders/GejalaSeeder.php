<?php

namespace Database\Seeders;

use App\Models\Gejala;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GejalaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['kode'=>'G01','nama'=>'Minat aktivitas berkurang'],
            ['kode'=>'G02','nama'=>'Konsentrasi menurun'],
            ['kode'=>'G03','nama'=>'Percaya diri berkurang'],
            ['kode'=>'G04','nama'=>'Merasa paling hebat'],
            ['kode'=>'G05','nama'=>'Suka menyendiri'],
            ['kode'=>'G06','nama'=>'Mudah marah'],
            ['kode'=>'G07','nama'=>'Bicara susah dipahami'],
            ['kode'=>'G08','nama'=>'Tingkah laku aneh'],
            ['kode'=>'G09','nama'=>'Banyak bicara'],
            ['kode'=>'G10','nama'=>'Topik meloncat-loncat'],
            ['kode'=>'G11','nama'=>'Moody'],
            ['kode'=>'G12','nama'=>'Pembicaraan susunan kata kacau'],
            ['kode'=>'G13','nama'=>'Halusinasi'],
            ['kode'=>'G14','nama'=>'Bicara pelan dan suara lemah'],
            ['kode'=>'G15','nama'=>'Sering cemas'],
            ['kode'=>'G16','nama'=>'Sedih'],
            ['kode'=>'G17','nama'=>'Tidur terganggu'],
            ['kode'=>'G18','nama'=>'Ide bunuh diri'],
        ];

        foreach ($data as $item) {
            Gejala::create($item);
        }
    }
}
