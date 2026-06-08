<!DOCTYPE html>
<html>
<head>
<title>Diagnosa</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">
<div class="flex justify-center items-center min-h-screen">
<div class="bg-white w-[500px] rounded-3xl shadow-xl p-8">
    <div class="mb-6">
        <div class="flex justify-between mb-2">
            <span id="stepText">
                Pertanyaan 1 dari 18
            </span>
            <span id="percent">
                5%
            </span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-3">
            <div id="progress" class="bg-blue-500 h-3 rounded-full" style="width:5%">
            </div>
        </div>
    </div>

    <form id="diagnosaForm"
        action="/diagnosa/proses"
        method="POST">
        @csrf
        @foreach($gejalas as $g)
            <input
                type="hidden"
                name="gejala[]"
                value=""
                id="input{{$loop->index}}">
        @endforeach
    </form>
    <div id="questionBox">
    </div>
</div>
</div>

<script>
const questions = @json($gejalas);
let current = 0;
let selected = [];
renderQuestion();
function renderQuestion()
{
    let q = questions[current];
    let percent =
        ((current+1)/questions.length)*100;
    document.getElementById("progress")
        .style.width = percent+"%";
    document.getElementById("percent")
        .innerHTML =
        Math.round(percent)+"%";
    document.getElementById("stepText")
        .innerHTML =
        "Pertanyaan "
        +(current+1)
        +" dari "
        +questions.length;
    document.getElementById("questionBox")
        .innerHTML =
        `
        <h2 class="text-2xl font-bold text-center mb-8">
            Apakah Anda mengalami:
            <br>
            "${q.nama}" ?
        </h2>
        <div class="flex gap-4">
            <button
            onclick="jawabYa()"
            class="w-full bg-blue-500 text-white py-3 rounded-xl">
            YA
            </button>
            <button
            onclick="jawabTidak()"
            class="w-full bg-gray-300 py-3 rounded-xl">
            TIDAK
            </button>
        </div>
        `;
}

function jawabYa()
{
    event.preventDefault();
    selected.push(
        questions[current].kode
    );
    next();
}

function jawabTidak()
{
    event.preventDefault();
    next();
}

function next()
{
    current++;
    if(current >= questions.length)
    {
        submitForm();
        return;
    }
    renderQuestion();
}

function submitForm()
{
    let form =
        document.getElementById(
            'diagnosaForm'
        );
    selected.forEach((kode)=>{
        let input =
            document.createElement("input");
        input.type="hidden";
        input.name="gejala[]";
        input.value=kode;
        form.appendChild(input);
    });
    form.submit();
}

</script>

</body>
</html>