<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CharacterController extends Controller
{
    public function buat(): View
    {
        return view('karakter.buat', [
            'kelas' => Character::KELAS,
            'avatar' => Character::AVATAR,
            'warna' => Character::WARNA,
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        $request->user()->character()->create($data);

        return redirect()->route('beranda')
            ->with('sukses', 'Karakter berhasil dibuat. Selamat berpetualang!');
    }

    public function ubah(): View
    {
        $karakter = request()->user()->character;

        return view('karakter.ubah', [
            'karakter' => $karakter,
            'kelas' => Character::KELAS,
            'avatar' => Character::AVATAR,
            'warna' => Character::WARNA,
        ]);
    }

    public function perbarui(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        $request->user()->character()->update($data);

        return redirect()->route('profil.index')
            ->with('sukses', 'Karakter berhasil diperbarui.');
    }

    /** @return array{nama:string, kelas:string, avatar:string, warna_pakaian:string} */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'kelas' => ['required', Rule::in(array_keys(Character::KELAS))],
            'avatar' => ['required', Rule::in(Character::AVATAR)],
            'warna_pakaian' => ['required', Rule::in(array_keys(Character::WARNA))],
        ]);
    }
}
