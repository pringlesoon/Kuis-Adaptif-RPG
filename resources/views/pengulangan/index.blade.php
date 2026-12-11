@extends('layouts.app')

@section('konten')
<h1 style="font-size:24px; font-weight:800; margin-bottom:4px;">Pengulangan</h1>
<p style="color:var(--gray); margin-bottom:16px;">Soal-soal yang pernah kamu jawab salah. Jawab benar di sini untuk menghapusnya dari daftar.</p>

@if ($antrean->isEmpty())
    <div class="kartu empty-state">
        <p>Belum ada soal untuk diulang.</p>
        <a class="btn" href="{{ route('topik.index') }}">Mulai Latihan</a>
    </div>
@else
    <div class="kartu">
        <p><strong>{{ $antrean->count() }} soal</strong> menunggu diulang.</p>
        <form method="POST" action="{{ route('pengulangan.mulai') }}" style="margin-top:12px;">
            @csrf
            <button class="btn" type="submit" style="width:100%;">Mulai Pengulangan (maks. 5 soal)</button>
        </form>
    </div>
    @foreach ($antrean as $a)
        <div class="kartu" style="margin-top:12px;">
            <p style="margin-bottom:8px;">
                <span class="tag">{{ $a->question->topic->nama }}</span>
                <span class="tag {{ strtolower($a->question->namaTingkat()) }}">{{ $a->question->namaTingkat() }}</span>
            </p>
            <p style="font-weight:600;">{{ $a->question->pertanyaan }}</p>
            <p style="color:var(--gray);font-size:13.5px;">Salah {{ $a->jumlah_salah }}x · terakhir {{ $a->last_wrong_at?->format('d M Y H:i') }}</p>
        </div>
    @endforeach
@endif
@endsection
