@extends('layouts.app')

@section('title', 'Ujian — Soal ' . $nomor)

@section('content')
    @php
        $jawaban = $state['jawaban'] ?? [];
        $terjawab = count($jawaban);
        $belum = [];
        foreach ($state['question_ids'] as $idx => $qid) {
            if (!isset($jawaban[$qid])) $belum[] = $idx + 1;
        }
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Tantangan evaluasi</p>
            <h1>Ujian berwaktu</h1>
        </div>
    </div>

    <div class="latihan-wrap">
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <span class="small muted" style="font-weight: 700;">Soal {{ $nomor }} dari {{ $total }} · {{ $soal->topic->nama }}</span>
                <span class="pill pill-teal">Tingkat {{ $soal->namaTingkat() }}</span>
            </div>
            <div class="bar-track" style="margin-bottom: 18px;"><div class="bar-fill" style="width: {{ round(($nomor - 1) / $total * 100) }}%"></div></div>

            <div class="card soal-card">
                <p class="soal-instruksi">Pilih satu jawaban yang paling tepat</p>
                <p class="soal-teks">{!! \App\Services\GameService::teksSoalHtml($soal->pertanyaan) !!}</p>

                <form method="POST" action="{{ route('ujian.jawab', $attempt) }}">
                    @csrf
                    <div class="opsi-list">
                        @foreach($soal->options as $i => $opsi)
                            @php $dipilih = ($jawaban[$soal->id]['pilihan'] ?? null) === $i; @endphp
                            <button type="submit" name="pilihan" value="{{ $i }}" class="opt" style="{{ $dipilih ? 'border-color: var(--teal); background: var(--teal-pale);' : '' }}">
                                <span class="huruf">{{ chr(65 + $i) }}</span>
                                <span>{!! \App\Services\GameService::teksSoalHtml($opsi->teks) !!}</span>
                            </button>
                        @endforeach
                    </div>
                </form>

                <div class="soal-footer">
                    <span class="keterangan">Jawaban tersimpan saat kamu memilih. Tidak ada penjelasan dan skill di ujian.</span>
                    <span class="keterangan">{{ $terjawab }} terjawab · {{ count($belum) }} belum</span>
                </div>
            </div>
        </div>

        <aside>
            <div class="side-card timer-card">
                <div class="timer-label">SISA WAKTU</div>
                <span id="timer-ujian" data-deadline="{{ \Carbon\Carbon::parse($state['deadline'])->timestamp }}">⏱️ --:--</span>
            </div>

            <div class="side-card">
                <p class="side-title">Navigasi soal</p>
                <p style="font-size: 14px; font-weight: 800; margin: 0 0 4px;">{{ $terjawab }} dari {{ $total }} soal terjawab</p>
                <div class="nav-soal">
                    @foreach($state['question_ids'] as $idx => $qid)
                        <span class="nav-nomor {{ isset($jawaban[$qid]) ? 'terjawab' : '' }} {{ $idx + 1 === $nomor ? 'saat-ini' : '' }}">{{ $idx + 1 }}</span>
                    @endforeach
                </div>
                <p class="nav-legenda">● Terjawab&nbsp;&nbsp;&nbsp;○ Belum dijawab</p>
                <p class="nav-legenda">Soal dijawab dengan mengklik opsi. Nomor di atas hanya penanda.</p>

                <form method="POST" action="{{ route('ujian.kumpulkan', $attempt) }}" id="form-ujian" class="mt">
                    @csrf
                </form>
                <button type="button" class="btn btn-primary btn-block" onclick="document.getElementById('modal-kumpulkan').hidden = false;">Kumpulkan ujian</button>
            </div>
        </aside>
    </div>

    <div class="modal-overlay" id="modal-kumpulkan" hidden>
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-judul">
            <h3 id="modal-judul">Kumpulkan jawabanmu?</h3>
            <p class="sub">Jawaban yang sudah dipilih tidak bisa diubah lagi. Soal kosong dihitung salah.</p>
            <div class="modal-stats">
                <div class="modal-stat"><b>{{ $terjawab }} dari {{ $total }}</b><span>Terjawab</span></div>
                <div class="modal-stat"><b>{{ count($belum) }} soal</b><span>Belum dijawab</span></div>
            </div>
            @if(count($belum) > 0)
                <div class="modal-warn">Masih ada {{ count($belum) }} soal kosong: nomor {{ implode(', ', $belum) }}.<br>Soal yang tidak dijawab tidak mendapat nilai.</div>
            @endif
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('modal-kumpulkan').hidden = true;">Kembali</button>
                <button type="submit" form="form-ujian" class="btn btn-dark">Ya, kumpulkan</button>
            </div>
        </div>
    </div>
@endsection
