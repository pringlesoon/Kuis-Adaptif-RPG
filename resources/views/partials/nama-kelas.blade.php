{{-- Nama kelas karakter seperti di Figma (tampilan saja, bukan data model):
     ksatria → Ksatria Array, penyihir → Penyihir Pointer, penjaga → Penjaga Tree. --}}
{{ ['ksatria' => 'Ksatria Array', 'penyihir' => 'Penyihir Pointer', 'penjaga' => 'Penjaga Tree'][$kode] ?? $kode }}
