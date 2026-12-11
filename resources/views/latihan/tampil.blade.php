@extends('layouts.app')

@section('title', 'Latihan — ' . ($topic?->nama ?? 'Pengulangan'))

@section('content')
    @php
        $pengguna = auth()->user();
        $benarSesi = $state['benar'] ?? 0;
        $ulangSesi = count($state['salah_ids'] ?? []);
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Latihan adaptif</p>
            <h1>{{ $topic?->nama ?? 'Pengulangan' }}</h1>
        </div>
        <button type="button" class="btn btn-ghost btn-sm" style="color: var(--teal);"
                onclick="document.getElementById('modal-keluar-latihan').hidden = false;">✕ Keluar</button>
    </div>

    <div class="latihan-wrap">
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <span class="small muted" style="font-weight: 700;">Soal {{ $nomor }} dari {{ $total }}</span>
                <span class="pill pill-teal">Tingkat {{ $soal->namaTingkat() }}</span>
            </div>
            <div class="bar-track" style="margin-bottom: 18px;"><div class="bar-fill" style="width: {{ round(($nomor - 1) / $total * 100) }}%"></div></div>

            <div class="card soal-card">
                <p class="soal-instruksi">Pilih satu jawaban yang paling tepat</p>
                <p class="soal-teks">{!! \App\Services\GameService::teksSoalHtml($soal->pertanyaan) !!}</p>

                @if(empty($state['feedback']))
                    <form method="POST" action="{{ route('latihan.jawab', $attempt) }}">
                        @csrf
                        <div class="opsi-list">
                            @foreach($soal->options as $i => $opsi)
                                @php $dimatikan = in_array($i, $state['opsi_dinonaktifkan'] ?? [], true); @endphp
                                <button type="submit" name="pilihan" value="{{ $i }}" class="opt" {{ $dimatikan ? 'disabled' : '' }}>
                                    <span class="huruf">{{ chr(65 + $i) }}</span>
                                    <span>{!! \App\Services\GameService::teksSoalHtml($opsi->teks) !!}</span>
                                </button>
                            @endforeach
                        </div>
                    </form>

                    @if(!empty($state['petunjuk_ditampilkan']))
                        <div class="hint-box"><strong>💡 Petunjuk dibuka</strong>{!! \App\Services\GameService::teksSoalHtml($soal->petunjuk) !!}</div>
                    @endif

                    <div class="soal-footer">
                        <span class="keterangan">{{ $benarSesi }} benar · {{ $ulangSesi }} perlu diulang</span>
                        <span class="pill">Klik opsi untuk langsung menjawab</span>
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
                                <span>{!! \App\Services\GameService::teksSoalHtml($opsi->teks) !!}{{ $dimatikan ? ' (ditutup)' : '' }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="feedback {{ $fb['benar'] ? 'good' : 'bad' }}">
                        <div class="fb-head">
                            @if($fb['benar'])
                                ✅ Benar! · +{{ $fb['xp'] }} XP
                            @else
                                Belum tepat · +0 XP
                            @endif
                        </div>
                        {!! \App\Services\GameService::teksSoalHtml($fb['penjelasan']) !!}
                    </div>

                    <div class="soal-footer">
                        <span class="keterangan">{{ $benarSesi }} benar · {{ $ulangSesi }} perlu diulang</span>
                        <span style="display: flex; gap: 10px; flex-wrap: wrap;">
                            @if(!empty($fb['boleh_nyawa']))
                                <form method="POST" action="{{ route('latihan.nyawa', $attempt) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-teal">❤️ Pakai Nyawa (sisa {{ $state['nyawa'] }})</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('latihan.lanjut', $attempt) }}">
                                @csrf
                                <button type="submit" class="btn btn-dark">{{ $nomor >= $total ? 'Lihat Hasil' : 'Soal berikutnya →' }}</button>
                            </form>
                        </span>
                    </div>
                @endif
            </div>

            @if(($state['nyawa'] ?? 3) <= 0 && !empty($state['feedback']) && empty($fb['benar']))
                <p class="small muted mt" style="text-align: center;">Jawaban berikutnya tetap Mudah agar konsep dasarnya lebih kuat.</p>
            @endif
        </div>

        <aside>
            <div class="side-card">
                <p class="side-title">Karakter</p>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <div class="avatar-box" style="width: 46px; height: 46px; font-size: 24px; background: {{ $pengguna->character->warna_pakaian }}22;">{{ $pengguna->character->avatar }}</div>
                    <div>
                        <div style="font-size: 15px; font-weight: 800;">{{ $pengguna->character->nama }}</div>
                        <div class="small muted">Level {{ $levelSidebar['level'] }}</div>
                    </div>
                </div>
                <div class="bar-track" style="margin-top: 14px;"><div class="bar-fill xp" style="width: {{ $levelSidebar['persen'] }}%"></div></div>
                <div class="bar-label"><span>{{ $levelSidebar['sisa'] }} / {{ $levelSidebar['perlu'] }} XP</span></div>
            </div>

            <div class="side-card">
                <p class="side-title">Skill karakter</p>
                <p class="small muted" style="margin: 0 0 12px;">Bantuan untuk mendukung latihanmu.</p>

                <form method="POST" action="{{ route('latihan.petunjuk', $attempt) }}">
                    @csrf
                    <button type="submit" class="skill-row" {{ $state['petunjuk'] <= 0 || !empty($state['petunjuk_ditampilkan']) ? 'disabled' : '' }}>
                        <span class="skill-ikon">💡</span>
                        <span><span class="skill-nama">Petunjuk</span><br><span class="skill-desc">Lihat petunjuk soal</span></span>
                        <span class="skill-sisa pill">Sisa {{ $state['petunjuk'] }}</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('latihan.waktu', $attempt) }}">
                    @csrf
                    <button type="submit" class="skill-row" {{ $state['waktu'] <= 0 ? 'disabled' : '' }}>
                        <span class="skill-ikon">⏱️</span>
                        <span><span class="skill-nama">Waktu ekstra</span><br><span class="skill-desc">Tambah 1 menit ke bank waktu ujian</span></span>
                        <span class="skill-sisa pill">Sisa {{ $state['waktu'] }}</span>
                    </button>
                </form>

                <div class="skill-row" style="cursor: default;">
                    <span class="skill-ikon">❤️</span>
                    <span><span class="skill-nama">Nyawa</span><br><span class="skill-desc">Kesempatan mencoba ulang</span></span>
                    <span class="skill-sisa pill pill-red">× {{ $state['nyawa'] }}</span>
                </div>
            </div>

            <div class="side-card">
                <p class="side-title">Perolehan sesi</p>
                <div class="sesi-row"><span>Jawaban benar</span><b>{{ $benarSesi }}</b></div>
                <div class="sesi-row"><span>XP diperoleh</span><b class="xp">{{ $state['xp'] ?? 0 }} XP</b></div>
            </div>
        </aside>
    </div>

    <div class="modal-overlay" id="modal-keluar-latihan" hidden>
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-keluar-judul">
            <h3 id="modal-keluar-judul">Keluar dari sesi ini?</h3>
            <p class="sub">Sesi ini akan dibatalkan dan XP sesi ini tidak tersimpan. Soal yang sudah dijawab tetap tercatat untuk pengulangan.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('modal-keluar-latihan').hidden = true;">Tetap di sini</button>
                <form method="POST" action="{{ route('latihan.keluar', $attempt) }}" style="flex: 1; display: flex;">
                    @csrf
                    <button type="submit" class="btn btn-dark" style="flex: 1;">Ya, keluar</button>
                </form>
            </div>
        </div>
    </div>
@endsection
