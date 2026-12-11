<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light">
    <title><?php echo e($judul ?? 'Kuis Adaptif RPG'); ?> — Kuis Adaptif RPG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #FFF1E6;
            --bg-soft: #FFE8D6;
            --card: #FFFFFF;
            --ink: #2B2B2B;
            --gray: #6B7280;
            --gray-soft: #9CA3AF;
            --line: #F3DFC9;
            --orange: #F97316;
            --orange-dark: #EA580C;
            --orange-soft: #FFF3E4;
            --teal: #0E7C7B;
            --teal-bright: #14B8A6;
            --teal-soft: #E6F6F5;
            --blue: #2563EB;
            --blue-soft: #EFF6FF;
            --sky: #38BDF8;
            --yellow: #FACC15;
            --yellow-soft: #FEF9C3;
            --purple: #A855F7;
            --pink: #EC4899;
            --red: #EF4444;
            --red-bg: #FEF2F2;
            --green-bg: #ECFDF5;
            --radius: 20px;
            --shadow: 0 2px 10px rgba(180, 110, 40, 0.08);
            --shadow-lg: 0 10px 30px rgba(180, 110, 40, 0.16);
        }
        * { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0;
            font-family: "Poppins", system-ui, -apple-system, "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--ink);
            font-size: 15.5px;
            line-height: 1.55;
        }
        body::before, body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }
        body::before { width: 340px; height: 340px; background: #FFE0C2; top: -140px; right: -110px; opacity: .55; }
        body::after { width: 260px; height: 260px; background: #D9F2F0; bottom: -120px; left: -90px; opacity: .6; }
        #app-shell { position: relative; z-index: 1; }
        h1, h2, h3 { margin: 0; color: var(--ink); line-height: 1.25; }
        p { margin: 0; }
        a { color: var(--blue); text-decoration: none; }
        a:hover { text-decoration: underline; }
        button { font-family: inherit; cursor: pointer; }
        button, [role="button"], select, summary, input:not([type="checkbox"], [type="radio"]) { min-height: 2.75rem; }
        :focus-visible { outline: 3px solid var(--teal-bright); outline-offset: 2px; border-radius: 8px; }
        svg.ic { flex: none; display: inline-block; vertical-align: middle; }

        /* ---------- Layout ---------- */
        .wadah { max-width: 1120px; margin: 0 auto; padding: 20px 16px 110px; }
        @media (min-width: 860px) { .wadah { padding: 28px 24px 48px; } }
        .stack { display: grid; gap: 16px; }
        .row-between { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .section-title { font-size: 19px; font-weight: 800; margin: 26px 0 12px; }
        .section-title:first-child { margin-top: 0; }
        .two-col { display: grid; gap: 16px; }
        @media (min-width: 900px) { .two-col { grid-template-columns: 1fr 1fr; align-items: start; } }

        /* ---------- Navigasi ---------- */
        .topnav {
            display: none;
            position: sticky; top: 0; z-index: 40;
            background: rgba(255, 241, 230, .92); backdrop-filter: blur(6px);
            border-bottom: 1.5px solid var(--line);
        }
        @media (min-width: 860px) { .topnav { display: block; } }
        .topnav-inner { max-width: 1120px; margin: 0 auto; padding: 10px 24px; display: flex; gap: 6px; align-items: center; }
        .logo { display: inline-flex; align-items: center; gap: 8px; font-weight: 800; font-size: 18px; color: var(--teal); margin-right: 10px; white-space: nowrap; }
        .logo:hover { text-decoration: none; }
        .logo .logo-ic { width: 36px; height: 36px; border-radius: 12px; background: var(--orange); color: #fff; display: inline-flex; align-items: center; justify-content: center; }
        .nav-item {
            display: inline-flex; align-items: center; gap: 7px; border: none; background: transparent;
            font: inherit; font-weight: 600; font-size: 15px; color: var(--gray);
            padding: 9px 16px; border-radius: 999px; min-height: 44px; text-decoration: none;
        }
        .nav-item:hover { text-decoration: none; color: var(--ink); }
        .nav-item.aktif { color: var(--teal); background: var(--teal-soft); font-weight: 700; }
        .topnav .kanan { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .topnav .kanan .nama-user { color: var(--gray); font-weight: 600; font-size: 14.5px; }
        .bottomnav {
            position: fixed; left: 0; right: 0; bottom: 0; z-index: 40;
            background: #fff; border-top: 1.5px solid var(--line);
            display: flex; justify-content: space-around;
            padding: 6px 4px calc(6px + env(safe-area-inset-bottom));
            box-shadow: 0 -4px 16px rgba(180, 110, 40, .08);
        }
        @media (min-width: 860px) { .bottomnav { display: none; } }
        .bottomnav .nav-item { flex-direction: column; gap: 2px; font-size: 11.5px; padding: 6px 8px; min-height: 52px; border-radius: 14px; }
        .bottomnav .nav-item.aktif { background: var(--teal-soft); }

        /* ---------- Tombol ---------- */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            border: none; border-radius: 999px; font-weight: 700; font-size: 15.5px;
            padding: 12px 22px; min-height: 48px; text-decoration: none;
            transition: transform .08s ease, background .15s ease, box-shadow .15s ease;
            background: var(--orange); color: #fff; box-shadow: 0 4px 14px rgba(249, 115, 22, .35);
        }
        .btn:active { transform: scale(.98); }
        .btn:hover { background: var(--orange-dark); text-decoration: none; }
        .btn:disabled { background: #FDBA74; box-shadow: none; cursor: not-allowed; }
        .btn.abu { background: transparent; color: var(--gray); border: 2px solid var(--line); box-shadow: none; }
        .btn.abu:hover { border-color: var(--gray-soft); color: var(--ink); background: transparent; }
        .btn.hijau { background: var(--teal); box-shadow: 0 4px 14px rgba(14, 124, 123, .3); }
        .btn.hijau:hover { background: #0B6665; }
        .btn.merah { background: #fff; color: var(--red); border: 2px solid #FECACA; box-shadow: none; }
        .btn.merah:hover { background: var(--red-bg); }
        .btn-secondary { background: #fff; color: var(--teal); border: 2px solid var(--teal); box-shadow: none; }
        .btn-secondary:hover { background: var(--teal-soft); }
        .btn-ghost { background: transparent; color: var(--gray); border: 2px solid var(--line); box-shadow: none; }
        .btn-ghost:hover { border-color: var(--gray-soft); color: var(--ink); }
        .btn-auto { width: auto; }
        .btn-small { min-height: 42px; padding: 8px 16px; font-size: 14px; width: auto; flex: none; }
        .link { color: var(--blue); font-weight: 600; text-decoration: none; background: none; border: none; font-size: inherit; padding: 6px 2px; min-height: 36px; display: inline-flex; align-items: center; }
        .link:hover { text-decoration: underline; }

        /* ---------- Kartu & form ---------- */
        .kartu { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); padding: 20px; }
        .kartu h1, .kartu h2, .kartu h3 { margin-top: 0; }
        .grid { display: grid; gap: 14px; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .grid { grid-template-columns: 1fr 1fr; } }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-weight: 600; font-size: 14.5px; margin-bottom: 6px; }
        label { display: block; font-weight: 600; margin: 12px 0 4px; }
        input[type=text], input[type=email], input[type=password], select {
            width: 100%; border: 2px solid #E5E7EB; border-radius: 14px; padding: 11px 14px;
            font: inherit; font-size: 15.5px; background: #fff; color: var(--ink);
        }
        input::placeholder { color: var(--gray-soft); }
        input:focus, select:focus { border-color: var(--teal-bright); outline: none; box-shadow: 0 0 0 3px var(--teal-soft); }
        .hint-text { font-size: 13px; color: var(--gray); margin-top: 5px; }
        .error { color: var(--red); font-size: 14px; }
        .err-text { font-size: 13.5px; color: var(--red); margin-top: 5px; font-weight: 500; }
        .pesan { border-radius: 14px; padding: 11px 14px; font-size: 14.5px; font-weight: 500; margin-bottom: 16px; }
        .pesan.sukses { background: var(--green-bg); border: 1.5px solid #A7F3D0; color: #065F46; }
        .pesan.info { background: var(--blue-soft); border: 1.5px solid #BFDBFE; color: #1E40AF; }
        .pesan.gagal { background: var(--red-bg); border: 1.5px solid #FECACA; color: #B91C1C; }
        .form-error {
            background: var(--red-bg); border: 1.5px solid #FECACA; color: #B91C1C;
            border-radius: 14px; padding: 11px 14px; font-size: 14.5px; font-weight: 500; margin-bottom: 16px;
        }
        .notice-info {
            background: var(--blue-soft); border: 1.5px solid #BFDBFE; color: #1E40AF;
            border-radius: 14px; padding: 11px 14px; font-size: 14.5px; font-weight: 500; margin-bottom: 16px;
        }
        code.kode-inline { background: #FFF7ED; border: 1px solid var(--line); border-radius: 6px; padding: 0 5px; font-family: ui-monospace, "Cascadia Mono", Consolas, monospace; font-size: .92em; }

        /* ---------- Auth ---------- */
        .auth-wrap { max-width: 980px; margin: 0 auto; padding: 28px 16px 48px; min-height: 100dvh; display: flex; flex-direction: column; justify-content: center; }
        .auth-grid { display: grid; gap: 22px; align-items: center; }
        @media (min-width: 860px) { .auth-grid { grid-template-columns: 1fr 1.05fr; } }
        .auth-illus { display: none; }
        @media (min-width: 860px) { .auth-illus { display: block; } }
        .auth-card { padding: 26px 24px; }
        .auth-card h1 { font-size: 27px; font-weight: 800; color: var(--teal); margin-bottom: 4px; }
        .auth-sub { color: var(--gray); margin-bottom: 20px; font-size: 15px; }
        .auth-foot { text-align: center; margin-top: 16px; color: var(--gray); font-size: 14.5px; }
        .pw-row { display: flex; justify-content: space-between; align-items: baseline; }

        /* ---------- Beranda ---------- */
        .greet { font-size: 21px; font-weight: 700; margin-bottom: 2px; }
        .greet-sub { color: var(--gray); font-size: 14.5px; }
        .char-card { display: flex; gap: 16px; align-items: center; padding: 18px 20px; }
        .char-avatar { width: 84px; height: 84px; border-radius: 22px; display: flex; align-items: flex-end; justify-content: center; overflow: hidden; flex: none; font-size: 56px; line-height: 1; }
        .char-name { font-size: 19px; font-weight: 800; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .lvl-badge { background: var(--yellow); color: #713F12; font-size: 12.5px; font-weight: 800; padding: 2px 10px; border-radius: 999px; }
        .char-class { color: var(--gray); font-size: 13.5px; font-weight: 500; }
        .streak-chip { display: inline-flex; align-items: center; gap: 6px; background: var(--orange-soft); color: var(--orange-dark); font-weight: 700; font-size: 13.5px; padding: 5px 12px; border-radius: 999px; }
        .xpbar { margin-top: 10px; }
        .bar-track { height: 14px; background: #F1F5F9; border-radius: 999px; overflow: hidden; }
        .bar-fill { height: 100%; border-radius: 999px; transition: width .7s ease; }
        .bar-fill.xp { background: var(--orange); }
        .bar-fill.topic { background: var(--teal-bright); }
        .bar-label { font-size: 13px; color: var(--gray); font-weight: 600; margin-top: 5px; display: flex; justify-content: space-between; gap: 8px; }
        .bar { height: 14px; background: #F1F5F9; border-radius: 999px; overflow: hidden; }
        .bar > div { height: 100%; background: var(--orange); border-radius: 999px; transition: width .7s ease; }
        .bar.teal > div { background: var(--teal-bright); }
        .reminder-card { border: 2px solid #BFDBFE; display: flex; gap: 14px; align-items: center; }
        .reminder-ic { width: 52px; height: 52px; border-radius: 16px; background: var(--blue-soft); display: flex; align-items: center; justify-content: center; flex: none; color: var(--blue); }
        .shortcut-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .shortcut { display: flex; gap: 12px; align-items: center; text-align: left; font: inherit; background: #fff; border: none; border-radius: var(--radius); box-shadow: var(--shadow); padding: 16px; cursor: pointer; color: var(--ink); text-decoration: none; }
        .shortcut:hover { text-decoration: none; }
        .shortcut h3 { font-size: 15.5px; }
        .shortcut p { color: var(--gray); font-size: 13px; }
        .shortcut .ic-box { width: 46px; height: 46px; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex: none; }

        /* ---------- Kartu topik ---------- */
        .topic-grid { display: grid; gap: 14px; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .topic-grid { grid-template-columns: 1fr 1fr; } }
        @media (min-width: 1020px) { .topic-grid { grid-template-columns: repeat(4, 1fr); } }
        .topic-card { display: flex; flex-direction: column; gap: 8px; padding: 18px; position: relative; }
        .topic-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
        .topic-ic { width: 52px; height: 52px; border-radius: 16px; display: flex; align-items: center; justify-content: center; }
        .topic-card h3 { font-size: 17px; font-weight: 700; }
        .topic-card .desc { color: var(--gray); font-size: 13.5px; flex: 1; }
        .badge-tuntas { background: var(--yellow); color: #713F12; font-size: 12px; font-weight: 800; padding: 3px 10px; border-radius: 999px; display: inline-flex; gap: 4px; align-items: center; }
        .btn-topic { background: #fff; border: 2px solid var(--teal); color: var(--teal); width: 100%; box-shadow: none; }
        .btn-topic:hover { background: var(--teal-soft); }
        .btn-topic.primary { background: var(--orange); border-color: var(--orange); color: #fff; box-shadow: 0 4px 14px rgba(249,115,22,.3); }
        .btn-topic.primary:hover { background: var(--orange-dark); }

        /* ---------- Latihan / ujian ---------- */
        .quiz-top { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
        .quiz-top .grow { flex: 1; }
        .icon-btn { width: 44px; height: 44px; border-radius: 50%; border: 2px solid var(--line); background: #fff; display: inline-flex; align-items: center; justify-content: center; color: var(--gray); flex: none; text-decoration: none; }
        .icon-btn:hover { color: var(--ink); border-color: var(--gray-soft); text-decoration: none; }
        .q-meta { font-weight: 700; font-size: 14.5px; }
        .q-topic-name { color: var(--teal); font-weight: 700; font-size: 14.5px; }
        .diff-badge { font-size: 12px; font-weight: 800; padding: 3px 10px; border-radius: 999px; }
        .diff-1 { background: var(--teal-soft); color: var(--teal); }
        .diff-2 { background: var(--yellow-soft); color: #854D0E; }
        .diff-3 { background: #FFEDD5; color: var(--orange-dark); }
        .repeat-badge { display: inline-flex; align-items: center; gap: 5px; background: var(--blue-soft); color: var(--blue); font-size: 12.5px; font-weight: 700; padding: 4px 11px; border-radius: 999px; margin-bottom: 10px; }
        .question-card { padding: 22px 20px; }
        .question-text { font-size: 17.5px; font-weight: 600; line-height: 1.55; }
        .question-text code, .opt code { background: #FFF7ED; border: 1px solid var(--line); border-radius: 6px; padding: 0 5px; font-family: ui-monospace, "Cascadia Mono", Consolas, monospace; font-size: .92em; }
        .options { display: grid; gap: 10px; margin-top: 18px; }
        .opt {
            display: flex; gap: 12px; align-items: center; text-align: left; width: 100%;
            background: #fff; border: 2px solid #EDE4D8; border-radius: 16px; padding: 13px 15px;
            font: inherit; font-size: 15.5px; min-height: 52px; color: var(--ink);
        }
        .opt:hover:not(:disabled) { border-color: var(--teal-bright); }
        .opt .letter { width: 32px; height: 32px; border-radius: 10px; background: var(--bg-soft); color: var(--orange-dark); font-weight: 800; display: flex; align-items: center; justify-content: center; flex: none; font-size: 14.5px; }
        .opt .mark { margin-left: auto; flex: none; display: none; }
        .opt.correct { border-color: var(--teal-bright); background: var(--green-bg); }
        .opt.correct .letter { background: var(--teal); color: #fff; }
        .opt.correct .mark { display: block; color: var(--teal); }
        .opt.wrong { border-color: var(--red); background: var(--red-bg); }
        .opt.wrong .letter { background: var(--red); color: #fff; }
        .opt.wrong .mark { display: block; color: var(--red); }
        .opt.dim { opacity: .55; }
        .opt:disabled { cursor: default; }
        .opt.selected { border-color: var(--blue); background: var(--blue-soft); }
        .opt.selected .letter { background: var(--blue); color: #fff; }
        .pilihan {
            display: flex; gap: 12px; align-items: center; text-align: left; width: 100%;
            background: #fff; border: 2px solid #EDE4D8; border-radius: 16px; padding: 13px 15px;
            font: inherit; font-size: 15.5px; min-height: 52px; color: var(--ink); margin: 8px 0; cursor: pointer;
        }
        .pilihan:hover { border-color: var(--teal-bright); }
        .pilihan .letter { width: 32px; height: 32px; border-radius: 10px; background: var(--bg-soft); color: var(--orange-dark); font-weight: 800; display: flex; align-items: center; justify-content: center; flex: none; font-size: 14.5px; }
        .pilihan .mark { margin-left: auto; flex: none; display: none; font-weight: 800; }
        .pilihan.benar { border-color: var(--teal-bright); background: var(--green-bg); }
        .pilihan.benar .letter { background: var(--teal); color: #fff; }
        .pilihan.benar .mark { display: block; color: var(--teal); }
        .pilihan.salah { border-color: var(--red); background: var(--red-bg); }
        .pilihan.salah .letter { background: var(--red); color: #fff; }
        .pilihan.salah .mark { display: block; color: var(--red); }
        .feedback { border-radius: 16px; padding: 15px 16px; margin-top: 16px; font-size: 15px; }
        .feedback.good { background: var(--green-bg); border: 1.5px solid #A7F3D0; }
        .feedback.bad { background: var(--red-bg); border: 1.5px solid #FECACA; }
        .feedback .fb-head { font-weight: 800; display: flex; align-items: center; gap: 7px; margin-bottom: 5px; }
        .feedback.good .fb-head { color: var(--teal); }
        .feedback.bad .fb-head { color: #B91C1C; }
        .penjelasan { background: var(--blue-soft); border: 1.5px solid #BFDBFE; border-radius: 16px; padding: 15px 16px; margin-top: 16px; font-size: 15px; }
        .penjelasan.benar { background: var(--green-bg); border-color: #A7F3D0; }
        .penjelasan.salah { background: var(--red-bg); border-color: #FECACA; }
        .penjelasan .fb-head { font-weight: 800; display: flex; align-items: center; gap: 7px; margin-bottom: 5px; }
        .penjelasan.benar .fb-head { color: var(--teal); }
        .penjelasan.salah .fb-head { color: #B91C1C; }
        .xp-pop { display: inline-flex; align-items: center; gap: 5px; background: var(--yellow); color: #713F12; font-weight: 800; font-size: 13.5px; padding: 4px 12px; border-radius: 999px; }
        .hint-box { background: var(--yellow-soft); border: 1.5px solid var(--yellow); border-radius: 14px; padding: 11px 14px; margin-top: 14px; font-size: 14.5px; }
        .quiz-actions { margin-top: 18px; display: flex; gap: 10px; }
        .quiz-actions .btn { flex: 1; }

        /* Ujian */
        .timer { font-size: 21px; font-weight: 800; font-variant-numeric: tabular-nums; display: inline-flex; align-items: center; gap: 7px; background: #fff; border: 2px solid var(--line); padding: 6px 15px; border-radius: 999px; color: var(--ink); }
        .timer.warn { color: var(--orange-dark); border-color: var(--orange); background: var(--orange-soft); }
        .timer.danger { color: #B91C1C; border-color: var(--red); background: var(--red-bg); }
        .exam-layout { display: grid; gap: 16px; }
        @media (min-width: 900px) { .exam-layout { grid-template-columns: 210px 1fr; align-items: start; } }
        .navsoal { display: flex; gap: 8px; overflow-x: auto; padding: 14px; scrollbar-width: thin; }
        @media (min-width: 900px) { .navsoal { flex-wrap: wrap; overflow: visible; position: sticky; top: 84px; } }
        .navsoal button {
            width: 42px; height: 42px; border-radius: 12px; border: 2px solid var(--line); background: #fff;
            font: inherit; font-weight: 700; flex: none; position: relative; color: var(--ink);
        }
        .navsoal button.answered { background: var(--teal-soft); border-color: var(--teal-bright); color: var(--teal); }
        .navsoal button.current { border-color: var(--orange); box-shadow: 0 0 0 2px #FFD9B8; }

        /* ---------- Hasil ---------- */
        .result-hero { text-align: center; padding: 28px 20px; }
        .result-hero h1 { font-size: 28px; font-weight: 800; color: var(--teal); }
        .score-big { font-size: 52px; font-weight: 800; line-height: 1.1; margin: 8px 0 2px; }
        .score-sub { color: var(--gray); font-weight: 600; }
        .levelup-block { background: var(--yellow-soft); border: 2px solid var(--yellow); border-radius: var(--radius); padding: 22px; text-align: center; }
        .levelup-block .big-badge { width: 86px; height: 86px; margin: 0 auto 8px; background: var(--yellow); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 18px rgba(250, 204, 21, .5); }
        .wrong-item { display: flex; gap: 12px; align-items: center; justify-content: space-between; padding: 13px 0; border-bottom: 1.5px solid #F7E9D7; }
        .wrong-item:last-child { border-bottom: none; }
        .wrong-item .t { font-weight: 700; font-size: 15px; }
        .wrong-item .s { color: var(--gray); font-size: 13.5px; }

        /* ---------- Buat karakter ---------- */
        .pick-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        @media (min-width: 640px) { .pick-grid { grid-template-columns: repeat(6, 1fr); } }
        .pick-card { border: 3px solid #EFE3D3; background: #fff; border-radius: 18px; padding: 8px 4px 4px; cursor: pointer; display: flex; align-items: flex-end; justify-content: center; overflow: hidden; min-height: 84px; font-size: 40px; line-height: 1; }
        .pick-card input { position: absolute; opacity: 0; pointer-events: none; }
        .pick-card:has(input:checked) { border-color: var(--teal); background: var(--teal-soft); }
        .class-grid { display: grid; gap: 12px; }
        @media (min-width: 700px) { .class-grid { grid-template-columns: repeat(3, 1fr); } }
        .class-card { border: 3px solid #EFE3D3; background: #fff; border-radius: 18px; padding: 16px; cursor: pointer; text-align: left; font: inherit; width: 100%; display: block; }
        .class-card input { position: absolute; opacity: 0; pointer-events: none; }
        .class-card:has(input:checked) { border-color: var(--teal); background: var(--teal-soft); }
        .class-card h3 { font-size: 16.5px; margin: 8px 0 3px; }
        .class-card p { color: var(--gray); font-size: 13.5px; }
        .class-ic { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; }
        .chips { display: flex; gap: 9px; flex-wrap: wrap; }
        .chip { border: 2px solid var(--line); background: #fff; border-radius: 999px; padding: 8px 14px; font: inherit; font-weight: 600; font-size: 14px; display: inline-flex; gap: 7px; align-items: center; min-height: 44px; cursor: pointer; }
        .chip input { position: absolute; opacity: 0; pointer-events: none; }
        .chip .dot { width: 16px; height: 16px; border-radius: 50%; border: 2px solid rgba(0,0,0,.08); }
        .chip:has(input:checked) { border-color: var(--teal); background: var(--teal-soft); color: var(--teal); }
        .preview-box { background: var(--bg-soft); border-radius: var(--radius); padding: 18px 14px 0; display: flex; flex-direction: column; align-items: center; overflow: hidden; }
        .preview-name { font-weight: 800; font-size: 18px; margin-top: 6px; }
        .preview-class { color: var(--gray); font-size: 13.5px; font-weight: 600; margin-bottom: 12px; }
        .char-layout { display: grid; gap: 18px; }
        @media (min-width: 860px) { .char-layout { grid-template-columns: 340px 1fr; align-items: start; } .preview-box { position: sticky; top: 24px; } }
        .radio-grid { display: flex; gap: 8px; flex-wrap: wrap; }
        .radio-grid label { border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; margin: 0; cursor: pointer; font-weight: 400; }

        /* ---------- Kemajuan / profil ---------- */
        .profile-card { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
        .stat-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
        @media (min-width: 700px) { .stat-grid { grid-template-columns: repeat(4, 1fr); } }
        .stat-box { text-align: center; padding: 16px 10px; }
        .stat-box .num { font-size: 25px; font-weight: 800; color: var(--teal); }
        .stat-box .lbl { color: var(--gray); font-size: 13px; font-weight: 600; }
        .stat { text-align: center; }
        .stat .angka { font-size: 28px; font-weight: 800; }
        .stat .label { color: var(--gray); font-size: 14px; }
        .prog-row { width: 100%; display: block; text-align: left; background: none; border: none; border-bottom: 1.5px solid #F7E9D7; padding: 13px 2px; font: inherit; }
        .prog-row:last-child { border-bottom: none; }
        .prog-row .pr-head { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; margin-bottom: 6px; }
        .prog-row .pr-name { font-weight: 700; font-size: 15px; display: flex; gap: 8px; align-items: center; }
        .prog-row .pr-pct { color: var(--gray); font-weight: 700; font-size: 13.5px; }
        .badge-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
        @media (min-width: 700px) { .badge-grid { grid-template-columns: repeat(4, 1fr); } }
        .badge-item { text-align: center; padding: 16px 10px; }
        .badge-item .b-ic { width: 58px; height: 58px; border-radius: 50%; margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; background: var(--yellow-soft); font-size: 28px; }
        .badge-item .b-name { font-weight: 700; font-size: 14px; }
        .badge-item .b-req { color: var(--gray); font-size: 12.5px; }
        .lencana { display: inline-block; background: var(--yellow-soft); border: 1.5px solid var(--yellow); border-radius: 999px; padding: 6px 12px; margin: 4px; font-weight: 700; font-size: 13.5px; color: #713F12; }
        .lencana.kunci { background: #F3F4F6; border-color: #E2E8F0; opacity: .6; }
        .settings-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 13px 0; border-bottom: 1.5px solid #F7E9D7; }
        .settings-row:last-child { border-bottom: none; }
        .settings-row .t { font-weight: 600; }
        .settings-row .s { color: var(--gray); font-size: 13.5px; }
        .empty-state { text-align: center; padding: 26px 16px; }
        .empty-state p { color: var(--gray); margin: 8px 0 16px; }
        .tag { display: inline-block; font-size: 13px; font-weight: 700; border-radius: 99px; padding: 2px 10px; background: var(--blue-soft); color: var(--blue); }
        .tag.mudah { background: var(--teal-soft); color: var(--teal); }
        .tag.sedang { background: var(--yellow-soft); color: #854D0E; }
        .tag.susah { background: #FFEDD5; color: var(--orange-dark); }
        @media (prefers-reduced-motion: reduce) {
            * { animation-duration: .01ms !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
<div id="app-shell">
<?php if (! empty(trim($__env->yieldContent('tanpa_nav')))): ?>
<?php else: ?>
<nav class="topnav" aria-label="Navigasi utama">
    <div class="topnav-inner">
        <a class="logo" href="<?php echo e(route('beranda')); ?>">
            <span class="logo-ic"><?php echo $__env->make('partials.ikon', ['nama' => 'topik', 'ukuran' => 20], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
            Kuis Adaptif RPG
        </a>
        <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->user()->character): ?>
                <a class="nav-item <?php echo e(request()->routeIs('beranda') ? 'aktif' : ''); ?>" href="<?php echo e(route('beranda')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'beranda', 'ukuran' => 19], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Beranda</a>
                <a class="nav-item <?php echo e(request()->routeIs('topik.*') ? 'aktif' : ''); ?>" href="<?php echo e(route('topik.index')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'topik', 'ukuran' => 19], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Topik</a>
                <a class="nav-item <?php echo e(request()->routeIs('ujian.*') ? 'aktif' : ''); ?>" href="<?php echo e(route('ujian.index')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'ujian', 'ukuran' => 19], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Ujian</a>
                <a class="nav-item <?php echo e(request()->routeIs('pengulangan.*') ? 'aktif' : ''); ?>" href="<?php echo e(route('pengulangan.index')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'ulang', 'ukuran' => 19], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Pengulangan</a>
                <a class="nav-item <?php echo e(request()->routeIs('kemajuan.*') ? 'aktif' : ''); ?>" href="<?php echo e(route('kemajuan.index')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'kemajuan', 'ukuran' => 19], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Kemajuan</a>
                <a class="nav-item <?php echo e(request()->routeIs('profil.*') ? 'aktif' : ''); ?>" href="<?php echo e(route('profil.index')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'profil', 'ukuran' => 19], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Profil</a>
            <?php endif; ?>
            <span class="kanan">
                <span class="nama-user"><?php echo e(auth()->user()->name); ?></span>
                <form method="POST" action="<?php echo e(route('keluar')); ?>" style="margin:0">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-ghost btn-small" type="submit">Keluar</button>
                </form>
            </span>
        <?php else: ?>
            <span class="kanan">
                <a class="nav-item <?php echo e(request()->routeIs('masuk') ? 'aktif' : ''); ?>" href="<?php echo e(route('masuk')); ?>">Masuk</a>
                <a class="nav-item <?php echo e(request()->routeIs('daftar') ? 'aktif' : ''); ?>" href="<?php echo e(route('daftar')); ?>">Daftar</a>
            </span>
        <?php endif; ?>
    </div>
</nav>
<?php endif; ?>

<main class="wadah">
    <?php if(session('sukses')): ?>
        <div class="pesan sukses"><?php echo e(session('sukses')); ?></div>
    <?php endif; ?>
    <?php if(session('info')): ?>
        <div class="pesan info"><?php echo e(session('info')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="form-error">
            <ul style="margin:0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($e); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('konten'); ?>
</main>

<?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->character): ?>
        <nav class="bottomnav" aria-label="Navigasi utama">
            <a class="nav-item <?php echo e(request()->routeIs('beranda') ? 'aktif' : ''); ?>" href="<?php echo e(route('beranda')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'beranda', 'ukuran' => 22], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Beranda</a>
            <a class="nav-item <?php echo e(request()->routeIs('topik.*') ? 'aktif' : ''); ?>" href="<?php echo e(route('topik.index')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'topik', 'ukuran' => 22], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Topik</a>
            <a class="nav-item <?php echo e(request()->routeIs('ujian.*') ? 'aktif' : ''); ?>" href="<?php echo e(route('ujian.index')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'ujian', 'ukuran' => 22], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Ujian</a>
            <a class="nav-item <?php echo e(request()->routeIs('kemajuan.*') ? 'aktif' : ''); ?>" href="<?php echo e(route('kemajuan.index')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'kemajuan', 'ukuran' => 22], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Kemajuan</a>
            <a class="nav-item <?php echo e(request()->routeIs('profil.*') ? 'aktif' : ''); ?>" href="<?php echo e(route('profil.index')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'profil', 'ukuran' => 22], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Profil</a>
        </nav>
    <?php endif; ?>
<?php endif; ?>
</div>
</body>
</html>
<?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>