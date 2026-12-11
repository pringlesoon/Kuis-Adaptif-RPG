@extends('layouts.app')

@section('title', 'Kemajuan & Profil')

@section('content')
    <h1>Kemajuan & Profil</h1>
    <p class="sub">Statistik belajarmu, lencana yang sudah dibuka, dan profil karaktermu.</p>

    <div class="card">
        <div class="char-card">
            <div class="avatar-box" style="background: {{ $karakter->warna_pakaian }}22;">{{ $karakter->avatar }}</div>
            <div style="flex: 1; min-width: 0;">
                <div class="char-name">{{ $karakter->nama }} <span class="lvl-badge">Level {{ $level['level'] }}</span></div>
                <div class="char-class">{{ $karakter->namaKelas() }} · {{ $user->name }} · {{ $user->email }}</div>
                <div class="bar-track"><div class="bar-fill xp" style="width: {{ $level['persen'] }}%"></div></div>
                <div class="bar-label"><span>{{ $level['sisa'] }} / {{ $level['perlu'] }} XP</span><span>menuju Level {{ $level['level'] + 1 }}</span></div>
            </div>
            <a class="btn btn-sm" href="{{ route('karakter.ubah') }}">Ubah Karakter</a>
        </div>

        <div class="grid grid-4 mt" style="text-align: center;">
            <div>
                <div style="font-size: 26px; font-weight: 800;">{{ $progres->total_xp }}</div>
                <div class="muted small">Total XP</div>
            </div>
            <div>
                <div style="font-size: 26px; font-weight: 800;">🔥 {{ $progres->streak }}</div>
                <div class="muted small">Hari beruntun</div>
            </div>
            <div>
                <div style="font-size: 26px; font-weight: 800;">{{ $totalLatihan }}</div>
                <div class="muted small">Sesi latihan</div>
            </div>
            <div>
                <div style="font-size: 26px; font-weight: 800;">{{ $totalUjian }}</div>
                <div class="muted small">Sesi ujian</div>
            </div>
        </div>

        <p class="muted small" style="margin: 12px 0 0;">
            Jawaban benar: {{ $totalBenar }} dari {{ $totalJawab }} soal yang pernah dijawab.
            @if($progres->bank_waktu_menit > 0)
                Bank waktu ujian: +{{ $progres->bank_waktu_menit }} menit.
            @endif
        </p>
    </div>

    <h2 class="mt">Statistik per Topik</h2>
    <div class="grid grid-2">
        @foreach($topics as $topic)
            <div class="card topik-card">
                <div class="topik-head">
                    <div class="topik-ikon">{{ $topic->ikon }}</div>
                    <div>
                        <h3 style="margin: 0;">{{ $topic->nama }}</h3>
                        <span class="muted small">{{ count($topic->misi_selesai) }}/3 misi · {{ $topic->dikuasai }}/{{ $topic->questions_count }} soal dikuasai</span>
                    </div>
                </div>
                <div class="bar-track"><div class="bar-fill teal" style="width: {{ $topic->persen }}%"></div></div>
                <div class="bar-label">
                    <span>{{ $topic->persen }}% dikuasai</span>
                    <span>Skor terbaik: {{ $topic->skor_terbaik }}</span>
                </div>
                <a class="btn btn-block" href="{{ route('topik.tampil', $topic) }}">Buka Topik</a>
            </div>
        @endforeach
    </div>

    <h2 class="mt">Lencana ({{ count($dimiliki) }}/{{ $semuaLencana->count() }})</h2>
    <div class="badge-grid">
        @foreach($semuaLencana as $badge)
            @php $punya = in_array($badge->slug, $dimiliki, true); @endphp
            <div class="badge-card {{ $punya ? '' : 'locked' }}">
                <div class="badge-ikon">{{ $badge->ikon }}</div>
                <div class="badge-nama">{{ $badge->nama }}</div>
                <div class="badge-desc">{{ $badge->deskripsi }}</div>
                <div class="small" style="margin-top: 6px;">{{ $punya ? '✅ Terbuka' : '🔒 ' . $badge->kriteria }}</div>
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('keluar') }}" class="mt">
        @csrf
        <button type="submit" class="btn btn-ghost">Keluar</button>
    </form>
@endsection
