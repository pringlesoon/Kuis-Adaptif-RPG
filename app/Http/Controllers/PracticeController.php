<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Question;
use App\Models\ReviewQueue;
use App\Models\Topic;
use App\Services\GameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PracticeController extends Controller
{
    /** Jumlah soal per sesi latihan (sesuai prototipe). */
    public const SOAL_PER_SESI = 5;

    /**
     * Mulai sesi latihan adaptif untuk satu topik.
     * Soal pertama diambil dari tingkat sedang; soal berikutnya
     * dipilih di lanjut() dari tingkat saat ini — naik bila jawaban
     * benar, turun bila salah.
     */
    public function mulai(Topic $topic): RedirectResponse
    {
        $user = auth()->user();

        $pertama = $this->pilihSoalAdaptif($topic, 2, [], 1)->first()
            ?? Question::where('topic_id', $topic->id)->inRandomOrder()->firstOrFail();

        $attempt = Attempt::create([
            'user_id' => $user->id,
            'topic_id' => $topic->id,
            'type' => 'latihan',
            'status' => 'berjalan',
            'question_ids' => [$pertama->id],
            'current_index' => 0,
            'tingkat_saat_ini' => 2,
            'total_soal' => self::SOAL_PER_SESI,
            'started_at' => now(),
        ]);

        return redirect()->route('latihan.tampil', $attempt);
    }

    public function tampil(Attempt $attempt): View|RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status === 'selesai') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        $soal = $attempt->soalSekarang();

        if (! $soal) {
            return redirect()->route('hasil.tampil', $attempt);
        }

        return view('latihan.tampil', [
            'attempt' => $attempt,
            'soal' => $soal,
            'nomor' => $attempt->current_index + 1,
            // Jawaban terakhir (bila ada) untuk menampilkan pembahasan.
            'jawabanTerakhir' => session('jawaban_terakhir'),
        ]);
    }

    /**
     * Jawab satu soal: simpan jawaban, beri XP bila benar, masukkan
     * soal yang salah ke daftar pengulangan, lalu tampilkan pembahasan.
     */
    public function jawab(Request $request, Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status === 'selesai') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        $soal = $attempt->soalSekarang();

        if (! $soal) {
            return redirect()->route('hasil.tampil', $attempt);
        }

        // Cegah menjawab soal yang sama dua kali (mis. refresh).
        if ($attempt->answers()->where('question_id', $soal->id)->exists()) {
            return redirect()->route('latihan.tampil', $attempt);
        }

        $data = $request->validate([
            'option_id' => ['required', 'integer', 'exists:question_options,id'],
        ]);

        $opsi = $soal->options()->findOrFail($data['option_id']);
        $benar = (bool) $opsi->benar;
        $xp = $benar ? GameService::xpUntukSoal($soal->tingkat) : 0;

        $attempt->answers()->create([
            'question_id' => $soal->id,
            'question_option_id' => $opsi->id,
            'benar' => $benar,
            'xp' => $xp,
        ]);

        $user = auth()->user();

        if ($benar) {
            $attempt->benar += 1;
            $attempt->xp_earned += $xp;
            GameService::tandaiDikuasai($user, $soal->topic_id, $soal->id, true);
            ReviewQueue::where('user_id', $user->id)
                ->where('question_id', $soal->id)->delete();
        } else {
            GameService::tandaiDikuasai($user, $soal->topic_id, $soal->id, false);
            $antrean = ReviewQueue::firstOrNew([
                'user_id' => $user->id,
                'question_id' => $soal->id,
            ]);
            $antrean->jumlah_salah = ($antrean->exists ? $antrean->jumlah_salah : 0) + 1;
            $antrean->last_wrong_at = now();
            $antrean->save();
        }

        // Kesulitan adaptif: benar -> naik satu tingkat, salah -> turun.
        $attempt->tingkat_saat_ini = $benar
            ? min(3, $attempt->tingkat_saat_ini + 1)
            : max(1, $attempt->tingkat_saat_ini - 1);
        $attempt->save();

        return redirect()->route('latihan.tampil', $attempt)->with('jawaban_terakhir', [
            'soal_id' => $soal->id,
            'benar' => $benar,
            'xp' => $xp,
            'opsi_benar_id' => $soal->options()->where('benar', true)->first()->id,
            'penjelasan' => $soal->penjelasan,
            'tips' => $soal->tips,
            'tingkat' => $soal->tingkat,
        ]);
    }

    /**
     * Lanjut ke soal berikutnya (dipilih adaptif dari tingkat saat ini);
     * bila sudah 5 soal, selesaikan sesi.
     */
    public function lanjut(Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status === 'selesai') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        $attempt->current_index += 1;

        if ($attempt->current_index >= self::SOAL_PER_SESI) {
            return $this->selesaikan($attempt);
        }

        $ids = $attempt->question_ids ?? [];
        $berikutnya = $this->pilihSoalAdaptif(
            $attempt->topic, $attempt->tingkat_saat_ini, $ids, 1
        )->first();

        if (! $berikutnya) {
            return $this->selesaikan($attempt);
        }

        $ids[] = $berikutnya->id;
        $attempt->question_ids = $ids;
        $attempt->save();

        return redirect()->route('latihan.tampil', $attempt);
    }

    /** Halaman hasil + level-up (F7). */
    public function hasil(Attempt $attempt): View
    {
        $this->pastikanMilikSendiri($attempt);

        $user = auth()->user();
        $progres = GameService::pastikanProgres($user);
        $level = GameService::levelUntukXp($progres->total_xp);

        return view('latihan.hasil', [
            'attempt' => $attempt->load('answers.question'),
            'level' => $level,
            'lencanaBaru' => session('lencana_baru', []),
            'naikLevel' => session('naik_level', false),
        ]);
    }

    /** Selesaikan sesi: hitung XP/level/lencana lalu ke halaman hasil. */
    public function selesaikan(Attempt $attempt): RedirectResponse
    {
        $user = auth()->user();

        $attempt->status = 'selesai';
        $attempt->finished_at = now();
        $attempt->save();

        GameService::catatAktivitas($user);
        $infoLevel = GameService::tambahXp($user, $attempt->xp_earned);

        $sesiSempurna = $attempt->benar === $attempt->total_soal && $attempt->total_soal > 0;
        $lencana = GameService::periksaLencana($user, [
            'sesi_sempurna' => $attempt->type === 'latihan' && $sesiSempurna,
            'pengulangan_bersih' => $attempt->type === 'pengulangan' && $sesiSempurna,
        ]);

        return redirect()->route('hasil.tampil', $attempt)->with([
            'lencana_baru' => $lencana->pluck('nama')->all(),
            'naik_level' => $infoLevel['naik_level'],
        ]);
    }

    /**
     * Pilih soal adaptif: utamakan tingkat yang diminta, lalu tingkat
     * lain bila soal di tingkat itu sudah habis / sudah dipakai.
     */
    private function pilihSoalAdaptif(Topic $topic, int $tingkat, array $kecuali, int $jumlah)
    {
        $terpilih = collect();

        foreach ([$tingkat, 2, 1, 3] as $t) {
            if ($terpilih->count() >= $jumlah) {
                break;
            }

            $butuh = $jumlah - $terpilih->count();
            $soal = Question::where('topic_id', $topic->id)
                ->where('tingkat', $t)
                ->whereNotIn('id', array_merge($kecuali, $terpilih->pluck('id')->all()))
                ->inRandomOrder()
                ->limit($butuh)
                ->get();

            $terpilih = $terpilih->merge($soal);
        }

        return $terpilih;
    }

    private function pastikanMilikSendiri(Attempt $attempt): void
    {
        abort_unless($attempt->user_id === auth()->id(), 403);
    }
}
