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
        <div class="w-48 h-48 rounded-full border-[18px] border-blue-500 mx-auto flex items-center justify-center">
            <div>
                <h1 class="text-4xl font-bold">
                    {{ $utama['persentase'] }}%
                </h1>
                <p>Keyakinan</p>
            </div>
        </div>
        <h3 class="text-2xl font-bold mt-4">Kemungkinan {{ $utama['nama'] }}</h3>
    </div>

    <h4 class="font-bold mt-4">Kemungkinan Lain</h4>
    @foreach($ranking as $item)
        <p>
            {{ $item['nama'] }}
            -
            {{ $item['persentase'] }}%
        </p>
    @endforeach

    {{-- <div class="mt-8">
        <h4 class="font-bold mb-3">
            Ringkasan Analisis
        </h4>
        <p class="text-gray-600">
            Berdasarkan gejala yang dipilih,
            sistem mendeteksi indikasi
            {{ $hasil['nama'] }}
            dengan tingkat keyakinan
            {{ $hasil['persentase'] }}%.
        </p>
    </div> --}}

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