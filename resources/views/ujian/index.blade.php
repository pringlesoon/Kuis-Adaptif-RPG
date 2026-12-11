@extends('layouts.app')

@section('title', 'Ujian Berwaktu')

@section('content')
    <h1>⏱️ Ujian Berwaktu</h1>
    <p class="sub">Uji pemahamanmu tanpa bantuan — 8 soal, 1 soal dari tiap topik.</p>

    @if($berlangsung)
        <div class="alert alert-info">
            Kamu punya ujian yang sedang berjalan. Lanjutkan dari tempat terakhir.
        </div>
        <a class="btn btn-primary btn-block" href="{{ route('ujian.tampil', $berlangsung) }}">Lanjutkan Ujian</a>
    @else
        <div class="card">
            <h3>Aturan ujian</h3>
            <ul>
                <li><strong>8 soal</strong> — 1 soal acak dari tiap topik.</li>
                <li><strong>8 menit</strong> — hitung mundur berjalan; waktu habis, ujian otomatis dikumpulkan.</li>
                <li><strong>Tanpa penjelasan dan tanpa skill</strong> — tidak ada petunjuk, nyawa, atau waktu ekstra di dalam ujian.</li>
                <li><strong>Soal salah masuk daftar pengulangan</strong> — bisa diulang lagi setelah ujian.</li>
                <li><strong>Lulus bila nilai minimal 70</strong> — membuka lencana Lulus Ujian.</li>
                @if($bank_waktu > 0)
                    <li><strong>Bank waktumu: +{{ $bank_waktu }} menit</strong> — dari skill Waktu Ekstra yang dipakai saat latihan. Bank waktu dipakai otomatis di ujian ini.</li>
                @endif
            </ul>

            <form method="POST" action="{{ route('ujian.mulai') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-block">Mulai Ujian</button>
            </form>
        </div>
    @endif

    <div class="card mt">
        <h3>💡 Tips</h3>
        <p class="muted" style="margin: 0;">
            Selesaikan dulu latihan di tiap topik sebelum ujian — soal ujian diambil dari
            bank soal yang sama. Kalau ada bank waktu dari skill Waktu Ekstra, pakai ujian
            selagi bank waktumu masih ada.
        </p>
    </div>
@endsection
