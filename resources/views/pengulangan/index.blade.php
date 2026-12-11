@extends('layouts.app')

@section('title', 'Pengulangan Soal')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Spaced repetition</p>
            <h1>🔁 Pengulangan Soal</h1>
            <p class="sub">Soal yang pernah salah muncul lagi di sini. Jawab dengan benar supaya materinya benar-benar nempel.</p>
        </div>
    </div>

    @if($jumlah === 0)
        <div class="card kosong">
            <p style="font-size: 40px; margin: 0;">🎉</p>
            <h3>Tidak ada soal yang perlu diulang</h3>
            <p class="muted">Semua soal yang pernah salah sudah dijawab benar. Kerja bagus!</p>
            <a class="btn btn-primary" href="{{ route('topik.index') }}">Lanjut Belajar</a>
        </div>
    @else
        <div class="card">
            <h3>{{ $jumlah }} soal menunggu diulang</h3>
            <p class="muted">Sesi pengulangan berisi maksimal 8 soal, diacak dari daftar ini. Aturannya sama seperti latihan: penjelasan tiap jawaban dan 3 skill.</p>
            <form method="POST" action="{{ route('pengulangan.mulai') }}">
                @csrf
                <button type="submit" class="btn btn-teal btn-block">Mulai Pengulangan</button>
            </form>
        </div>

        <div class="grid mt">
            @foreach($antrean as $item)
                <div class="misi-row">
                    <div>
                        <strong>{{ $item->question->topic->nama }} · {{ $item->question->namaTingkat() }}</strong>
                        <div class="muted small" style="margin-top: 4px;">{!! \App\Services\GameService::teksSoalHtml($item->question->pertanyaan, 100) !!}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
