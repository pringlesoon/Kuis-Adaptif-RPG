@extends('layouts.app')

@section('title', 'Ujian — Soal ' . $nomor)

@section('content')
    <div class="card">
        <div class="soal-meta">
            <span class="tag">⏱️ Ujian</span>
            <span class="tag">Soal {{ $nomor }} dari {{ $total }}</span>
            <span class="timer" id="timer-ujian" data-deadline="{{ \Carbon\Carbon::parse($state['deadline'])->timestamp }}">⏱️ --:--</span>
        </div>

        <div class="bar-track" style="margin-bottom: 16px;"><div class="bar-fill" style="width: {{ round(($nomor - 1) / $total * 100) }}%"></div></div>

        <span class="tag">{{ $soal->topic->nama }} · {{ $soal->namaTingkat() }}</span>
        <p class="soal-teks">{{ $soal->pertanyaan }}</p>

        <form method="POST" action="{{ route('ujian.jawab', $attempt) }}">
            @csrf
            <div class="opsi-list">
                @foreach($soal->options as $i => $opsi)
                    <button type="submit" name="pilihan" value="{{ $i }}" class="opt">
                        <span class="huruf">{{ chr(65 + $i) }}</span>
                        <span>{{ $opsi->teks }}</span>
                    </button>
                @endforeach
            </div>
        </form>

        <p class="muted small mt">Jawaban tersimpan saat kamu memilih. Tidak ada penjelasan dan skill di ujian.</p>

        <form method="POST" action="{{ route('ujian.kumpulkan', $attempt) }}" id="form-ujian" onsubmit="return confirm('Kumpulkan ujian sekarang? Soal yang belum dijawab dihitung salah.');">
            @csrf
            <button type="submit" class="btn btn-primary">Kumpulkan Ujian</button>
        </form>
    </div>
@endsection
