@extends('layouts.app')

@section('title', 'Latihan — ' . ($topic?->nama ?? 'Pengulangan'))

@section('content')
    <p><a href="{{ $topic ? route('topik.tampil', $topic) : route('beranda') }}">← {{ $attempt->type === 'pengulangan' ? 'Pengulangan' : 'Kembali ke topik' }}</a></p>

    <div class="card">
        <div class="soal-meta">
            <span class="tag">{{ $attempt->type === 'pengulangan' ? '🔁 Pengulangan' : '📝 Latihan' }}</span>
            @if($topic)
                <span class="tag">{{ $topic->ikon }} {{ $topic->nama }}</span>
            @endif
            @if($attempt->mission)
                <span class="tag">{{ $attempt->mission->judul }}</span>
            @endif
            <span class="tag">Soal {{ $nomor }} dari {{ $total }}</span>
            <span class="nyawa-row">❤️ Nyawa: {{ $state['nyawa'] }}</span>
            <span class="tag">⭐ {{ $state['xp'] }} XP sesi ini</span>
        </div>

        <div class="bar-track" style="margin-bottom: 16px;"><div class="bar-fill" style="width: {{ round(($nomor - 1) / $total * 100) }}%"></div></div>

        <span class="tag">{{ $soal->namaTingkat() }}</span>
        <p class="soal-teks">{{ $soal->pertanyaan }}</p>

        @if(empty($state['feedback']))
            <form method="POST" action="{{ route('latihan.jawab', $attempt) }}">
                @csrf
                <div class="opsi-list">
                    @foreach($soal->options as $i => $opsi)
                        @php $dimatikan = in_array($i, $state['opsi_dinonaktifkan'] ?? [], true); @endphp
                        <button type="submit" name="pilihan" value="{{ $i }}" class="opt" {{ $dimatikan ? 'disabled' : '' }}>
                            <span class="huruf">{{ chr(65 + $i) }}</span>
                            <span>{{ $opsi->teks }}</span>
                        </button>
                    @endforeach
                </div>
            </form>

            @if(!empty($state['petunjuk_ditampilkan']))
                <div class="hint-box"><strong>Petunjuk:</strong> {{ $soal->petunjuk }}</div>
            @endif

            <div class="skill-bar">
                <form method="POST" action="{{ route('latihan.petunjuk', $attempt) }}">
                    @csrf
                    <button type="submit" class="skill-btn" {{ $state['petunjuk'] <= 0 || !empty($state['petunjuk_ditampilkan']) ? 'disabled' : '' }}>
                        💡 Petunjuk <small>Sisa {{ $state['petunjuk'] }}</small>
                    </button>
                </form>
                <button type="button" class="skill-btn" disabled>
                    ❤️ Nyawa <small>Sisa {{ $state['nyawa'] }} · dipakai saat jawaban salah</small>
                </button>
                <form method="POST" action="{{ route('latihan.waktu', $attempt) }}">
                    @csrf
                    <button type="submit" class="skill-btn" {{ $state['waktu'] <= 0 ? 'disabled' : '' }}>
                        ⏱️ Waktu Ekstra <small>Sisa {{ $state['waktu'] }} · +1 mnt ujian</small>
                    </button>
                </form>
            </div>
        @else
            @php $fb = $state['feedback']; @endphp
            <div class="opsi-list">
                @foreach($soal->options as $i => $opsi)
                    @php
                        $kelas = '';
                        if ($opsi->benar) $kelas = 'correct';
                        elseif (($state['jawaban'][$soal->id]['pilihan'] ?? null) === $i) $kelas = 'wrong';
                        else $kelas = 'dim';
                        $dimatikan = in_array($i, $state['opsi_dinonaktifkan'] ?? [], true);
                    @endphp
                    <div class="opt {{ $kelas }}">
                        <span class="huruf">{{ chr(65 + $i) }}</span>
                        <span>{{ $opsi->teks }}{{ $dimatikan ? ' (ditutup)' : '' }}</span>
                    </div>
                @endforeach
            </div>

            <div class="feedback {{ $fb['benar'] ? 'good' : 'bad' }}">
                <div class="fb-head">
                    @if($fb['benar'])
                        ✅ Benar! Kerja bagus. <span>+{{ $fb['xp'] }} XP</span>
                    @else
                        ❌ Belum tepat. Jawaban yang benar sudah ditandai hijau.
                    @endif
                </div>
                {{ $fb['penjelasan'] }}
            </div>

            <div style="display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap;">
                @if(!empty($fb['boleh_nyawa']))
                    <form method="POST" action="{{ route('latihan.nyawa', $attempt) }}">
                        @csrf
                        <button type="submit" class="btn btn-teal">❤️ Pakai Nyawa (sisa {{ $state['nyawa'] }}) — coba lagi, XP jadi setengah</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('latihan.lanjut', $attempt) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">{{ $nomor >= $total ? 'Lihat Hasil' : 'Lanjut →' }}</button>
                </form>
            </div>
        @endif

        <form method="POST" action="{{ route('latihan.keluar', $attempt) }}" class="mt" onsubmit="return confirm('Keluar dari sesi ini? Progres sesi ini tidak tersimpan.');">
            @csrf
            <button type="submit" class="btn btn-ghost btn-sm">Keluar dari sesi</button>
        </form>
    </div>
@endsection
