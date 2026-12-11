@extends('layouts.app')

@section('title', 'Kemajuan')

@section('content')
    @php
        $due = auth()->user()->reviewQueue()->count();
        $ketepatan = $totalJawab > 0 ? (int) round($totalBenar / $totalJawab * 100) : 0;
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Catatan perjalanan</p>
            <h1>Kemajuan</h1>
            <p class="sub">Pantau penguasaan materi dan tentukan topik yang perlu kamu latih lagi. Identitas karakter dan akun ada di halaman <a href="{{ route('profil.index') }}">Profil</a>.</p>
        </div>
    </div>

    <div class="stat-grid-3 mt">
        <div class="card stat-box"><b>{{ $totalJawab }}</b><span>Soal dijawab</span></div>
        <div class="card stat-box"><b>{{ $ketepatan }}%</b><span>Ketepatan jawaban</span></div>
        <div class="card stat-box"><b>{{ $totalLatihan + $totalUjian }}</b><span>Total sesi belajar</span></div>
    </div>

    <div class="grid grid-2 mt">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                <h3 style="margin: 0;">Penguasaan topik</h3>
                <span class="pill pill-teal">8 topik</span>
            </div>
            <p class="muted small" style="margin: 6px 0 8px;">Pilih topik untuk langsung membuka latihan.</p>
            @foreach($topics as $topic)
                <a class="topik-row" href="{{ route('topik.tampil', $topic) }}">
                    <span class="nama">{{ $topic->ikon }} {{ $topic->nama }}</span>
                    <span class="bar-track"><span class="bar-fill" style="display: block; width: {{ $topic->persen }}%;"></span></span>
                    <span class="persen">{{ $topic->persen }}%</span>
                </a>
            @endforeach
        </div>

        <div>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                    <h3 style="margin: 0;">Soal untuk diulang</h3>
                    <span class="pill pill-blue">{{ $due }}</span>
                </div>
                @if($due > 0)
                    <p class="muted small" style="margin: 10px 0 14px;">Ada {{ $due }} soal yang pernah salah dan menunggu diulang.</p>
                    <a class="btn btn-teal btn-block" href="{{ route('pengulangan.index') }}">Ulangi Sekarang</a>
                @else
                    <div class="empty-state">
                        <div class="empty-ikon">🌿</div>
                        <div style="font-weight: 900; margin-top: 8px;">Tidak ada pengulangan</div>
                        <p class="muted small" style="margin: 4px 0 0;">Belum ada soal yang perlu diulang hari ini.</p>
                    </div>
                @endif
            </div>

            <div class="card mt">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                    <h3 style="margin: 0;">Lencana pencapaian</h3>
                    <span class="pill pill-yellow">{{ count($dimiliki) }}/{{ $semuaLencana->count() }}</span>
                </div>
                <div class="badge-grid" style="margin-top: 16px;">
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
            </div>
        </div>
    </div>
@endsection
