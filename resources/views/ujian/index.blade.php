@extends('layouts.app')

@section('konten')
<h1 style="font-size:24px; font-weight:800;">Ujian berwaktu</h1>
<p style="color:var(--gray); margin:4px 0 18px;">Uji pemahamanmu tanpa bantuan, seperti ujian sungguhan.</p>

<div class="kartu">
    <div class="stack" style="gap:10px;">
        <p><strong>{{ $jumlahSoal }} soal</strong> acak dari semua topik.</p>
        <p>Waktu <strong>{{ $menit }} menit</strong>. Jawaban benar mendapat XP sesuai tingkat kesulitan (Mudah 10, Sedang 15, Susah 20).</p>
        <p>Nilai minimal lulus: <strong>70</strong>.</p>
    </div>
    <div style="border-top:1.5px solid #F7E9D7; margin-top:16px; padding-top:16px;">
        <h3 style="font-size:15.5px; margin-bottom:8px;">Aturan singkat</h3>
        <ul style="margin:0; padding-left:20px; color:var(--gray); font-size:14.5px; display:grid; gap:5px;">
            <li>Tidak ada penjelasan dan tidak ada petunjuk selama ujian berlangsung.</li>
            <li>Jawaban masih bisa diganti selama waktu belum habis dan belum dikumpulkan.</li>
            <li>Kalau waktu habis, jawaban terkumpul otomatis.</li>
        </ul>
    </div>
    <form method="POST" action="{{ route('ujian.mulai') }}" style="margin-top:20px;">
        @csrf
        <button class="btn" type="submit" style="width:100%;">Mulai ujian</button>
    </form>
</div>

@if ($riwayat->isNotEmpty())
    <div class="kartu">
        <h3 style="font-size:17px;margin-bottom:6px;">Riwayat Ujian</h3>
        @foreach ($riwayat as $r)
            <div class="wrong-item">
                <div>
                    <p class="t">{{ $r->finished_at?->format('d M Y H:i') }}</p>
                    <p class="s">Benar {{ $r->benar }}/{{ $r->total_soal }} · Nilai {{ $r->skor }}% · +{{ $r->xp_earned }} XP</p>
                </div>
                <span style="flex:none;font-weight:800;color:{{ $r->skor >= 70 ? 'var(--teal)' : 'var(--red)' }};">{{ $r->skor >= 70 ? '✓ Lulus' : '✗ Belum lulus' }}</span>
            </div>
        @endforeach
    </div>
@endif
@endsection
