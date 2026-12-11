@extends('layouts.app')

@section('konten')
<div class="quiz-top">
    <a class="icon-btn" href="{{ route('topik.index') }}" aria-label="Keluar dari latihan">@include('partials.ikon', ['nama' => 'tutup', 'ukuran' => 20])</a>
    <div class="grow">
        <div class="row-between" style="flex-wrap:nowrap;">
            <span class="q-topic-name">{{ $attempt->topic->nama ?? 'Pengulangan' }}</span>
            <span class="q-meta">Soal {{ $nomor }} dari {{ $attempt->total_soal }}</span>
        </div>
        <div class="bar-track" style="margin-top:7px;"><div class="bar-fill xp" style="width:{{ ($nomor - 1) / $attempt->total_soal * 100 }}%"></div></div>
    </div>
</div>

<div class="kartu question-card">
    <p style="margin:0 0 10px;">
        <span class="diff-badge diff-{{ $soal->tingkat }}">{{ $soal->namaTingkat() }}</span>
        @if (($attempt->type ?? '') === 'pengulangan')
            <span class="repeat-badge">@include('partials.ikon', ['nama' => 'ulang', 'ukuran' => 14]) Soal ulangan</span>
        @endif
    </p>
    <h2 class="question-text">{{ $soal->pertanyaan }}</h2>

    @if ($jawabanTerakhir && $jawabanTerakhir['soal_id'] === $soal->id)
        {{-- Pembahasan setelah menjawab --}}
        <div class="options">
            @foreach ($soal->options as $opsi)
                <span class="pilihan {{ $opsi->benar ? 'benar' : 'dim' }}" style="cursor:default">
                    <span class="letter">{{ chr(65 + $loop->index) }}</span>
                    <span>{{ $opsi->teks }}</span>
                    <span class="mark">{{ $opsi->benar ? '✓' : '' }}</span>
                </span>
            @endforeach
        </div>
        <div class="penjelasan {{ $jawabanTerakhir['benar'] ? 'benar' : 'salah' }}">
            <div class="fb-head">
                @if ($jawabanTerakhir['benar'])
                    @include('partials.ikon', ['nama' => 'centang', 'ukuran' => 19]) Benar!
                    <span class="xp-pop">+{{ $jawabanTerakhir['xp'] }} XP</span>
                @else
                    @include('partials.ikon', ['nama' => 'silang', 'ukuran' => 19]) Belum tepat.
                @endif
            </div>
            @if (! $jawabanTerakhir['benar'])
                <p>Soal ini masuk ke daftar pengulangan.</p>
            @endif
            <p>{{ $jawabanTerakhir['penjelasan'] }}</p>
            @if ($jawabanTerakhir['tips'])
                <p class="hint-box">💡 <em>{{ $jawabanTerakhir['tips'] }}</em></p>
            @endif
        </div>
        <form method="POST" action="{{ route('latihan.lanjut', $attempt) }}" style="margin-top:16px">
            @csrf
            <button class="btn" type="submit" style="width:100%;">
                {{ $nomor >= $attempt->total_soal ? 'Lihat Hasil' : 'Soal Berikutnya →' }}
            </button>
        </form>
    @else
        <form method="POST" action="{{ route('latihan.jawab', $attempt) }}">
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
        <p style="color:var(--gray);margin-top:14px;">Pilih satu jawaban. Pembahasan tampil setelah kamu menjawab.</p>
    @endif
</div>
@endsection
