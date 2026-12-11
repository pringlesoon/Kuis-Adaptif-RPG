
    "use strict";
    /* ================= IKON FLAT (SVG) ================= */
    const ICON_PATHS = {
      beranda: '<path d="M4 11 12 4l8 7"/><path d="M6 9.5V20h12V9.5"/><path d="M10 20v-5h4v5"/>',
      topik: '<rect x="4" y="4" width="7" height="7" rx="2"/><rect x="13" y="4" width="7" height="7" rx="2"/><rect x="4" y="13" width="7" height="7" rx="2"/><rect x="13" y="13" width="7" height="7" rx="2"/>',
      ujian: '<circle cx="12" cy="13" r="7.5"/><path d="M12 9.5V13l2.5 2"/><path d="M9.5 3h5"/>',
      kemajuan: '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-8"/><path d="M21 20H3"/>',
      profil: '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c1.2-3.6 4-5.4 7.5-5.4s6.3 1.8 7.5 5.4"/>',
      api: '<path d="M12 3c1 3-2.5 4.8-2.5 7.2A2.6 2.6 0 0 0 12 13a2.6 2.6 0 0 0 2.5-2.6c0-1-.6-1.8-1.2-2.7 2.3 1 4.2 3.3 4.2 6.1A5.8 5.8 0 0 1 12 19.8 5.8 5.8 0 0 1 6.5 14c0-4 3.6-5.9 5.5-11Z"/>',
      centang: '<path d="M4.5 12.5 9.5 17.5 19.5 6.5"/>',
      silang: '<path d="M6 6l12 12M18 6 6 18"/>',
      tutup: '<path d="M6 6l12 12M18 6 6 18"/>',
      bendera: '<path d="M6 21V4"/><path d="M6 5h11l-2.5 3.5L17 12H6"/>',
      hati: '<path d="M12 20.5S4 15.5 4 9.9A4.4 4.4 0 0 1 12 7a4.4 4.4 0 0 1 8 2.9c0 5.6-8 10.6-8 10.6Z"/>',
      petunjuk: '<path d="M9.5 18h5"/><path d="M10.5 21h3"/><path d="M12 3a6 6 0 0 1 3.5 10.9c-.7.5-1 1-1 2.1h-5c0-1.1-.3-1.6-1-2.1A6 6 0 0 1 12 3Z"/>',
      jam: '<path d="M7 3h10"/><path d="M7 21h10"/><path d="M8 3c0 4 8 5 8 9s-8 5-8 9"/><path d="M16 3c0 4-8 5-8 9s8 5 8 9"/>',
      pedang: '<path d="M5 19 16.5 7.5"/><path d="M14 4l6 6-3.5 1L14 8.5z"/><path d="M4 14l6 6"/><path d="M7.5 20.5 3.5 16.5"/>',
      tongkat: '<path d="M6 20 15.5 10.5"/><path d="M17.5 3l.9 2.1L20.5 6l-2.1.9L17.5 9l-.9-2.1L14.5 6l2.1-.9z"/>',
      daun: '<path d="M5 19C5 10 11 4.5 20 4c.5 9-5 15-14 15Z"/><path d="M5 19c2-5 5.5-8.5 10-10.5"/>',
      ulang: '<path d="M20 12a8 8 0 1 1-2.3-5.6"/><path d="M20 3v4.5h-4.5"/>',
      bintang: '<path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8L3.5 9.7l5.9-.9z"/>',
      trofi: '<path d="M8 4h8v5a4 4 0 0 1-8 0Z"/><path d="M8 5H4.5a3.5 3.5 0 0 0 3.6 4.5"/><path d="M16 5h3.5a3.5 3.5 0 0 1-3.6 4.5"/><path d="M12 13v3"/><path d="M8.5 20h7l-.8-4H9.3z"/>',
      buku: '<path d="M5 4.5A1.5 1.5 0 0 1 6.5 3H19v15H6.7A1.7 1.7 0 0 0 5 19.7Z"/><path d="M5 18.5V4.5"/><path d="M19 18H6.7"/>',
      target: '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1" fill="currentColor"/>',
      kunci: '<rect x="5" y="10.5" width="14" height="9.5" rx="2"/><path d="M8.5 10.5V8a3.5 3.5 0 0 1 7 0v2.5"/>',
      keluar: '<path d="M14 4H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h7"/><path d="M10 12h10"/><path d="M17 8.5 20.5 12 17 15.5"/>',
      pensil: '<path d="M4 20l1-4L16.5 4.5a2.1 2.1 0 0 1 3 3L8 19z"/><path d="M14.5 6.5l3 3"/>',
      info: '<circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 7.8v.4"/>',
      panah: '<path d="M4 12h15"/><path d="M14 6l6 6-6 6"/>'
    };
    function ic(name, size, color) {
      size = size || 22;
      return '<svg class="ic" width="' + size + '" height="' + size + '" viewBox="0 0 24 24" fill="none" stroke="' + (color || "currentColor") + '" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (ICON_PATHS[name] || "") + "</svg>";
    }

    /* ================= AVATAR FLAT ================= */
    const AVATAR_BASE = [
      { kulit: "#F1C27D", rambut: "#26221F", gaya: "pendek" },
      { kulit: "#FFDFC4", rambut: "#7C4A21", gaya: "panjang" },
      { kulit: "#8D5524", rambut: "#17130F", gaya: "keriting" },
      { kulit: "#FFDBAC", rambut: "#0E7C7B", gaya: "hijab" },
      { kulit: "#E0AC69", rambut: "#3B2A20", gaya: "kacamata" },
      { kulit: "#FFDFC4", rambut: "#7C3AED", gaya: "kuncir" }
    ];
    const KELAS = [
      { id: "ksatria", nama: "Ksatria Array", ikon: "pedang", warna: "#F97316", latar: "#FFEDD5", desc: "Tangguh dan teratur, seperti elemen array yang rapi berurutan." },
      { id: "penyihir", nama: "Penyihir Pointer", ikon: "tongkat", warna: "#A855F7", latar: "#F3E8FF", desc: "Lihai menunjuk alamat memori dan menghubungkan node." },
      { id: "penjaga", nama: "Penjaga Tree", ikon: "daun", warna: "#0E7C7B", latar: "#E6F6F5", desc: "Tenang menjaga akar dan cabang sampai ke daun terakhir." }
    ];
    const WARNA_PAKAIAN = [
      { nama: "Oranye", hex: "#F97316" }, { nama: "Teal", hex: "#0E7C7B" },
      { nama: "Biru", hex: "#2563EB" }, { nama: "Ungu", hex: "#A855F7" },
      { nama: "Pink", hex: "#EC4899" }, { nama: "Hijau", hex: "#16A34A" }
    ];
    function avatarSVG(baseIdx, warna, kelasId, size) {
      const b = AVATAR_BASE[baseIdx] || AVATAR_BASE[0];
      size = size || 120;
      let rambut = "";
      if (b.gaya === "panjang") rambut = '<rect x="26" y="26" width="68" height="66" rx="26" fill="' + b.rambut + '"/>';
      if (b.gaya === "hijab") rambut = '<path d="M60 12c24 0 36 16 36 38 0 16-6 26-12 32H36C30 76 24 66 24 50c0-22 12-38 36-38Z" fill="' + b.rambut + '"/>';
      let atas = "";
      if (b.gaya === "pendek" || b.gaya === "kacamata") atas = '<path d="M32 52c0-20 12-32 28-32s28 12 28 32c0 3-2 4-4 2-4-8-6-14-10-16-10 4-24 4-32-2-3 4-4 10-6 16-1 3-4 3-4 0Z" fill="' + b.rambut + '"/>';
      if (b.gaya === "panjang") atas = '<path d="M30 54c-2-22 12-36 30-36s32 14 30 36c-1 4-5 4-7 0-3-8-5-13-9-16-9 5-25 5-34-1-3 4-5 9-6 15-1 5-4 6-4 2Z" fill="' + b.rambut + '"/>';
      if (b.gaya === "keriting") atas = '<g fill="' + b.rambut + '"><circle cx="38" cy="36" r="10"/><circle cx="52" cy="27" r="11"/><circle cx="68" cy="27" r="11"/><circle cx="82" cy="36" r="10"/><circle cx="31" cy="48" r="8"/><circle cx="89" cy="48" r="8"/></g>';
      if (b.gaya === "kuncir") atas = '<path d="M34 50c0-19 11-30 26-30s26 11 26 30c0 3-2 4-4 1-3-7-5-12-9-14-9 4-23 4-30-1-3 3-4 8-5 13-1 4-4 4-4 1Z" fill="' + b.rambut + '"/><circle cx="26" cy="62" r="9" fill="' + b.rambut + '"/><path d="M24 70c-2 10 1 18 6 24l6-4c-4-6-6-12-5-18Z" fill="' + b.rambut + '"/>';
      let ekstra = "";
      if (b.gaya === "kacamata") ekstra = '<g stroke="#2B2B2B" stroke-width="2.6" fill="none"><circle cx="48" cy="58" r="8"/><circle cx="73" cy="58" r="8"/><path d="M56 58h9"/></g>';
      let aksesoris = "";
      if (kelasId === "ksatria") aksesoris = '<g transform="rotate(24 100 92)"><rect x="96" y="58" width="7" height="34" rx="3" fill="#C7CEDA"/><rect x="90" y="90" width="19" height="6" rx="3" fill="#B45309"/><rect x="96.5" y="96" width="6" height="14" rx="3" fill="#92400E"/></g>';
      if (kelasId === "penyihir") aksesoris = '<rect x="97" y="66" width="5" height="40" rx="2.5" transform="rotate(18 100 86)" fill="#92400E"/><path d="M104 44l2.4 5.4 5.4 2.4-5.4 2.4L104 59.6l-2.4-5.4-5.4-2.4 5.4-2.4Z" fill="#FACC15"/>';
      if (kelasId === "penjaga") aksesoris = '<rect x="14" y="62" width="5" height="48" rx="2.5" transform="rotate(-14 16 86)" fill="#92400E"/><path d="M10 34c10-2 18 2 20 12-8 4-16 0-20-12Z" fill="#16A34A"/><path d="M12 44C16 38 22 34 28 32" stroke="#15803D" stroke-width="2" fill="none"/>';
      return '<svg width="' + size + '" height="' + size + '" viewBox="0 0 120 120" role="img" aria-label="Avatar karakter">'
        + rambut
        + '<path d="M18 120c2-22 18-34 42-34s40 12 42 34Z" fill="' + warna + '"/>'
        + '<rect x="50" y="76" width="20" height="16" rx="6" fill="' + b.kulit + '"/>'
        + '<circle cx="60" cy="56" r="27" fill="' + b.kulit + '"/>'
        + atas
        + '<circle cx="49" cy="57" r="3" fill="#2B2B2B"/><circle cx="71" cy="57" r="3" fill="#2B2B2B"/>'
        + '<path d="M52 69c3 3 13 3 16 0" stroke="#2B2B2B" stroke-width="2.6" fill="none" stroke-linecap="round"/>'
        + '<circle cx="40" cy="66" r="4" fill="#F9A8A8" opacity=".65"/><circle cx="80" cy="66" r="4" fill="#F9A8A8" opacity=".65"/>'
        + ekstra + aksesoris + "</svg>";
    }
    function ilustrasiAuth() {
      return '<svg viewBox="0 0 320 260" width="100%" role="img" aria-label="Ilustrasi mahasiswa dan karakter RPG belajar struktur data">'
        + '<circle cx="160" cy="118" r="98" fill="#FFE8D6"/>'
        + '<rect x="36" y="196" width="248" height="10" rx="5" fill="#FBD9B8"/>'
        + '<g><rect x="52" y="70" width="52" height="40" rx="8" fill="#38BDF8"/><rect x="62" y="80" width="32" height="6" rx="3" fill="#E0F2FE"/><rect x="62" y="92" width="22" height="6" rx="3" fill="#E0F2FE"/></g>'
        + '<g><rect x="216" y="52" width="52" height="40" rx="8" fill="#FACC15"/><path d="M228 82l10-14 8 8 8-10 8 16z" fill="#A16207"/></g>'
        + '<g stroke="#0E7C7B" stroke-width="4" fill="#14B8A6"><circle cx="86" cy="150" r="9"/><circle cx="128" cy="128" r="9"/><circle cx="128" cy="172" r="9"/></g><path d="M94 145l25-13M94 155l25 13" stroke="#0E7C7B" stroke-width="4"/>'
        + '<g transform="translate(150 58)">' + avatarSVG(1, "#F97316", "ksatria", 128) + "</g>"
        + '<g><path d="M238 150l3.5 7.7 7.7 3.5-7.7 3.5-3.5 7.7-3.5-7.7-7.7-3.5 7.7-3.5z" fill="#F97316"/></g>'
        + '<g><circle cx="60" cy="34" r="6" fill="#EC4899"/><circle cx="282" cy="120" r="5" fill="#2563EB"/></g>'
        + "</svg>";
    }

    /* ================= DATA TOPIK ================= */
    const { TOPIK, BANK } = window.catalog;
    const NAMA_TINGKAT = { 1: "Mudah", 2: "Sedang", 3: "Susah" };
    const XP_TINGKAT = { 1: 10, 2: 15, 3: 20 };
    function qid(topikId, idx) { return topikId + ":" + idx; }
    function soalDariQid(id) {
      const p = id.split(":"); const t = p[0], i = parseInt(p[1], 10);
      const b = BANK[t][i];
      return { qid: id, topik: t, tingkat: b[0], soal: b[1], pilihan: b[2], benar: b[3], penjelasan: b[4], petunjuk: b[5] };
    }

    /* ================= KEADAAN APLIKASI (sesi berjalan) ================= */
    
    const S = {
      akun: null,
      karakter: null, // {avatar, kelas, nama, warna}
      totalXP: 0,
      mastered: {},   // qid -> true
      due: {},        // qid -> true (soal untuk diulang)
      dijawab: 0, benarTotal: 0,
      sesiLatihan: 0, sesiUjian: 0,
      topikDicoba: {},
      badges: {},
      bankWaktu: 0,   // detik ekstra untuk ujian, dari skill Waktu Ekstra
      lastTopic: null,
      pernahLatihan: false
    };
    const INITIAL = JSON.stringify(S);
    const BADGES = [
      { id: "langkah-pertama", nama: "Langkah Pertama", ikon: "bintang", warna: "#F97316", latar: "#FFEDD5", syarat: "Selesaikan sesi latihan pertamamu" },
      { id: "penjelajah", nama: "Penjelajah Topik", ikon: "topik", warna: "#2563EB", latar: "#DBEAFE", syarat: "Coba latihan di 4 topik berbeda" },
      { id: "sempurna", nama: "Tanpa Cela", ikon: "target", warna: "#0E7C7B", latar: "#E6F6F5", syarat: "Selesaikan satu sesi latihan tanpa jawaban salah" },
      { id: "topik-tuntas", nama: "Topik Pertama Tuntas", ikon: "trofi", warna: "#CA8A04", latar: "#FEF9C3", syarat: "Kuasai semua soal di satu topik" },
      { id: "lulus-ujian", nama: "Lulus Ujian", ikon: "ujian", warna: "#A855F7", latar: "#F3E8FF", syarat: "Dapatkan nilai ujian minimal 70" },
      { id: "pengulangan-bersih", nama: "Bersih-Bersih", ikon: "ulang", warna: "#0284C7", latar: "#E0F2FE", syarat: "Selesaikan sesi pengulangan sampai tidak ada soal tersisa" },
      { id: "level-3", nama: "Naik Kelas", ikon: "api", warna: "#EA580C", latar: "#FFEDD5", syarat: "Capai level 3" },
      { id: "streak-7", nama: "7 Hari Beruntun", ikon: "api", warna: "#EF4444", latar: "#FEF2F2", syarat: "Belajar 7 hari berturut-turut" }
    ];
    function levelInfo(xp) {
      let lvl = 1, sisa = xp, perlu = 100;
      while (sisa >= perlu) { sisa -= perlu; lvl++; perlu += 50; }
      return { lvl: lvl, sisa: sisa, perlu: perlu };
    }
    function topikProgress(tid) {
      const total = BANK[tid].length;
      let m = 0;
      for (let i = 0; i < total; i++) if (S.mastered[qid(tid, i)]) m++;
      return { mastered: m, total: total, pct: Math.round(m / total * 100) };
    }
    function jumlahDue() { return Object.keys(S.due).length; }
    function duePerTopik(tid) { return Object.keys(S.due).filter(function (id) { return id.split(":")[0] === tid; }).length; }

    /* ================= UTILITAS UI ================= */
    const $ = function (id) { return document.getElementById(id); };
    function esc(s) { return String(s).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;"); }
    let toastTimer = null;
    function toast(teks) {
      const t = $("toast"); t.textContent = teks; t.classList.add("show");
      clearTimeout(toastTimer);
      toastTimer = setTimeout(function () { t.classList.remove("show"); }, 2600);
    }
    let dlgCb = null;
    function dialog(judul, teks, labelYa, cb) {
      $("dlg-judul").textContent = judul; $("dlg-teks").textContent = teks; $("dlg-ya").textContent = labelYa;
      $("overlay").classList.remove("hidden"); dlgCb = cb;
    }
    $("dlg-batal").addEventListener("click", function () { $("overlay").classList.add("hidden"); dlgCb = null; });
    $("dlg-ya").addEventListener("click", function () { $("overlay").classList.add("hidden"); const cb = dlgCb; dlgCb = null; if (cb) cb(); });
    function setLoading(btn, teksAsli, loading) {
      if (loading) { btn.disabled = true; btn.innerHTML = '<span class="spinner"></span> Memproses…'; }
      else { btn.disabled = false; btn.textContent = teksAsli; }
    }

    /* ================= NAVIGASI ================= */
    const NAV = [
      { id: "beranda", nama: "Beranda", ikon: "beranda" },
      { id: "topik", nama: "Topik", ikon: "topik" },
      { id: "ujian", nama: "Ujian", ikon: "ujian" },
      { id: "kemajuan", nama: "Kemajuan", ikon: "kemajuan" },
      { id: "profil", nama: "Profil", ikon: "profil" }
    ];
    let viewAktif = "beranda";
    function renderNav() {
      const html = NAV.map(function (n) {
        const aktif = (viewAktif === n.id) || (n.id === "profil" && viewAktif === "kemajuan") || (n.id === "kemajuan" && viewAktif === "profil");
        return '<button class="nav-item' + (aktif ? " active" : "") + '" data-nav="' + n.id + '">' + ic(n.ikon, 21) + "<span>" + n.nama + "</span></button>";
      }).join("");
      $("topnav-items").innerHTML = html;
      $("bottomnav").innerHTML = html;
      document.querySelectorAll("[data-nav]").forEach(function (b) {
        b.addEventListener("click", function () { pergi(b.getAttribute("data-nav")); });
      });
    }
    function tampilScreen(id) {
      ["screen-daftar", "screen-masuk", "screen-karakter", "shell"].forEach(function (s) { $(s).classList.toggle("hidden", s !== id); });
      window.scrollTo(0, 0);
    }
    function tampilView(v) {
      viewAktif = v;
      ["beranda", "topik", "latihan", "ujian", "hasil", "kemajuan"].forEach(function (x) {
        $("view-" + x).classList.toggle("hidden", x !== v);
      });
      renderNav();
      window.scrollTo(0, 0);
    }
    function pergi(tujuan) {
      if (sedangLatihan()) { konfirmasiKeluar(function () { akhiriSesiDiam(); bukaTujuan(tujuan); }); return; }
      if (sedangUjian()) { konfirmasiKeluarUjian(function () { akhiriUjianDiam(); bukaTujuan(tujuan); }); return; }
      bukaTujuan(tujuan);
    }
    function bukaTujuan(tujuan) {
      if (tujuan === "beranda") { tampilView("beranda"); renderBeranda(); }
      else if (tujuan === "topik") { tampilView("topik"); renderTopik(); }
      else if (tujuan === "ujian") { tampilView("ujian"); resetLayarUjian(); }
      else { tampilView("kemajuan"); renderKemajuan(); }
    }

    /* ================= LAYAR MASUK & DAFTAR ================= */
    $("illus-daftar").innerHTML = ilustrasiAuth();
    $("illus-masuk").innerHTML = ilustrasiAuth();
    function tampilFieldError(inputId, errId, pesan) {
      const inp = $(inputId), err = $(errId);
      if (pesan) { inp.classList.add("err"); err.innerHTML = ic("silang", 14, "#EF4444") + "<span>" + esc(pesan) + "</span>"; err.classList.remove("hidden"); }
      else { inp.classList.remove("err"); err.classList.add("hidden"); }
    }
    $("form-daftar").addEventListener("submit", function (e) {
      e.preventDefault();
      const nama = $("d-nama").value.trim(), email = $("d-email").value.trim().toLowerCase(), sandi = $("d-sandi").value;
      let ok = true;
      if (!nama) { tampilFieldError("d-nama", "err-d-nama", "Nama lengkap belum diisi."); ok = false; } else tampilFieldError("d-nama", "err-d-nama", null);
      if (!email) { tampilFieldError("d-email", "err-d-email", "Email belum diisi."); ok = false; }
      else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { tampilFieldError("d-email", "err-d-email", "Format email belum benar."); ok = false; }
      else tampilFieldError("d-email", "err-d-email", null);
      if (!sandi) { tampilFieldError("d-sandi", "err-d-sandi", "Kata sandi belum diisi."); ok = false; }
      else if (sandi.length < 6) { tampilFieldError("d-sandi", "err-d-sandi", "Kata sandi terlalu pendek, minimal 6 karakter."); ok = false; }
      else tampilFieldError("d-sandi", "err-d-sandi", null);
      if (!ok) return;
      const btn = $("btn-daftar"); setLoading(btn, "Daftar", true);
      api('register', {nama,email,sandi}).then(loadAccount).catch(e => tampilFieldError('d-email','err-d-email',e.message)).finally(()=>setLoading(btn,'Daftar',false));
    });
    $("ke-masuk").addEventListener("click", function () { tampilScreen("screen-masuk"); });
    $("ke-daftar").addEventListener("click", function () { tampilScreen("screen-daftar"); });
    $("lupa-sandi").addEventListener("click", function () {
      toast("Fitur atur ulang kata sandi belum tersedia di versi ini. Coba ingat lagi, atau daftar dengan email lain.");
    });
    $("form-masuk").addEventListener("submit", function (e) {
      e.preventDefault();
      const email = $("m-email").value.trim().toLowerCase(), sandi = $("m-sandi").value;
      const errBox = $("masuk-error");
      const btn = $("btn-masuk"); setLoading(btn, "Masuk", true);
      api('login', {email,sandi}).then(data=>{errBox.classList.add('hidden'); $('masuk-notice').classList.add('hidden'); loadAccount(data);}).catch(e=>{errBox.textContent=e.message;errBox.classList.remove('hidden');}).finally(()=>setLoading(btn,'Masuk',false));
    });
    function masukBeranda() {
      tampilScreen("shell");
      tampilView("beranda");
      $("beranda-skeleton").classList.remove("hidden");
      $("beranda-isi").classList.add("hidden");
      setTimeout(function () {
        $("beranda-skeleton").classList.add("hidden");
        $("beranda-isi").classList.remove("hidden");
        renderBeranda();
      }, 450);
    }

    /* ================= BUAT / UBAH KARAKTER ================= */
    const karState = { avatar: 0, kelas: null, warna: WARNA_PAKAIAN[0].hex, modeEdit: false };
    function bukaBuatKarakter(modeEdit) {
      karState.modeEdit = modeEdit;
      if (S.karakter) { karState.avatar = S.karakter.avatar; karState.kelas = S.karakter.kelas; karState.warna = S.karakter.warna; $("k-nama").value = S.karakter.nama; }
      else { karState.avatar = 0; karState.kelas = null; karState.warna = WARNA_PAKAIAN[0].hex; $("k-nama").value = ""; }
      $("karakter-judul").textContent = modeEdit ? "Ubah karakter" : "Buat karaktermu";
      $("karakter-sub").textContent = modeEdit
        ? "Ganti avatar, kelas, nama, atau warna pakaian karaktermu. Perubahan langsung terlihat di pratinjau."
        : "Karakter dibuat sekali saja di awal. Nanti dia yang naik level setiap kamu belajar. Nama dan gaya masih bisa diubah lagi di Profil.";
      $("btn-simpan-karakter").textContent = modeEdit ? "Simpan perubahan" : "Simpan dan mulai";
      $("btn-lewati-karakter").classList.toggle("hidden", modeEdit);
      tampilScreen("screen-karakter");
      renderPilihanKarakter();
    }
    function renderPilihanKarakter() {
      $("avatar-grid").innerHTML = AVATAR_BASE.map(function (b, i) {
        return '<button type="button" class="pick-card' + (karState.avatar === i ? " sel" : "") + '" data-avatar="' + i + '" aria-label="Pilihan avatar ' + (i + 1) + '">' + avatarSVG(i, karState.warna, karState.kelas, 74) + "</button>";
      }).join("");
      $("kelas-grid").innerHTML = KELAS.map(function (k) {
        return '<button type="button" class="class-card' + (karState.kelas === k.id ? " sel" : "") + '" data-kelas="' + k.id + '">'
          + '<span class="class-ic" style="background:' + k.latar + '; color:' + k.warna + ';">' + ic(k.ikon, 26) + "</span>"
          + "<h3>" + k.nama + "</h3><p>" + k.desc + "</p></button>";
      }).join("");
      $("warna-chips").innerHTML = WARNA_PAKAIAN.map(function (w) {
        return '<button type="button" class="chip' + (karState.warna === w.hex ? " sel" : "") + '" data-warna="' + w.hex + '"><span class="dot" style="background:' + w.hex + '"></span>' + w.nama + "</button>";
      }).join("");
      document.querySelectorAll("[data-avatar]").forEach(function (b) { b.addEventListener("click", function () { karState.avatar = parseInt(b.getAttribute("data-avatar"), 10); renderPilihanKarakter(); }); });
      document.querySelectorAll("[data-kelas]").forEach(function (b) { b.addEventListener("click", function () { karState.kelas = b.getAttribute("data-kelas"); renderPilihanKarakter(); }); });
      document.querySelectorAll("[data-warna]").forEach(function (b) { b.addEventListener("click", function () { karState.warna = b.getAttribute("data-warna"); renderPilihanKarakter(); }); });
      updatePreview();
    }
    function updatePreview() {
      $("preview-avatar").innerHTML = avatarSVG(karState.avatar, karState.warna, karState.kelas, 150);
      const nama = $("k-nama").value.trim();
      $("preview-nama").textContent = nama || "Karakter Kamu";
      const k = KELAS.find(function (x) { return x.id === karState.kelas; });
      const li = levelInfo(S.totalXP);
      $("preview-kelas").textContent = k ? (k.nama + " • Level " + li.lvl) : "Pilih kelas dulu yuk";
      $("k-counter").textContent = $("k-nama").value.length;
    }
    $("k-nama").addEventListener("input", updatePreview);
    async function simpanKarakter(karakter) {
      const lama = S.karakter; S.karakter = karakter;
      try { await saveState(); } catch(e) { S.karakter=lama; return; }
      if (karState.modeEdit) { tampilScreen("shell"); tampilView("kemajuan"); renderKemajuan(); toast("Karakter berhasil diubah."); }
      else { toast("Karakter " + karakter.nama + " siap bertualang!"); masukBeranda(); }
    }
    $("btn-simpan-karakter").addEventListener("click", function () {
      const nama = $("k-nama").value.trim();
      if (!nama) { tampilFieldError("k-nama", "err-k-nama", "Nama karakter belum diisi."); $("k-nama").focus(); return; }
      tampilFieldError("k-nama", "err-k-nama", null);
      if (!karState.kelas) { toast("Pilih kelas karakter dulu ya."); return; }
      simpanKarakter({ avatar: karState.avatar, kelas: karState.kelas, nama: nama, warna: karState.warna });
    });
    $("btn-lewati-karakter").addEventListener("click", function () {
      const namaAkun = S.akun ? S.akun.nama.split(" ")[0] : "Petualang";
      simpanKarakter({ avatar: 0, kelas: "ksatria", nama: namaAkun.slice(0,16), warna: WARNA_PAKAIAN[0].hex });
    });

    /* ================= BERANDA ================= */
    function namaKelas(id) { const k = KELAS.find(function (x) { return x.id === id; }); return k ? k.nama : ""; }
    function renderBeranda() {
      if (!S.karakter) return;
      const jam = new Date().getHours();
      const sapa = jam < 11 ? "Selamat pagi" : jam < 15 ? "Selamat siang" : jam < 19 ? "Selamat sore" : "Selamat malam";
      $("salam").textContent = sapa + ", " + esc(S.akun.nama.split(" ")[0]) + "!";
      const tgl = new Date().toLocaleDateString("id-ID", { weekday: "long", day: "numeric", month: "long", year: "numeric" });
      $("salam-tanggal").textContent = tgl;
      $("streak-chip").innerHTML = ic("api", 16, "#EA580C") + "<span>1 hari beruntun</span>";
      const li = levelInfo(S.totalXP);
      $("kartu-karakter").innerHTML =
        '<div class="avatar-box">' + avatarSVG(S.karakter.avatar, S.karakter.warna, S.karakter.kelas, 80) + "</div>"
        + '<div class="char-meta"><div class="char-name">' + esc(S.karakter.nama) + ' <span class="lvl-badge">Level ' + li.lvl + '</span></div>'
        + '<div class="char-class">' + namaKelas(S.karakter.kelas) + '</div>'
        + '<div class="xpbar"><div class="bar-track"><div class="bar-fill xp" style="width:' + Math.round(li.sisa / li.perlu * 100) + '%"></div></div>'
        + '<div class="bar-label"><span>' + li.sisa + " / " + li.perlu + ' XP</span><span>menuju Level ' + (li.lvl + 1) + "</span></div></div></div>";
      const due = jumlahDue();
      const kartuPengulangan = $("kartu-pengulangan");
      if (due > 0) {
        kartuPengulangan.classList.remove("hidden");
        $("pengulangan-ic").innerHTML = ic("ulang", 26, "#2563EB");
        $("pengulangan-judul").textContent = "Ada " + due + " soal untuk diulang";
        $("pengulangan-teks").textContent = "Soal yang pernah salah muncul lagi di sini. Jawab dengan benar supaya materinya benar-benar nempel.";
      } else kartuPengulangan.classList.add("hidden");
      const kartuLanjut = $("kartu-lanjut"), kartuMulai = $("kartu-mulai");
      if (!S.pernahLatihan) {
        kartuLanjut.classList.add("hidden"); kartuMulai.classList.remove("hidden");
        $("btn-mulai-array").classList.toggle("hidden", due > 0);
      } else {
        kartuMulai.classList.add("hidden"); kartuLanjut.classList.remove("hidden");
        const t = topikById(S.lastTopic), p = topikProgress(S.lastTopic);
        $("lanjut-nama").textContent = t.nama;
        $("lanjut-teks").textContent = "Kemajuan topik ini " + p.pct + "% (" + p.mastered + " dari " + p.total + " soal dikuasai).";
        $("btn-lanjutkan").textContent = p.pct >= 100 ? "Ulangi" : "Lanjutkan";
      }
    }
    $("kartu-karakter").addEventListener("click", function () { pergi("kemajuan"); });
    $("kartu-karakter").addEventListener("keydown", function (e) { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); pergi("kemajuan"); } });
    $("btn-ulangi-sekarang").addEventListener("click", function () { mulaiPengulangan(null); });
    $("btn-lanjutkan").addEventListener("click", function () { mulaiLatihan(S.lastTopic); });
    $("btn-mulai-array").addEventListener("click", function () { mulaiLatihan("array"); });
    $("sc-topik").addEventListener("click", function () { pergi("topik"); });
    $("sc-ujian").addEventListener("click", function () { pergi("ujian"); });
    $("sc-kemajuan").addEventListener("click", function () { pergi("kemajuan"); });
    $("sc-profil").addEventListener("click", function () { pergi("profil"); });
    document.querySelectorAll("[data-ic]").forEach(function (el) { el.innerHTML = ic(el.getAttribute("data-ic"), 24); });

    /* ================= PILIH TOPIK ================= */
    function renderTopik() {
      const tuntas = TOPIK.filter(function (t) { return topikProgress(t.id).pct >= 100; }).length;
      $("topik-ringkasan").textContent = tuntas + " dari 8 topik tuntas. Soal yang pernah salah ditandai untuk diulang.";
      $("topic-grid").innerHTML = TOPIK.map(function (t) {
        const p = topikProgress(t.id), due = duePerTopik(t.id);
        const status = p.pct >= 100
          ? '<span class="badge-tuntas">' + ic("centang", 13, "#713F12") + " Tuntas</span>"
          : (due > 0 ? '<span class="due-marker">' + ic("ulang", 13, "#2563EB") + " Ada soal diulang (" + due + ")</span>" : "");
        const label = p.pct >= 100 ? "Ulangi" : (p.mastered > 0 ? "Lanjutkan" : "Mulai");
        return '<div class="card topic-card">'
          + '<div class="topic-top"><span class="topic-ic" style="background:' + t.latar + '; color:' + t.warna + ';">' + ic(t.ikon, 27) + "</span>" + status + "</div>"
          + "<h3>" + t.nama + "</h3>"
          + '<p class="desc">' + t.desc + "</p>"
          + '<div><div class="bar-track"><div class="bar-fill topic" style="width:' + p.pct + '%"></div></div>'
          + '<div class="bar-label"><span>Kemajuan</span><span>' + p.pct + "%</span></div></div>"
          + '<button class="btn btn-topic" data-latihan="' + t.id + '">' + label + "</button></div>";
      }).join("");
      document.querySelectorAll("[data-latihan]").forEach(function (b) {
        b.addEventListener("click", function () { mulaiLatihan(b.getAttribute("data-latihan")); });
      });
    }

    /* ================= LATIHAN ADAPTIF ================= */
    let P = null; // sesi latihan/pengulangan berjalan
    function sedangLatihan() { return !!P && !P.selesai; }
    function mulaiLatihan(topikId) {
      const semua = BANK[topikId].map(function (_, i) { return qid(topikId, i); });
      const belum = semua.filter(function (id) { return !S.mastered[id]; });
      const sudah = semua.filter(function (id) { return S.mastered[id]; });
      const daftar = shuffle(belum).concat(shuffle(sudah)).slice(0, 5);
      P = buatSesi("latihan", topikId, daftar);
      tampilView("latihan");
      renderSoalLatihan();
    }
    function mulaiPengulangan(topikId) {
      let daftar = Object.keys(S.due);
      if (topikId) daftar = daftar.filter(function (id) { return id.split(":")[0] === topikId; });
      if (!daftar.length) { toast("Tidak ada soal yang perlu diulang saat ini."); return; }
      P = buatSesi("pengulangan", topikId, shuffle(daftar).slice(0, 8));
      tampilView("latihan");
      renderSoalLatihan();
    }
    function buatSesi(mode, topikId, daftar) {
      return {
        mode: mode, topikId: topikId, daftar: daftar, idx: 0, target: 2,
        benar: 0, xp: 0, salahIds: [], urutanPilihan: null,
        kunci: false, pilihanUser: null, nyawaDitawar: false, nyawaDipakaiSoalIni: false,
        skill: { petunjuk: 3, nyawa: 3, waktu: 2 }, selesai: false
      };
    }
    function shuffle(a) {
      const r = a.slice();
      for (let i = r.length - 1; i > 0; i--) { const j = Math.floor(Math.random() * (i + 1)); const tmp = r[i]; r[i] = r[j]; r[j] = tmp; }
      return r;
    }
    function pilihSoalBerikutnya() {
      // Ambil soal tersisa yang tingkatnya paling dekat dengan target adaptif.
      const sisa = P.daftar.slice(P.idx);
      let terbaik = sisa[0], skorTerbaik = 99;
      sisa.forEach(function (id) {
        const s = soalDariQid(id);
        const skor = Math.abs(s.tingkat - P.target) + (S.mastered[id] ? 0.5 : 0);
        if (skor < skorTerbaik) { skorTerbaik = skor; terbaik = id; }
      });
      const pos = P.daftar.indexOf(terbaik, P.idx);
      const tmp = P.daftar[P.idx]; P.daftar[P.idx] = terbaik; P.daftar[pos] = tmp;
    }
    function soalSekarang() { return soalDariQid(P.daftar[P.idx]); }
    function renderSoalLatihan() {
      pilihSoalBerikutnya();
      const s = soalSekarang();
      P.kunci = false; P.pilihanUser = null; P.nyawaDitawar = false; P.nyawaDipakaiSoalIni = false;
      P.urutanPilihan = shuffle(s.pilihan.map(function (_, i) { return i; }));
      const t = topikById(s.topik);
      $("lat-topik").textContent = P.mode === "pengulangan" ? "Latihan Pengulangan" : "Latihan • " + t.nama;
      $("lat-posisi").textContent = "Soal " + (P.idx + 1) + " dari " + P.daftar.length;
      $("lat-progress").style.width = Math.round(P.idx / P.daftar.length * 100) + "%";
      $("lat-keluar").innerHTML = ic("tutup", 20);
      const isUlang = !!S.due[s.qid] && P.mode === "latihan";
      let html = "";
      if (isUlang || P.mode === "pengulangan") html += '<span class="repeat-badge">' + ic("ulang", 13, "#2563EB") + " Soal ulangan</span>";
      html += '<div class="card question-card">'
        + '<div class="row-between" style="margin-bottom:10px;"><span class="diff-badge diff-' + s.tingkat + '">' + NAMA_TINGKAT[s.tingkat] + '</span>'
        + '<span class="hearts" id="lat-nyawa-view" title="Sisa skill Nyawa"></span></div>'
        + '<p class="question-text">' + s.soal + "</p>"
        + '<div class="options" id="lat-opsi">'
        + P.urutanPilihan.map(function (oi, pos) {
            return '<button class="opt" data-opt="' + oi + '"><span class="letter">' + "ABCD"[pos] + '</span><span>' + s.pilihan[oi] + '</span><span class="mark"></span></button>';
          }).join("")
        + "</div>"
        + '<div id="lat-hint"></div>'
        + '<div id="lat-feedback"></div>'
        + '<div class="skills-bar">'
        + '<button class="skill-btn" id="sk-petunjuk">' + ic("petunjuk", 20, "#CA8A04") + "Petunjuk<small>Sisa " + P.skill.petunjuk + "</small></button>"
        + '<button class="skill-btn" id="sk-waktu">' + ic("jam", 20, "#2563EB") + "Waktu Ekstra<small>Sisa " + P.skill.waktu + " • +1 mnt ujian</small></button>"
        + '<button class="skill-btn" id="sk-nyawa">' + ic("hati", 20, "#EF4444") + "Nyawa<small>Sisa " + P.skill.nyawa + "</small></button>"
        + "</div>"
        + '<div class="quiz-actions hidden" id="lat-actions"><button class="btn btn-primary" id="lat-next"></button></div>'
        + "</div>";
      $("lat-isi").innerHTML = html;
      renderNyawaView();
      document.querySelectorAll("#lat-opsi .opt").forEach(function (b) {
        b.addEventListener("click", function () { jawabLatihan(parseInt(b.getAttribute("data-opt"), 10)); });
      });
      $("sk-petunjuk").disabled = P.skill.petunjuk <= 0;
      $("sk-waktu").disabled = P.skill.waktu <= 0;
      $("sk-nyawa").disabled = true;
      $("sk-petunjuk").addEventListener("click", pakaiPetunjuk);
      $("sk-waktu").addEventListener("click", pakaiWaktuEkstra);
    }
    function renderNyawaView() {
      const el = $("lat-nyawa-view"); if (!el || !P) return;
      let h = "";
      for (let i = 0; i < 3; i++) h += ic("hati", 17, i < P.skill.nyawa ? "#EF4444" : "#E5E7EB");
      el.innerHTML = h;
    }
    function pakaiPetunjuk() {
      if (P.kunci || P.skill.petunjuk <= 0) return;
      P.skill.petunjuk--;
      const s = soalSekarang();
      $("lat-hint").innerHTML = '<div class="hint-box"><strong>Petunjuk:</strong> ' + esc(s.petunjuk) + "</div>";
      $("sk-petunjuk").disabled = true;
      $("sk-petunjuk").querySelector("small").textContent = "Sisa " + P.skill.petunjuk;
    }
    function pakaiWaktuEkstra() {
      if (P.skill.waktu <= 0) return;
      P.skill.waktu--; S.bankWaktu += 60; persist();
      $("sk-waktu").querySelector("small").textContent = "Sisa " + P.skill.waktu + " • +1 mnt ujian";
      $("sk-waktu").disabled = P.skill.waktu <= 0;
      toast("+1 menit tersimpan untuk ujian berikutnya. Total bank waktu: " + Math.round(S.bankWaktu / 60) + " menit.");
    }
    function pakaiNyawa() {
      if (P.skill.nyawa <= 0) return;
      P.skill.nyawa--; P.nyawaDipakaiSoalIni = true; P.nyawaDitawar = false; P.kunci = false;
      renderNyawaView();
      document.querySelectorAll("#lat-opsi .opt").forEach(function (b) {
        const oi = parseInt(b.getAttribute("data-opt"), 10);
        b.classList.remove("correct");
        b.querySelector(".mark").innerHTML = "";
        if (oi === P.pilihanUser) { b.classList.remove("wrong"); b.classList.add("dim"); b.disabled = true; }
        else { b.disabled = false; }
      });
      const skNyawaSmall = document.querySelector("#sk-nyawa small");
      if (skNyawaSmall) skNyawaSmall.textContent = "Sisa " + P.skill.nyawa;
      $("lat-feedback").innerHTML = '<div class="feedback" style="background:var(--yellow-soft); border:1.5px solid var(--yellow);"><div class="fb-head" style="color:#854D0E;">' + ic("hati", 17, "#CA8A04") + " Nyawa terpakai — kesempatan tambahan!</div>Pilihan yang tadi salah sudah ditutup. Pilih jawaban lain ya.</div>";
      $("lat-actions").classList.add("hidden");
      toast("Nyawa terpakai. Sisa nyawa: " + P.skill.nyawa);
    }
    function jawabLatihan(oi) {
      if (P.kunci) return;
      const s = soalSekarang();
      P.pilihanUser = oi; P.kunci = true;
      const benar = oi === s.benar;
      S.dijawab++;
      document.querySelectorAll("#lat-opsi .opt").forEach(function (b) {
        const v = parseInt(b.getAttribute("data-opt"), 10);
        b.disabled = true;
        if (v === s.benar) { b.classList.add("correct"); b.querySelector(".mark").innerHTML = ic("centang", 20, "#0E7C7B"); }
        else if (v === oi && !benar) { b.classList.add("wrong"); b.querySelector(".mark").innerHTML = ic("silang", 19, "#EF4444"); }
        else b.classList.add("dim");
      });
      let fb = "";
      if (benar) {
        P.benar++; S.benarTotal++;
        const xpDapat = P.nyawaDipakaiSoalIni ? Math.ceil(XP_TINGKAT[s.tingkat] / 2) : XP_TINGKAT[s.tingkat];
        P.xp += xpDapat;
        S.mastered[s.qid] = true; delete S.due[s.qid];
        P.target = Math.min(3, P.target + 1);
        fb = '<div class="feedback good"><div class="fb-head">' + ic("centang", 18, "#0E7C7B") + " Benar! Kerja bagus. " + '<span class="xp-pop">+' + xpDapat + " XP</span></div>" + esc(s.penjelasan) + "</div>";
      } else {
        if (!P.salahIds.includes(s.qid)) P.salahIds.push(s.qid);
        S.due[s.qid] = true;
        P.target = Math.max(1, P.target - 1);
        fb = '<div class="feedback bad"><div class="fb-head">' + ic("silang", 18, "#B91C1C") + " Belum tepat. Jawaban yang benar sudah ditandai hijau.</div>" + esc(s.penjelasan)
          + '<br><span class="due-note">' + ic("ulang", 13, "#2563EB") + " Soal ini akan diulang lagi nanti</span></div>";
        if (P.skill.nyawa > 0 && !P.nyawaDipakaiSoalIni) {
          P.nyawaDitawar = true;
          fb += '<button class="btn btn-secondary" id="btn-nyawa" style="width:100%; margin-top:12px;">' + ic("hati", 17, "#EF4444") + " Pakai 1 Nyawa untuk mencoba lagi</button>";
        }
      }
      $("lat-feedback").innerHTML = fb;
      if (P.nyawaDitawar) { const bn = $("btn-nyawa"); if (bn) bn.addEventListener("click", pakaiNyawa); }
      const terakhir = P.idx >= P.daftar.length - 1;
      $("lat-next").textContent = terakhir ? "Selesai" : "Soal berikutnya";
      $("lat-actions").classList.remove("hidden");
      $("lat-next").addEventListener("click", lanjutLatihan);
      $("sk-petunjuk").disabled = true; persist();
    }
    function lanjutLatihan() {
      P.idx++;
      if (P.idx >= P.daftar.length) { selesaikanLatihan(); return; }
      renderSoalLatihan();
    }
    function selesaikanLatihan() {
      P.selesai = true;
      S.totalXP += P.xp;
      if (P.mode === "latihan") {
        S.sesiLatihan++; S.pernahLatihan = true; S.lastTopic = P.topikId;
        S.topikDicoba[P.topikId] = true;
      }
      const badgeBaru = cekBadge({
        sesiSempurna: P.mode === "latihan" && P.salahIds.length === 0 && P.daftar.length > 0,
        pengulanganBersih: P.mode === "pengulangan" && jumlahDue() === 0
      });
      tampilHasil({
        mode: P.mode, judul: P.mode === "pengulangan" ? "Pengulangan selesai!" : "Selesai!",
        benar: P.benar, total: P.daftar.length, xp: P.xp, badgeBaru: badgeBaru,
        salahIds: P.salahIds.filter(function (id) { return !!S.due[id]; })
      });
      P = null;
    }
    function akhiriSesiDiam() { if (P) { P.selesai = true; P = null; } }
    function konfirmasiKeluar(cb) {
      dialog("Keluar dari latihan?", "Sesi ini belum selesai. Kalau keluar sekarang, jawaban yang sudah diberikan tetap tercatat, tetapi XP sesi ini hilang.", "Ya, keluar", cb);
    }
    $("lat-keluar").addEventListener("click", function () {
      if (sedangLatihan()) konfirmasiKeluar(function () { akhiriSesiDiam(); bukaTujuan("beranda"); });
    });

    /* ================= UJIAN BERWAKTU ================= */
    let U = null, timerId = null;
    function sedangUjian() { return !!U && !U.selesai; }
    function resetLayarUjian() {
      $("ujian-mulai").classList.remove("hidden");
      $("ujian-jalan").classList.add("hidden");
      const bankMenit = Math.round(S.bankWaktu / 60);
      $("ujian-info").innerHTML =
        '<div class="row-between"><span style="font-weight:600;">Jumlah soal</span><strong>10 soal dari semua topik</strong></div>'
        + '<div class="row-between"><span style="font-weight:600;">Durasi</span><strong>10 menit' + (bankMenit > 0 ? " + " + bankMenit + " menit bank waktu" : "") + "</strong></div>"
        + '<div class="row-between"><span style="font-weight:600;">Nilai lulus</span><strong>70</strong></div>'
        + '<div class="row-between"><span style="font-weight:600;">XP</span><strong>10 XP per jawaban benar</strong></div>';
    }
    $("btn-mulai-ujian").addEventListener("click", function () {
      const semuaIds = [];
      TOPIK.forEach(function (t) { BANK[t.id].forEach(function (_, i) { semuaIds.push(qid(t.id, i)); }); });
      const daftar = shuffle(semuaIds).slice(0, 10);
      const durasi = 600 + S.bankWaktu; S.bankWaktu = 0; persist();
      U = { daftar: daftar, idx: 0, jawaban: {}, tandai: {}, sisa: durasi, deadline: Date.now()+durasi*1000, selesai: false };
      $("ujian-mulai").classList.add("hidden");
      $("ujian-jalan").classList.remove("hidden");
      renderSoalUjian(); updateTimer();
      clearInterval(timerId);
      timerId = setInterval(tickTimer, 1000);
    });
    function tickTimer() {
      if (!U || U.selesai) { clearInterval(timerId); return; }
      U.sisa = Math.max(0,Math.ceil((U.deadline-Date.now())/1000));
      if (U.sisa <= 0) { U.sisa = 0; updateTimer(); kumpulkanUjian(true); return; }
      updateTimer();
    }
    function updateTimer() {
      if (!U) return;
      const m = Math.floor(U.sisa / 60), d = U.sisa % 60;
      const el = $("uji-timer");
      el.innerHTML = ic("ujian", 17) + "<span>" + String(m).padStart(2, "0") + ":" + String(d).padStart(2, "0") + "</span>";
      el.classList.toggle("warn", U.sisa < 300 && U.sisa >= 60);
      el.classList.toggle("danger", U.sisa < 60);
      const note = $("uji-waktu-note");
      if (U.sisa < 60) { note.textContent = "Waktu hampir habis — kurang dari 1 menit lagi."; note.style.color = "#B91C1C"; note.classList.remove("hidden"); }
      else if (U.sisa < 300) { note.textContent = "Sisa waktu di bawah 5 menit. Periksa lagi soal yang belum dijawab."; note.style.color = "#9A3412"; note.classList.remove("hidden"); }
      else note.classList.add("hidden");
    }
    function renderSoalUjian() {
      const s = soalDariQid(U.daftar[U.idx]);
      $("uji-posisi").textContent = "Soal " + (U.idx + 1) + " dari " + U.daftar.length + " • Topik: " + topikById(s.topik).nama;
      $("uji-nav").innerHTML = U.daftar.map(function (id, i) {
        const cls = [];
        if (U.jawaban[id] !== undefined) cls.push("answered");
        if (U.tandai[id]) cls.push("flagged");
        if (i === U.idx) cls.push("current");
        return '<button class="' + cls.join(" ") + '" data-nav-soal="' + i + '" aria-label="Soal ' + (i + 1) + '">' + (i + 1) + '<span class="flagdot"></span></button>';
      }).join("");
      document.querySelectorAll("[data-nav-soal]").forEach(function (b) {
        b.addEventListener("click", function () { U.idx = parseInt(b.getAttribute("data-nav-soal"), 10); renderSoalUjian(); });
      });
      const pilihanTersimpan = U.jawaban[s.qid];
      $("uji-isi").innerHTML =
        '<div class="card question-card"><p class="question-text">' + s.soal + "</p>"
        + '<div class="options" id="uji-opsi">'
        + s.pilihan.map(function (p, i) {
            return '<button class="opt' + (pilihanTersimpan === i ? " selected" : "") + '" data-uopt="' + i + '"><span class="letter">' + "ABCD"[i] + '</span><span>' + p + "</span></button>";
          }).join("")
        + "</div>"
        + '<button class="flag-toggle' + (U.tandai[s.qid] ? " on" : "") + '" id="uji-flag">' + ic("bendera", 17, U.tandai[s.qid] ? "#CA8A04" : "#6B7280") + (U.tandai[s.qid] ? " Ditandai — akan dicek lagi" : " Tandai dulu") + "</button>"
        + "</div>";
      document.querySelectorAll("[data-uopt]").forEach(function (b) {
        b.addEventListener("click", function () {
          U.jawaban[s.qid] = parseInt(b.getAttribute("data-uopt"), 10);
          renderSoalUjian();
        });
      });
      $("uji-flag").addEventListener("click", function () { U.tandai[s.qid] = !U.tandai[s.qid]; renderSoalUjian(); });
      $("uji-sebelumnya").disabled = U.idx === 0;
      $("uji-berikutnya").disabled = U.idx === U.daftar.length - 1;
    }
    $("uji-sebelumnya").addEventListener("click", function () { if (U.idx > 0) { U.idx--; renderSoalUjian(); } });
    $("uji-berikutnya").addEventListener("click", function () { if (U.idx < U.daftar.length - 1) { U.idx++; renderSoalUjian(); } });
    $("uji-kumpulkan").addEventListener("click", function () {
      const belum = U.daftar.filter(function (id) { return U.jawaban[id] === undefined; }).length;
      dialog("Kumpulkan ujian?", belum > 0
        ? "Masih ada " + belum + " soal yang belum dijawab. Soal kosong dihitung salah. Yakin mau mengumpulkan sekarang?"
        : "Semua soal sudah dijawab. Kumpulkan sekarang dan lihat hasilnya?",
        "Kumpulkan", function () { kumpulkanUjian(false); });
    });
    function kumpulkanUjian(karenaWaktuHabis) {
      if (!U || U.selesai) return;
      U.selesai = true; clearInterval(timerId);
      let benar = 0; const salahIds = [];
      U.daftar.forEach(function (id) {
        const s = soalDariQid(id); S.dijawab++;
        if (U.jawaban[id] === s.benar) { benar++; S.benarTotal++; S.mastered[id] = true; delete S.due[id]; }
        else { salahIds.push(id); S.due[id] = true; }
      });
      const xp = benar * 10;
      S.totalXP += xp; S.sesiUjian++;
      const nilai = Math.round(benar / U.daftar.length * 100);
      const badgeBaru = cekBadge({ lulusUjian: nilai >= 70 });
      tampilHasil({ mode: "ujian", judul: "Hasil ujian", benar: benar, total: U.daftar.length, xp: xp, nilai: nilai, badgeBaru: badgeBaru, salahIds: salahIds, waktuHabis: karenaWaktuHabis });
      U = null;
    }
    function akhiriUjianDiam() { if (U) { U.selesai = true; clearInterval(timerId); U = null; } }
    function konfirmasiKeluarUjian(cb) {
      dialog("Keluar dari ujian?", "Ujian sedang berjalan. Kalau keluar sekarang, ujian dibatalkan dan jawaban tidak dinilai.", "Ya, keluar", cb);
    }
    $("uji-keluar").addEventListener("click", function () {
      if (sedangUjian()) konfirmasiKeluarUjian(function () { akhiriUjianDiam(); resetLayarUjian(); bukaTujuan("beranda"); });
    });

    /* ================= HASIL & BADGE ================= */
    function cekBadge(konteks) {
      const baru = [];
      function beri(id, syarat) {
        if (syarat && !S.badges[id]) { S.badges[id] = true; baru.push(id); }
      }
      beri("langkah-pertama", S.pernahLatihan || konteks.sesiSempurna !== undefined && S.sesiLatihan > 0);
      beri("penjelajah", Object.keys(S.topikDicoba).length >= 4);
      beri("sempurna", !!konteks.sesiSempurna);
      beri("topik-tuntas", TOPIK.some(function (t) { return topikProgress(t.id).pct >= 100; }));
      beri("lulus-ujian", !!konteks.lulusUjian);
      beri("pengulangan-bersih", !!konteks.pengulanganBersih);
      beri("level-3", levelInfo(S.totalXP).lvl >= 3);
      return baru;
    }
    function tampilHasil(h) {
      persist();
      tampilView("hasil");
      const li = levelInfo(S.totalXP);
      const xpSebelum = S.totalXP - h.xp;
      const lvlSebelum = levelInfo(Math.max(0, xpSebelum)).lvl;
      const naikLevel = li.lvl > lvlSebelum;
      const persen = h.total ? Math.round(h.benar / h.total * 100) : 0;
      let pesan;
      if (h.mode === "ujian") pesan = h.nilai >= 70 ? "Kamu lulus ujian ini. Pertahankan!" : "Belum lulus kali ini — tidak apa-apa. Latih lagi topik yang masih salah di bawah, lalu coba lagi.";
      else if (persen >= 80) pesan = "Pemahamanmu kuat di sesi ini. Lanjut ke topik berikutnya?";
      else if (persen >= 50) pesan = "Sudah lumayan. Soal yang masih salah sudah ditandai untuk diulang nanti.";
      else pesan = "Tidak apa-apa, ini bagian dari proses belajar. Baca lagi penjelasannya lewat latihan pengulangan, pelan-pelan pasti bisa.";
      let html = '<div class="card result-hero"><h1>' + esc(h.judul) + "</h1>";
      if (h.waktuHabis) html += '<p style="color:#B91C1C; font-weight:600; margin-top:6px;">Waktu habis — jawabanmu terkumpul otomatis.</p>';
      if (h.mode === "ujian") html += '<div class="score-big">' + h.nilai + '</div><p class="score-sub">Nilai ujian • ' + h.benar + " dari " + h.total + " soal benar</p>";
      else html += '<div class="score-big">' + h.benar + " / " + h.total + '</div><p class="score-sub">Soal dijawab benar</p>';
      html += '<p style="color:var(--gray); margin-top:10px;">' + pesan + "</p></div>";
      html += '<div class="card" style="margin-top:16px;"><div class="row-between"><h3 style="font-size:16.5px;">XP didapat</h3><span class="xp-pop">+' + h.xp + ' XP</span></div>'
        + '<div class="xpbar"><div class="bar-track"><div class="bar-fill xp" style="width:' + Math.round(li.sisa / li.perlu * 100) + '%"></div></div>'
        + '<div class="bar-label"><span>Level ' + li.lvl + " • " + li.sisa + " / " + li.perlu + ' XP</span><span>' + (naikLevel ? "Baru naik level!" : "Kurang " + (li.perlu - li.sisa) + " XP lagi ke Level " + (li.lvl + 1)) + "</span></div></div></div>";
      if (naikLevel) {
        html += '<div class="levelup-block" style="margin-top:16px;"><div class="big-badge">' + ic("bintang", 42, "#713F12") + "</div>"
          + '<h2 style="font-size:21px;">Naik ke Level ' + li.lvl + "!</h2>"
          + '<div style="display:flex; justify-content:center; margin-top:6px;">' + avatarSVG(S.karakter.avatar, S.karakter.warna, S.karakter.kelas, 110) + "</div>"
          + '<p style="color:#854D0E; font-weight:600;">' + esc(S.karakter.nama) + " makin kuat. Teruskan!</p></div>";
      }
      h.badgeBaru.forEach(function (bid) {
        const b = BADGES.find(function (x) { return x.id === bid; });
        if (!b) return;
        html += '<div class="card" style="margin-top:16px; border:2px solid var(--yellow);"><div class="row-between"><div style="display:flex; gap:13px; align-items:center;"><span class="class-ic" style="background:' + b.latar + '; color:' + b.warna + '; width:52px; height:52px; border-radius:50%;">' + ic(b.ikon, 26) + '</span><div><p style="font-size:12.5px; font-weight:800; color:#854D0E;">BADGE BARU</p><h3 style="font-size:16.5px;">' + b.nama + '</h3><p style="color:var(--gray); font-size:13.5px;">' + b.syarat + "</p></div></div></div></div>";
      });
      if (h.salahIds.length) {
        const perTopik = {};
        h.salahIds.forEach(function (id) { const t = id.split(":")[0]; perTopik[t] = (perTopik[t] || 0) + 1; });
        html += '<div class="card" style="margin-top:16px;"><h3 style="font-size:16.5px; margin-bottom:4px;">Masih perlu dilatih</h3><p style="color:var(--gray); font-size:14px;">Soal-soal ini sudah masuk daftar pengulanganmu.</p>'
          + Object.keys(perTopik).map(function (tid) {
              const t = topikById(tid);
              return '<div class="wrong-item"><div><div class="t">' + t.nama + '</div><div class="s">' + perTopik[tid] + ' soal masih salah</div></div><button class="btn btn-secondary btn-small" data-latih-lagi="' + tid + '">Latihan lagi</button></div>';
            }).join("") + "</div>";
      }
      html += '<div style="margin-top:18px; display:grid; gap:10px;"><button class="btn btn-primary" id="hasil-beranda">Kembali ke beranda</button>'
        + '<button class="btn btn-secondary" id="hasil-topik" style="width:100%;">Pilih topik lain</button></div>';
      $("hasil-isi").innerHTML = html;
      $("hasil-beranda").addEventListener("click", function () { bukaTujuan("beranda"); });
      $("hasil-topik").addEventListener("click", function () { bukaTujuan("topik"); });
      document.querySelectorAll("[data-latih-lagi]").forEach(function (b) {
        b.addEventListener("click", function () { mulaiLatihan(b.getAttribute("data-latih-lagi")); });
      });
    }

    /* ================= KEMAJUAN & PROFIL ================= */
    function renderKemajuan() {
      const li = levelInfo(S.totalXP);
      const akurasi = S.dijawab ? Math.round(S.benarTotal / S.dijawab * 100) : 0;
      const adaAktivitas = S.dijawab > 0;
      let html = "";
      html += '<div class="card profile-card"><div class="avatar-box" style="width:84px; height:84px; border-radius:22px; background:var(--bg-soft); display:flex; align-items:flex-end; justify-content:center; overflow:hidden;">'
        + avatarSVG(S.karakter.avatar, S.karakter.warna, S.karakter.kelas, 80) + '</div>'
        + '<div style="flex:1; min-width:200px;"><div class="char-name">' + esc(S.karakter.nama) + ' <span class="lvl-badge">Level ' + li.lvl + '</span></div>'
        + '<div class="char-class">' + namaKelas(S.karakter.kelas) + " • " + esc(S.akun.nama) + "</div>"
        + '<div style="margin-top:6px; display:flex; gap:8px; flex-wrap:wrap;"><span class="streak-chip">' + ic("api", 15, "#EA580C") + " 1 hari beruntun</span>"
        + '<span class="streak-chip" style="background:var(--orange-soft);">' + ic("bintang", 15, "#EA580C") + " Total " + S.totalXP + " XP</span></div></div>"
        + '<button class="btn btn-secondary btn-auto" id="btn-ubah-karakter">' + ic("pensil", 16, "#0E7C7B") + " Ubah karakter</button></div>";
      if (!adaAktivitas) {
        html += '<div class="card empty-state" style="margin-top:16px;">' + ic("buku", 40, "#F97316")
          + '<h3 style="font-size:17px;">Belum ada aktivitas belajar</h3><p>Grafik kemajuanmu akan muncul di sini setelah latihan pertama. Mulai dari topik Array, yuk.</p>'
          + '<button class="btn btn-primary btn-auto" id="kosong-mulai">Mulai Latihan</button></div>';
      } else {
        html += '<div class="card" style="margin-top:16px;"><h3 style="font-size:16.5px; margin-bottom:6px;">Kemajuan per topik</h3><p style="color:var(--gray); font-size:13.5px; margin-bottom:6px;">Diurutkan dari yang paling perlu dilatih. Ketuk barisnya untuk langsung latihan.</p>'
          + TOPIK.slice().sort(function (a, b) { return topikProgress(a.id).pct - topikProgress(b.id).pct; }).map(function (t) {
              const p = topikProgress(t.id);
              return '<button class="prog-row" data-prog="' + t.id + '"><span class="pr-head"><span class="pr-name"><span style="width:10px; height:10px; border-radius:50%; background:' + t.warna + '; display:inline-block;"></span>' + t.nama + '</span><span class="pr-pct">' + p.mastered + "/" + p.total + " soal • " + p.pct + '%</span></span>'
                + '<span class="bar-track" style="display:block;"><span class="bar-fill topic" style="display:block; width:' + p.pct + '%"></span></span></button>';
            }).join("") + "</div>";
        html += '<div class="stat-grid" style="margin-top:16px;">'
          + '<div class="card stat-box"><div class="num">' + S.dijawab + '</div><div class="lbl">Soal dijawab</div></div>'
          + '<div class="card stat-box"><div class="num">' + akurasi + '%</div><div class="lbl">Ketepatan jawaban</div></div>'
          + '<div class="card stat-box"><div class="num">' + S.sesiLatihan + '</div><div class="lbl">Sesi latihan</div></div>'
          + '<div class="card stat-box"><div class="num">' + S.sesiUjian + '</div><div class="lbl">Sesi ujian</div></div></div>';
      }
      const due = jumlahDue();
      html += '<div class="card" style="margin-top:16px;"><h3 style="font-size:16.5px; margin-bottom:6px;">Soal untuk diulang</h3>';
      if (due === 0) html += '<p style="color:var(--gray); font-size:14.5px;">Tidak ada soal yang perlu diulang hari ini. Kerja bagus!</p>';
      else {
        html += '<p style="color:var(--gray); font-size:14px; margin-bottom:6px;">' + due + ' soal menunggu. Mengulang soal yang pernah salah membuat materi lebih nempel.</p>'
          + TOPIK.filter(function (t) { return duePerTopik(t.id) > 0; }).map(function (t) {
              return '<div class="wrong-item"><div><div class="t">' + t.nama + '</div><div class="s">' + duePerTopik(t.id) + ' soal untuk diulang</div></div><button class="btn btn-secondary btn-small" data-ulang-topik="' + t.id + '">Latihan pengulangan</button></div>';
            }).join("");
      }
      html += "</div>";
      html += '<div class="card" style="margin-top:16px;"><h3 style="font-size:16.5px; margin-bottom:14px;">Kumpulan badge</h3><div class="badge-grid">'
        + BADGES.map(function (b) {
            const punya = !!S.badges[b.id];
            return '<div class="badge-item' + (punya ? "" : " locked") + '"><div class="b-ic" style="background:' + b.latar + '; color:' + b.warna + ';">' + ic(b.ikon, 27) + '</div><div class="b-name">' + b.nama + '</div><div class="b-req">' + (punya ? "Sudah didapat" : b.syarat) + "</div></div>";
          }).join("") + "</div></div>";
      html += '<div class="two-col" style="margin-top:16px;"><div class="card"><h3 style="font-size:16.5px; margin-bottom:6px;">Pengaturan akun</h3>'
        + '<div class="settings-row"><div><div class="t">Nama pengguna</div><div class="s" id="set-nama-teks">' + esc(S.akun.nama) + '</div></div><button class="btn btn-ghost btn-small" id="set-ubah-nama">Ubah</button></div>'
        + '<div id="set-nama-form" class="hidden" style="padding:10px 0;"><div class="field" style="margin-bottom:10px;"><label for="set-nama-input">Nama baru</label><input id="set-nama-input" type="text" value="' + esc(S.akun.nama) + '"></div><button class="btn btn-primary" id="set-simpan-nama">Simpan nama</button></div>'
        + '<div class="settings-row"><div><div class="t">Kata sandi</div><div class="s">Ganti kata sandi akunmu</div></div><button class="btn btn-ghost btn-small" id="set-ubah-sandi">Ubah</button></div>'
        + '<div id="set-sandi-form" class="hidden" style="padding:10px 0;"><div class="field"><label for="set-sandi-lama">Kata sandi lama</label><input id="set-sandi-lama" type="password"></div><div class="field"><label for="set-sandi-baru">Kata sandi baru</label><input id="set-sandi-baru" type="password"><p class="hint-text">Minimal 6 karakter.</p><p class="err-text hidden" id="err-set-sandi"></p></div><button class="btn btn-primary" id="set-simpan-sandi">Simpan kata sandi</button></div>'
        + '<div class="settings-row"><div><div class="t">Keluar</div><div class="s">Akhiri sesi di perangkat ini</div></div><button class="btn btn-danger-ghost btn-small" id="set-keluar">' + ic("keluar", 16, "#EF4444") + " Keluar</button></div></div>"
        + '<div class="card"><h3 style="font-size:16.5px; margin-bottom:6px;">Uji usabilitas</h3>'
        + '<p style="color:var(--gray); font-size:14.5px; margin-bottom:14px;">Sudah mencoba aplikasinya? Isi kuesioner evaluasi untuk membantu perbaikan aplikasi ini.</p>'
        + '<a class="btn btn-secondary" style="width:100%;" href="https://docs.google.com/forms/d/e/1FAIpQLSdBT_Q6cGwFVUIUJ9em7YWFb5B6ziBW_ranBq4xMCX3qoYqRg/viewform?usp=dialog" target="_blank" rel="noopener">Isi Kuesioner Uji Usabilitas</a></div></div>';
      $("kemajuan-isi").innerHTML = html;
      $("btn-ubah-karakter").addEventListener("click", function () { bukaBuatKarakter(true); });
      const kosongMulai = $("kosong-mulai");
      if (kosongMulai) kosongMulai.addEventListener("click", function () { mulaiLatihan("array"); });
      document.querySelectorAll("[data-prog]").forEach(function (b) { b.addEventListener("click", function () { mulaiLatihan(b.getAttribute("data-prog")); }); });
      document.querySelectorAll("[data-ulang-topik]").forEach(function (b) { b.addEventListener("click", function () { mulaiPengulangan(b.getAttribute("data-ulang-topik")); }); });
      $("set-ubah-nama").addEventListener("click", function () { $("set-nama-form").classList.toggle("hidden"); });
      $("set-simpan-nama").addEventListener("click", async function () {
        const v = $("set-nama-input").value.trim();
        if (!v) { toast("Nama tidak boleh kosong."); return; }
        try { await api("name", {nama:v}); } catch(e){toast(e.message);return;}
        S.akun.nama = v; $("set-nama-teks").textContent = v; $("set-nama-form").classList.add("hidden");
        toast("Nama pengguna berhasil diubah.");
      });
      $("set-ubah-sandi").addEventListener("click", function () { $("set-sandi-form").classList.toggle("hidden"); });
      $("set-simpan-sandi").addEventListener("click", async function () {
        const lama = $("set-sandi-lama").value, baru = $("set-sandi-baru").value;
        if (baru.length < 6) { tampilFieldError("set-sandi-baru", "err-set-sandi", "Kata sandi baru minimal 6 karakter."); return; }
        tampilFieldError("set-sandi-baru", "err-set-sandi", null);
        try { await api("password", {lama,baru}); } catch(e){tampilFieldError("set-sandi-baru","err-set-sandi",e.message);return;}
        $("set-sandi-form").classList.add("hidden");
        $("set-sandi-lama").value = ""; $("set-sandi-baru").value = "";
        toast("Kata sandi berhasil diubah.");
      });
      $("set-keluar").addEventListener("click", function () {
        dialog("Keluar dari akun?", "Kamu perlu masuk lagi untuk melanjutkan belajar. Kemajuan yang berhasil disimpan tetap tersedia setelah masuk kembali.", "Keluar", async function () {
          try { await saveState(); await api("logout",{}); } catch(e){toast(e.message);return;}
          Object.assign(S,JSON.parse(INITIAL));
          $("m-email").value = ""; $("m-sandi").value = "";
          const n = $("masuk-notice");
          n.innerHTML = ic("info", 16, "#1E40AF") + "<span>Sesi berakhir. Silakan masuk lagi untuk melanjutkan.</span>";
          n.classList.remove("hidden");
          tampilScreen("screen-masuk");
        });
      });
    }

    let pending = Promise.resolve();
    async function api(action, body) {
      const response = await fetch('/rpg/'+action, {method:body===undefined?'GET':'POST',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content}, ...(body===undefined?{}:{body:JSON.stringify(body)})});
      const data=await response.json().catch(()=>({message:'Respons server tidak valid.'}));
      if(!response.ok) throw new Error(data.message || 'Gagal menghubungi server.');
      if(data.csrf) document.querySelector('meta[name=csrf-token]').content=data.csrf;
      return data;
    }
    function loadAccount(data){Object.assign(S,JSON.parse(INITIAL),data.state||{}, {akun:data.akun}); for(const k of ['mastered','due','topikDicoba','badges']) S[k]=Object.assign({},S[k]); if(S.karakter)masukBeranda();else bukaBuatKarakter(false);}
    function saveState(){const {akun,...state}=S; const snapshot=JSON.parse(JSON.stringify(state)); const task=pending.catch(()=>{}).then(()=>api('state',{state:snapshot})); pending=task; return task.catch(e=>{toast('Data belum tersimpan: '+e.message);throw e;});}
    function persist(){saveState().catch(()=>{});}
    /* ================= MULAI ================= */
    renderNav();
    tampilScreen("screen-daftar");
    api("me").then(data=>{if(data.akun)loadAccount(data);}).catch(e=>toast(e.message));
    