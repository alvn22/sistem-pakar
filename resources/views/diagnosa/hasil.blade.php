<!DOCTYPE html>
<html>
<head>
<title>Hasil Diagnosa</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">
<div class="max-w-lg mx-auto my-10">
<div class="bg-white rounded-3xl shadow-xl p-8">
    <div class="text-center">
        <h2 class="text-3xl font-bold mb-6">
            Analisis Sistem Pakar
        </h2>
        @if($hasilDiagnosa)
            <h2>Hasil Diagnosa</h2>
            <p>
                Berdasarkan gejala yang dipilih, kemungkinan mengalami:
            </p>
            <h1>{{ $hasilDiagnosa->nama }}</h1>
        @else
            <h2>Tidak ditemukan penyakit yang sesuai</h2>
        @endif
    </div>

    <h4 class="font-bold mt-4">
        Saran Medis
    </h4>
    <ul style="list-style-type: disc; padding-left: 20px;">
        <li>Konsultasi psikolog</li>
        <li>Kelola stres</li>
        <li>Dukungan keluarga</li>
    </ul>

    <div class="mt-8">
        <a href="/diagnosa" class="block text-center bg-blue-500 text-white py-3 rounded-xl">
            Diagnosa Ulang
        </a>
    </div>

</div>

</div>

</body>
</html>