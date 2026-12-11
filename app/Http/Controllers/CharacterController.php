<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CharacterController extends Controller
{
    /** F2 — Tampilkan form buat karakter (sekali di awal). */
    public function buat(): View|RedirectResponse
    {
        if (auth()->user()->character) {
            return redirect()->route('beranda');
        }

        return view('karakter.buat', [
            'kelas' => Character::KELAS,
            'avatar' => Character::AVATAR,
            'warna' => Character::WARNA,
        ]);
    }

    /** F2 — Simpan karakter baru. */
    public function simpan(Request $request): RedirectResponse
    {
        if (auth()->user()->character) {
            return redirect()->route('beranda');
        }

        $data = $this->validasiKarakter($request);

        auth()->user()->character()->create($data);

        return redirect()->route('beranda')
            ->with('sukses', 'Karakter berhasil dibuat. Selamat berpetualang!');
    }

    /** Tampilkan form ubah karakter (nama & gaya bisa diubah lagi). */
    public function ubah(): View|RedirectResponse
    {
        $karakter = auth()->user()->character;

        if (! $karakter) {
            return redirect()->route('karakter.buat');
        }

        return view('karakter.ubah', [
            'karakter' => $karakter,
            'kelas' => Character::KELAS,
            'avatar' => Character::AVATAR,
            'warna' => Character::WARNA,
        ]);
    }

    /** Simpan perubahan karakter. */
    public function perbarui(Request $request): RedirectResponse
    {
        $karakter = auth()->user()->character;

        if (! $karakter) {
            return redirect()->route('karakter.buat');
        }

        $karakter->update($this->validasiKarakter($request));

        return redirect()->route('kemajuan.index')
            ->with('sukses', 'Karakter berhasil diperbarui.');
    }

    /** Aturan validasi form karakter. */
    private function validasiKarakter(Request $request): array
    {
        return $request->validate([
            'avatar' => ['required', 'string', 'in:'.implode(',', Character::AVATAR)],
            'kelas' => ['required', 'string', 'in:'.implode(',', array_keys(Character::KELAS))],
            'nama' => ['required', 'string', 'min:2', 'max:12'],
            'warna_pakaian' => ['required', 'string', 'in:'.implode(',', array_keys(Character::WARNA))],
        ], [
            'avatar.required' => 'Pilih satu avatar.',
            'kelas.required' => 'Pilih satu kelas.',
            'kelas.in' => 'Kelas tidak dikenal.',
            'nama.required' => 'Nama karakter wajib diisi.',
            'nama.max' => 'Nama karakter maksimal 12 huruf.',
            'warna_pakaian.required' => 'Pilih satu warna pakaian.',
        ]);
    }
}
