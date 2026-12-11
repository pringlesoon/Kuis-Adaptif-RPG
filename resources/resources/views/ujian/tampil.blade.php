@extends('layouts.app')

@section('konten')
<div class="quiz-top">
    <a class="icon-btn" href="{{ route('ujian.index') }}" aria-label="Keluar dari ujian">@include('partials.ikon', ['nama' => 'tutup', 'ukuran' => 20])</a>
    <div class="grow">
        <div class="row-between" style="flex-wrap:nowrap;">
            <span class="q-topic-name">Ujian Struktur Data</span>
            <span class="timer" id="timer">--:--</span>
        </div>
        <p class="q-meta" style="margin-top:6px;">Soal {{ $nomor }} dari {{ $attempt->total_soal }}</p>
    </div>
</div>

<div class="kartu question-card">
    <h2 class="question-text">{{ $soal->pertanyaan }}</h2>
    <form method="POST" action="{{ route('ujian.jawab', $attempt) }}" id="form-jawab">
        @csrf
        <div class="options">
            @foreach ($soal->options as $opsi)
                <button class="pilihan" type="submit" name="option_id" value="{{ $opsi->id }}">
                    <span class="letter">{{ chr(65 + $loop->index) }}</span>
                    <span>{{ $opsi->teks }}</span>
                </button>
            @endforeach
        </div>
    </form>
    <form method="POST" action="{{ route('ujian.kumpulkan', $attempt) }}" id="form-kumpul" style="margin-top:16px">
        @csrf
        <button class="btn hijau" type="submit" style="width:100%;">Kumpulkan Ujian</button>
    </form>
</div>

<script>
    let sisa = {{ $sisaDetik }};
    const el = document.getElementById('timer');
    const total = {{ $sisaDetik }};
    function tampil() {
        const m = Math.floor(Math.max(sisa, 0) / 60);
        const d = Math.max(sisa, 0) % 60;
        el.textContent = String(m).padStart(2, '0') + ':' + String(d).padStart(2, '0');
        el.classList.toggle('danger', sisa <= 60);
        el.classList.toggle('warn', sisa > 60 && sisa <= 300);
    }
    tampil();
    const t = setInterval(() => {
        sisa--;
        tampil();
        if (sisa <= 0) {
            clearInterval(t);
            document.getElementById('form-kumpul').submit();
        }
    }, 1000);
</script>
@endsection
