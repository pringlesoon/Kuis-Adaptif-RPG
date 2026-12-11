@extends('layouts.app')

@section('konten')
<div class="kartu result-hero">
    @if ($naikLevel)
        <div class="levelup-block" style="margin-bottom:18px;">
            <div class="big-badge">@include('partials.ikon', ['nama' => 'trofi', 'ukuran' => 44, 'warna' => '#713F12'])</div>
            <h1 style="font-size:24px;">Naik Level!</h1>
            <p style="color:var(--gray);font-weight:600;">Kamu sekarang Level {{ $level['level'] }}</p>
        </div>
    @endif
    <h1>{{ $naikLevel ? 'Hebat!' : 'Sesi Selesai!' }}</h1>
    <p class="score-sub">
        {{ $attempt->type === 'ujian' ? 'Ujian' : ($attempt->type === 'pengulangan' ? 'Pengulangan' : 'Latihan') }}
        {{ $attempt->topic->nama ?? '' }}
    </p>
    <div class="score-big">{{ $attempt->benar }} / {{ $attempt->total_soal }}</div>
    <p class="score-sub">jawaban benar · +{{ $attempt->xp_earned }} XP</p>
    <div class="stat-grid" style="max-width:560px;margin:18px auto 0;">
        <div class="stat-box">
            <div class="num">{{ $attempt->benar }} / {{ $attempt->total_soal }}</div>
            <div class="lbl">Jawaban Benar</div>
        </div>
        <div class="stat-box">
            <div class="num">+{{ $attempt->xp_earned }} XP</div>
            <div class="lbl">XP Didapat</div>
        </div>
        @if ($attempt->type === 'ujian')
            <div class="stat-box">
                <div class="num">{{ $attempt->skor }}%</div>
                <div class="lbl">Nilai (lulus ≥ 70)</div>
            </div>
        @else
            <div class="stat-box">
                <div class="num">Level {{ $level['level'] }}</div>
                <div class="lbl">{{ $level['sisa'] }} / {{ $level['perlu'] }} XP</div>
            </div>
        @endif
    </div>
    @if (! empty($lencanaBaru))
        <div style="margin-top:18px">
            <h3 style="margin-bottom:8px;">Lencana Baru!</h3>
            @foreach ($lencanaBaru as $nama)
                <span class="lencana">{{ $nama }}</span>
            @endforeach
        </div>
    @endif
    <p style="margin-top:22px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
        <a class="btn btn-secondary" href="{{ route('beranda') }}">Kembali ke Beranda</a>
        <a class="btn" href="{{ route('kemajuan.index') }}">Lihat Kemajuan</a>
    </p>
</div>

<div class="kartu">
    <h3 style="font-size:17px;margin-bottom:6px;">Rincian Jawaban</h3>
    @foreach ($attempt->answers as $j)
        <div class="wrong-item">
            <div>
                <p class="t">{{ $j->question->pertanyaan }}</p>
                <p class="s">{{ $j->question->namaTingkat() }}{{ $j->benar ? ' · +'.$j->xp.' XP' : '' }}</p>
            </div>
            <span style="flex:none;font-weight:800;color:{{ $j->benar ? 'var(--teal)' : 'var(--red)' }};">{{ $j->benar ? '✓ Benar' : '✗ Salah' }}</span>
        </div>
    @endforeach
</div>
@endsection
