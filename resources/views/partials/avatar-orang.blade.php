{{--
    Avatar orang datar ala prototipe (port fungsi avatarSVG() dari prototipe HTML).
    Parameter:
      - varian : int 0-5, atau string emoji dari Character::AVATAR (dipetakan ke 0-5)
      - warna  : hex warna pakaian (default #F97316)
      - kelas  : 'ksatria' | 'penyihir' | 'penjaga' | null (menentukan aksesoris)
      - ukuran : ukuran px (default 120)
    Nilai yang tersimpan di DB tetap emoji; pemetaan emoji -> varian mengikuti
    urutan Character::AVATAR: ⚔️->0, 🛡️->1, 🪄->2, 🏹->3, 🐉->4, 🔮->5.
--}}
@php
$__peta = \App\Models\Character::AVATAR;
$__masukan = $varian ?? 0;
if (is_string($__masukan)) {
    $__cari = array_search($__masukan, $__peta, true);
    $__masukan = $__cari === false ? 0 : $__cari;
}
$__idx = max(0, min(5, (int) $__masukan));
$__warna = $warna ?? '#F97316';
$__kelas = $kelas ?? null;
$__ukuran = (int) ($ukuran ?? 120);
$__base = [
    ['kulit' => '#F1C27D', 'rambut' => '#26221F', 'gaya' => 'pendek'],
    ['kulit' => '#FFDFC4', 'rambut' => '#7C4A21', 'gaya' => 'panjang'],
    ['kulit' => '#8D5524', 'rambut' => '#17130F', 'gaya' => 'keriting'],
    ['kulit' => '#FFDBAC', 'rambut' => '#0E7C7B', 'gaya' => 'hijab'],
    ['kulit' => '#E0AC69', 'rambut' => '#3B2A20', 'gaya' => 'kacamata'],
    ['kulit' => '#FFDFC4', 'rambut' => '#7C3AED', 'gaya' => 'kuncir'],
];
$__b = $__base[$__idx];
$__rambut = '';
if ($__b['gaya'] === 'panjang') $__rambut = '<rect x="26" y="26" width="68" height="66" rx="26" fill="' . e($__b['rambut']) . '"/>';
if ($__b['gaya'] === 'hijab') $__rambut = '<path d="M60 12c24 0 36 16 36 38 0 16-6 26-12 32H36C30 76 24 66 24 50c0-22 12-38 36-38Z" fill="' . e($__b['rambut']) . '"/>';
$__atas = '';
if ($__b['gaya'] === 'pendek' || $__b['gaya'] === 'kacamata') $__atas = '<path d="M32 52c0-20 12-32 28-32s28 12 28 32c0 3-2 4-4 2-4-8-6-14-10-16-10 4-24 4-32-2-3 4-4 10-6 16-1 3-4 3-4 0Z" fill="' . e($__b['rambut']) . '"/>';
if ($__b['gaya'] === 'panjang') $__atas = '<path d="M30 54c-2-22 12-36 30-36s32 14 30 36c-1 4-5 4-7 0-3-8-5-13-9-16-9 5-25 5-34-1-3 4-5 9-6 15-1 5-4 6-4 2Z" fill="' . e($__b['rambut']) . '"/>';
if ($__b['gaya'] === 'keriting') $__atas = '<g fill="' . e($__b['rambut']) . '"><circle cx="38" cy="36" r="10"/><circle cx="52" cy="27" r="11"/><circle cx="68" cy="27" r="11"/><circle cx="82" cy="36" r="10"/><circle cx="31" cy="48" r="8"/><circle cx="89" cy="48" r="8"/></g>';
if ($__b['gaya'] === 'kuncir') $__atas = '<path d="M34 50c0-19 11-30 26-30s26 11 26 30c0 3-2 4-4 1-3-7-5-12-9-14-9 4-23 4-30-1-3 3-4 8-5 13-1 4-4 4-4 1Z" fill="' . e($__b['rambut']) . '"/><circle cx="26" cy="62" r="9" fill="' . e($__b['rambut']) . '"/><path d="M24 70c-2 10 1 18 6 24l6-4c-4-6-6-12-5-18Z" fill="' . e($__b['rambut']) . '"/>';
$__ekstra = '';
if ($__b['gaya'] === 'kacamata') $__ekstra = '<g stroke="#2B2B2B" stroke-width="2.6" fill="none"><circle cx="48" cy="58" r="8"/><circle cx="73" cy="58" r="8"/><path d="M56 58h9"/></g>';
$__aksesoris = '';
if ($__kelas === 'ksatria') $__aksesoris = '<g transform="rotate(24 100 92)"><rect x="96" y="58" width="7" height="34" rx="3" fill="#C7CEDA"/><rect x="90" y="90" width="19" height="6" rx="3" fill="#B45309"/><rect x="96.5" y="96" width="6" height="14" rx="3" fill="#92400E"/></g>';
if ($__kelas === 'penyihir') $__aksesoris = '<rect x="97" y="66" width="5" height="40" rx="2.5" transform="rotate(18 100 86)" fill="#92400E"/><path d="M104 44l2.4 5.4 5.4 2.4-5.4 2.4L104 59.6l-2.4-5.4-5.4-2.4 5.4-2.4Z" fill="#FACC15"/>';
if ($__kelas === 'penjaga') $__aksesoris = '<rect x="14" y="62" width="5" height="48" rx="2.5" transform="rotate(-14 16 86)" fill="#92400E"/><path d="M10 34c10-2 18 2 20 12-8 4-16 0-20-12Z" fill="#16A34A"/><path d="M12 44C16 38 22 34 28 32" stroke="#15803D" stroke-width="2" fill="none"/>';
@endphp
<svg width="{{ $__ukuran }}" height="{{ $__ukuran }}" viewBox="0 0 120 120" role="img" aria-label="Avatar karakter">{!! $__rambut !!}<path d="M18 120c2-22 18-34 42-34s40 12 42 34Z" fill="{{ e($__warna) }}"/><rect x="50" y="76" width="20" height="16" rx="6" fill="{{ e($__b['kulit']) }}"/><circle cx="60" cy="56" r="27" fill="{{ e($__b['kulit']) }}"/>{!! $__atas !!}<circle cx="49" cy="57" r="3" fill="#2B2B2B"/><circle cx="71" cy="57" r="3" fill="#2B2B2B"/><path d="M52 69c3 3 13 3 16 0" stroke="#2B2B2B" stroke-width="2.6" fill="none" stroke-linecap="round"/><circle cx="40" cy="66" r="4" fill="#F9A8A8" opacity=".65"/><circle cx="80" cy="66" r="4" fill="#F9A8A8" opacity=".65"/>{!! $__ekstra !!}{!! $__aksesoris !!}</svg>
