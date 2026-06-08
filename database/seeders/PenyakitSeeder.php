<?php

namespace Database\Seeders;

use App\Models\Penyakit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenyakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['kode'=>'P1','nama'=>'Skizofrenia'],
            ['kode'=>'P2','nama'=>'Depresi'],
            ['kode'=>'P3','nama'=>'Bipolar'],
            ['kode'=>'P4','nama'=>'Cemas'],
            ['kode'=>'P5','nama'=>'Insomnia'],
        ];

        foreach ($data as $item) {
            Penyakit::create($item);
        }
    }
}
