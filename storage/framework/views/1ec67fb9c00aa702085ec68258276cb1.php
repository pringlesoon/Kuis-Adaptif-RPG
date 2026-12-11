<?php
$daftarIkon = [
    'beranda' => '<path d="M4 11 12 4l8 7"/><path d="M6 9.5V20h12V9.5"/><path d="M10 20v-5h4v5"/>',
    'topik' => '<rect x="4" y="4" width="7" height="7" rx="2"/><rect x="13" y="4" width="7" height="7" rx="2"/><rect x="4" y="13" width="7" height="7" rx="2"/><rect x="13" y="13" width="7" height="7" rx="2"/>',
    'ujian' => '<circle cx="12" cy="13" r="7.5"/><path d="M12 9.5V13l2.5 2"/><path d="M9.5 3h5"/>',
    'kemajuan' => '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-8"/><path d="M21 20H3"/>',
    'profil' => '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c1.2-3.6 4-5.4 7.5-5.4s6.3 1.8 7.5 5.4"/>',
    'api' => '<path d="M12 3c1 3-2.5 4.8-2.5 7.2A2.6 2.6 0 0 0 12 13a2.6 2.6 0 0 0 2.5-2.6c0-1-.6-1.8-1.2-2.7 2.3 1 4.2 3.3 4.2 6.1A5.8 5.8 0 0 1 12 19.8 5.8 5.8 0 0 1 6.5 14c0-4 3.6-5.9 5.5-11Z"/>',
    'centang' => '<path d="M4.5 12.5 9.5 17.5 19.5 6.5"/>',
    'silang' => '<path d="M6 6l12 12M18 6 6 18"/>',
    'tutup' => '<path d="M6 6l12 12M18 6 6 18"/>',
    'bendera' => '<path d="M6 21V4"/><path d="M6 5h11l-2.5 3.5L17 12H6"/>',
    'hati' => '<path d="M12 20.5S4 15.5 4 9.9A4.4 4.4 0 0 1 12 7a4.4 4.4 0 0 1 8 2.9c0 5.6-8 10.6-8 10.6Z"/>',
    'petunjuk' => '<path d="M9.5 18h5"/><path d="M10.5 21h3"/><path d="M12 3a6 6 0 0 1 3.5 10.9c-.7.5-1 1-1 2.1h-5c0-1.1-.3-1.6-1-2.1A6 6 0 0 1 12 3Z"/>',
    'jam' => '<path d="M7 3h10"/><path d="M7 21h10"/><path d="M8 3c0 4 8 5 8 9s-8 5-8 9"/><path d="M16 3c0 4-8 5-8 9s8 5 8 9"/>',
    'pedang' => '<path d="M5 19 16.5 7.5"/><path d="M14 4l6 6-3.5 1L14 8.5z"/><path d="M4 14l6 6"/><path d="M7.5 20.5 3.5 16.5"/>',
    'tongkat' => '<path d="M6 20 15.5 10.5"/><path d="M17.5 3l.9 2.1L20.5 6l-2.1.9L17.5 9l-.9-2.1L14.5 6l2.1-.9z"/>',
    'daun' => '<path d="M5 19C5 10 11 4.5 20 4c.5 9-5 15-14 15Z"/><path d="M5 19c2-5 5.5-8.5 10-10.5"/>',
    'ulang' => '<path d="M20 12a8 8 0 1 1-2.3-5.6"/><path d="M20 3v4.5h-4.5"/>',
    'bintang' => '<path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8L3.5 9.7l5.9-.9z"/>',
    'trofi' => '<path d="M8 4h8v5a4 4 0 0 1-8 0Z"/><path d="M8 5H4.5a3.5 3.5 0 0 0 3.6 4.5"/><path d="M16 5h3.5a3.5 3.5 0 0 1-3.6 4.5"/><path d="M12 13v3"/><path d="M8.5 20h7l-.8-4H9.3z"/>',
    'buku' => '<path d="M5 4.5A1.5 1.5 0 0 1 6.5 3H19v15H6.7A1.7 1.7 0 0 0 5 19.7Z"/><path d="M5 18.5V4.5"/><path d="M19 18H6.7"/>',
    'target' => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1" fill="currentColor"/>',
    'kunci' => '<rect x="5" y="10.5" width="14" height="9.5" rx="2"/><path d="M8.5 10.5V8a3.5 3.5 0 0 1 7 0v2.5"/>',
    'keluar' => '<path d="M14 4H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h7"/><path d="M10 12h10"/><path d="M17 8.5 20.5 12 17 15.5"/>',
    'pensil' => '<path d="M4 20l1-4L16.5 4.5a2.1 2.1 0 0 1 3 3L8 19z"/><path d="M14.5 6.5l3 3"/>',
    'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 7.8v.4"/>',
    'panah' => '<path d="M4 12h15"/><path d="M14 6l6 6-6 6"/>',
];
$namaIkon = isset($nama) && is_string($nama) ? $nama : 'beranda';
$ukuranIkon = isset($ukuran) && is_numeric($ukuran) ? (int) $ukuran : 22;
$warnaIkon = isset($warna) && is_string($warna) ? $warna : 'currentColor';
?>
<svg class="ic" width="<?php echo e($ukuranIkon); ?>" height="<?php echo e($ukuranIkon); ?>" viewBox="0 0 24 24" fill="none" stroke="<?php echo e($warnaIkon); ?>" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $daftarIkon[$namaIkon] ?? ''; ?></svg>
<?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/partials/ikon.blade.php ENDPATH**/ ?>