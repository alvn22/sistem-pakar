<?php

namespace Database\Seeders;

use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Rule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rules = [
            // P1 Skizofrenia
            ['P1','G01'],
            ['P1','G02'],
            ['P1','G03'],
            ['P1','G05'],
            ['P1','G07'],
            ['P1','G12'],
            ['P1','G14'],
            ['P1','G16'],
            ['P1','G17'],
            ['P1','G18'],

            // P2 Depresi
            ['P2','G05'],
            ['P2','G07'],
            ['P2','G08'],
            ['P2','G12'],
            ['P2','G13'],
            ['P2','G14'],

            // P3 Bipolar
            ['P3','G03'],
            ['P3','G04'],
            ['P3','G06'],
            ['P3','G07'],
            ['P3','G09'],
            ['P3','G10'],
            ['P3','G11'],
            ['P3','G16'],

            // P4 Cemas
            ['P4','G05'],
            ['P4','G15'],

            // P5 Insomnia
            ['P5','G15'],
            ['P5','G16'],
            ['P5','G17'],
        ];

        foreach ($rules as $rule) {

            $penyakit = Penyakit::where('kode', $rule[0])->first();
            $gejala = Gejala::where('kode', $rule[1])->first();

            Rule::create([
                'penyakit_id' => $penyakit->id,
                'gejala_id' => $gejala->id,
                'bobot' => 1
            ]);
        }
    }
}
