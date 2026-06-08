<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Penyakit;
use Illuminate\Http\Request;

class DiagnosaController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function wizard()
    {
        $gejalas = Gejala::all();

        return view('diagnosa.wizard', compact('gejalas'));
    }

    public function proses(Request $request)
    {
        $pilihan = $request->gejala ?? [];
        $hasil = [];
        $penyakits = Penyakit::with('rules.gejala')->get();

        foreach ($penyakits as $penyakit) {
            $ruleGejala = $penyakit->rules
                ->map(function ($rule) {
                    return $rule->gejala->kode;
                })
                ->toArray();

            $cocok = count(
                array_intersect(
                    $pilihan,
                    $ruleGejala
                )
            );

            $persentase =
                ($cocok / count($ruleGejala)) * 100;

            $hasil[] = [
                'nama' => $penyakit->nama,
                'persentase' => round($persentase,2)
            ];
        }

        usort($hasil, fn($a,$b)
            => $b['persentase'] <=> $a['persentase']
        );

        $utama = $hasil[0];

        $kemungkinanLain = array_filter(
            $hasil,
            function ($item) use ($utama) {
                return $item['nama'] !== $utama['nama']
                    && $item['persentase'] > 0;
            }
        );

        return view('diagnosa.hasil', [
            'utama' => $utama,
            'ranking' => $kemungkinanLain
        ]);

        // return view(
        //     'diagnosa.hasil',
        //     [
        //         'utama' => $hasil[0],
        //         'ranking' => $hasil
        //     ]
        // );
    }
}
