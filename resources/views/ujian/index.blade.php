@extends('layouts.app')

@section('title', 'Ujian Berwaktu')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Tantangan evaluasi</p>
            <h1>Ujian berwaktu</h1>
            <p class="sub">Uji pemahamanmu tanpa petunjuk dan tanpa penjelasan di tengah pengerjaan.</p>
        </div>
        <span class="pill pill-orange" style="margin-top: 8px;">⏱️ Mode ujian</span>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <div style="font-size: 52px; line-height: 1.2;">📝</div>
            <h2 style="margin-top: 12px;">Siap menghadapi tantangan?</h2>
            <p class="muted" style="margin: 0;">Ujian ini mengambil satu soal dari tiap topik Struktur Data. Soal dijawab berurutan dan langsung tersimpan — jawaban tidak bisa diubah setelah memilih, jadi pilih dengan yakin.</p>

            <div class="stat-ujian">
                <div><b>8</b><span>Jumlah soal</span></div>
                <div><b>8</b><span>Menit</span></div>
                <div><b>A–D</b><span>Pilihan jawaban</span></div>
            </div>

            @if($bank_waktu > 0)
                <p class="small muted">Bank waktumu: +{{ $bank_waktu }} menit — dari skill Waktu Ekstra yang dipakai saat latihan. Bank waktu dipakai otomatis di ujian ini.</p>
            @endif

            @if($berlangsung)
                <div class="alert alert-info" style="margin-bottom: 16px;">Kamu punya ujian yang sedang berjalan. Lanjutkan dari tempat terakhir.</div>
                <a class="btn btn-primary btn-block" href="{{ route('ujian.tampil', $berlangsung) }}">Lanjutkan Ujian →</a>
            @else
                <form method="POST" action="{{ route('ujian.mulai') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-block">Mulai ujian →</button>
                </form>
            @endif
        </div>

        <div class="card">
            <h2>Aturan ujian</h2>
            <div class="rule-row">
                <div class="rule-ikon">⏳</div>
                <div><div class="rule-nama">Perhatikan waktu</div><div class="rule-desc">Waktu berjalan setelah tombol mulai ditekan.</div></div>
            </div>
            <div class="rule-row">
                <div class="rule-ikon">🚫</div>
                <div><div class="rule-nama">Tanpa penjelasan</div><div class="rule-desc">Pembahasan tidak ditampilkan selama ujian berlangsung.</div></div>
            </div>
            <div class="rule-row">
                <div class="rule-ikon">📝</div>
                <div><div class="rule-nama">Soal salah masuk pengulangan</div><div class="rule-desc">Soal yang salah bisa diulang lagi setelah ujian.</div></div>
            </div>
            <div class="rule-row">
                <div class="rule-ikon">📨</div>
                <div><div class="rule-nama">Kumpulkan jawaban</div><div class="rule-desc">Kamu bisa mengumpulkan lebih awal; soal yang belum dijawab dihitung salah. Saat waktu habis, ujian terkumpul otomatis.</div></div>
            </div>
        </div>
    </div>
@endsection
