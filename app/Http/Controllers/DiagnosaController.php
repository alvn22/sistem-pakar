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
        $gejalaDipilih = $request->gejala ?? [];

        $penyakits = Penyakit::with('rules.gejala')->get();

        $hasilDiagnosa = null;

        foreach ($penyakits as $penyakit) {

            $ruleGejala = $penyakit->rules
                ->map(fn($rule) => $rule->gejala->kode)
                ->toArray();

            $semuaTerpenuhi = true;

            foreach ($ruleGejala as $kodeGejala) {

                if (!in_array($kodeGejala, $gejalaDipilih)) {
                    $semuaTerpenuhi = false;
                    break;
                }
            }

            if ($semuaTerpenuhi) {
                $hasilDiagnosa = $penyakit;
                break;
            }
        }

        return view('diagnosa.hasil', compact('hasilDiagnosa'));
    }
}
