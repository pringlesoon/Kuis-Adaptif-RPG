@extends('layouts.app')

@section('title', 'Hasil')

@section('content')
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

    <div class="card" style="text-align: center;">
        <p class="muted" style="margin: 0;">
            {{ $attempt->type === 'ujian' ? '⏱️ Hasil Ujian' : ($attempt->type === 'pengulangan' ? '🔁 Hasil Pengulangan' : '📝 Hasil Latihan') }}
            @if($attempt->mission)
                · {{ $attempt->mission->topic->nama }} — {{ $attempt->mission->judul }}
            @endif
        </p>
        <div class="hasil-skor mt">{{ $attempt->correct_count }}<small> / {{ $attempt->total_count }} benar</small></div>
        <p style="font-size: 20px; font-weight: 800; margin: 8px 0 0;">
            @if($attempt->type === 'ujian')
                Nilai {{ $attempt->score }}/100
                @if($attempt->score >= 70)
                    · 🎓 Lulus!
                @else
                    · Belum lulus — coba lagi ya.
                @endif
            @else
                Skor {{ $attempt->score }}/100
            @endif
        </p>
        <p class="muted">+{{ $attempt->xp_earned }} XP didapat</p>

        @if($attempt->type === 'ujian' && !empty($attempt->state['waktu_habis']))
            <p class="alert alert-galat" style="text-align: left;">Waktu habis — ujian dikumpulkan otomatis.</p>
        @endif
    </div>

    @if($salah->isNotEmpty())
        <div class="card mt">
            <h3>Soal yang masih salah ({{ $salah->count() }})</h3>
            <p class="muted small">Soal-soal ini sudah masuk daftar pengulangan. Ulangi sampai benar-benar nempel.</p>
            <ul>
                @foreach($salah as $soal)
                    <li>{{ $soal->topic->nama }} — {{ \Illuminate\Support\Str::limit($soal->pertanyaan, 80) }}</li>
                @endforeach
            </ul>
            <a class="btn btn-teal" href="{{ route('pengulangan.index') }}">Ulangi Soal Salah</a>
        </div>
    @endif

    <div class="mt" style="display: flex; gap: 10px; flex-wrap: wrap;">
        @if($attempt->mission)
            <a class="btn btn-primary" href="{{ route('topik.tampil', $attempt->mission->topic) }}">Kembali ke Topik</a>
        @endif
        <a class="btn" href="{{ route('beranda') }}">Ke Beranda</a>
        <a class="btn" href="{{ route('kemajuan.index') }}">Lihat Kemajuan</a>
    </div>
@endsection
