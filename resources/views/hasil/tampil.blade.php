@extends('layouts.app')

@section('title', 'Hasil')

@section('content')
    @php
        $progresHasil = auth()->user()->progress;
        $levelHasil = $progresHasil ? \App\Services\GameService::levelUntukXp($progresHasil->total_xp) : ['level' => 1, 'perlu' => 200, 'sisa' => 0, 'persen' => 0];
        $totalXp = $progresHasil?->total_xp ?? 0;
        $tipe = $attempt->type === 'ujian' ? 'Ujian' : ($attempt->type === 'pengulangan' ? 'Pengulangan' : 'Latihan');
        $ikonTipe = $attempt->type === 'ujian' ? '⏱️' : ($attempt->type === 'pengulangan' ? '🔁' : '🧠');
    @endphp

    @if($lencanaBaru->isNotEmpty())
        <div class="badge-baru">
            <h3 style="margin-top: 0;">🎉 Lencana baru terbuka!</h3>
            <div class="badge-grid">
                @foreach($lencanaBaru as $badge)
                    <div class="badge-card">
                        <div class="badge-ikon">{{ $badge->ikon }}</div>
                        <div class="badge-nama">{{ $badge->nama }}</div>
                        <div class="badge-desc">{{ $badge->deskripsi }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(session('naik_level'))
        <div class="alert alert-sukses">🎉 Naik level! Kamu sekarang Level {{ session('naik_level') }}.</div>
    @endif

    <div class="page-head">
        <div>
            <p class="eyebrow">Hasil {{ strtolower($tipe) }}</p>
            <h1>Selesai!</h1>
            <p class="sub">
                @if($attempt->type === 'ujian')
                    Hasil ujianmu sudah tercatat.
                @elseif($attempt->type === 'pengulangan')
                    Pengulangan selesai — materinya makin nempel.
                @else
                    Terus berlatih untuk memperkuat pemahamanmu.
                @endif
                @if($attempt->mission)
                    {{ $attempt->mission->topic->nama }} — {{ $attempt->mission->judul }}
                @endif
            </p>
        </div>
        <span class="pill pill-teal" style="margin-top: 8px;">{{ $ikonTipe }} {{ $tipe }}</span>
    </div>

    <div class="card" style="text-align: center;">
        <div style="font-size: 55px; line-height: 1.2;">🏆</div>
        <p class="hasil-label" style="margin: 8px 0 0;">Nilai kamu</p>
        <div class="hasil-skor">{{ $attempt->score }}</div>
        <p class="muted" style="margin: 4px 0 0;">{{ $attempt->correct_count }} benar dari {{ $attempt->total_count }} soal</p>
        @if($attempt->type === 'ujian')
            <p style="font-weight: 800; margin: 8px 0 0;">
                @if($attempt->score >= 70)
                    🎓 Lulus!
                @else
                    Belum lulus — coba lagi ya.
                @endif
            </p>
        @endif
        <div class="bar-track" style="max-width: 420px; margin: 16px auto 0;"><div class="bar-fill" style="width: {{ $attempt->score }}%"></div></div>

        @if($attempt->type === 'ujian' && !empty($attempt->state['waktu_habis']))
            <p class="alert alert-galat" style="text-align: left; margin: 18px 0 0;">⏱️ Waktu habis — ujian dikumpulkan otomatis. Jawaban yang sudah dipilih tetap tercatat.</p>
        @endif
    </div>

    <div class="grid grid-2 mt">
        <div class="card stat-card">
            <p class="hasil-label" style="margin: 0;">XP diperoleh</p>
            <div class="stat-num orange">+{{ $attempt->xp_earned }} XP</div>
            <p class="muted small" style="margin: 6px 0 12px;">Total pengalamanmu sekarang {{ $totalXp }} XP.</p>
            <div class="bar-track"><div class="bar-fill xp" style="width: {{ $levelHasil['persen'] }}%"></div></div>
            <div class="bar-label"><span>{{ $levelHasil['sisa'] }} / {{ $levelHasil['perlu'] }} XP</span><span>Level {{ $levelHasil['level'] }}</span></div>
        </div>
        <div class="card stat-card">
            <p class="hasil-label" style="margin: 0;">Level saat ini</p>
            <div class="stat-num teal">Level {{ $levelHasil['level'] }}</div>
            <p class="muted small" style="margin: 6px 0 0;">Butuh {{ $levelHasil['perlu'] - $levelHasil['sisa'] }} XP lagi untuk naik ke level berikutnya.</p>
        </div>
    </div>

    <div class="card mt">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
            <h3 style="margin: 0;">Bagian yang bisa ditingkatkan</h3>
            <span class="pill pill-blue">{{ $salah->count() }} soal</span>
        </div>
        @if($salah->isNotEmpty())
            <p class="muted small">Soal-soal ini sudah masuk daftar pengulangan. Ulangi sampai benar-benar nempel.</p>
            <ul style="margin: 12px 0;">
                @foreach($salah as $soal)
                    <li>{{ $soal->topic->nama }} — {{ \Illuminate\Support\Str::limit($soal->pertanyaan, 80) }}</li>
                @endforeach
            </ul>
            <a class="btn btn-teal" href="{{ route('pengulangan.index') }}">Ulangi Soal Salah</a>
        @else
            <div class="empty-state">
                <div class="empty-ikon">🎉</div>
                <div style="font-weight: 900; margin-top: 8px;">Semua jawaban tepat!</div>
                <p class="muted small" style="margin: 4px 0 0;">Pertahankan konsistensi belajarmu.</p>
            </div>
        @endif
    </div>

    <div class="mt" style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
        <a class="btn btn-primary" href="{{ route('beranda') }}">Kembali ke beranda</a>
        <a class="btn btn-outline" href="{{ route('topik.index') }}">Pilih topik lain</a>
    </div>
@endsection
