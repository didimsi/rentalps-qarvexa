<!DOCTYPE html><html class="dark" lang="en" style=""><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta content="web_standard" name="shell-type">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=JetBrains+Mono:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<style>
    @layer base {
      html, body { margin: 0; padding: 0; }
      body { overscroll-behavior: none; }
      main > :first-child { margin-top: 0 !important; }
      main > :last-child { margin-bottom: 0 !important; }
    }
    ::-webkit-scrollbar { display: none; }
  </style>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "background": "#0e1338",
            "surface": "#121745",
            "surface-card": "#192160",
            "surface-card-sub": "#141a4e",
            "border-hairline": "#263282",
            "primary": "#ff6525",
            "primary-hover": "#ff7a36",
            "primary-light": "#ffb59a",
            "cyan-glow": "#00d2ff",
            "cyan-soft": "#38bdf8",
            "on-surface": "#e6ecff",
            "on-surface-variant": "#9cb0e2"
          },
          fontFamily: {
            sans: ["Plus Jakarta Sans", "sans-serif"],
            mono: ["JetBrains Mono", "monospace"]
          }
        }
      }
    };
  </script>
</head>
<body class="bg-[#0e1338] font-sans text-slate-100 antialiased selection:bg-[#ff6525] selection:text-white">
<!-- Header -->
<header class="fixed top-0 left-0 right-0 z-50 bg-[#121745]/90 backdrop-blur-md border-b border-[#263282]">
<div class="h-20 w-full px-4 lg:px-8 flex items-center justify-between gap-4">
<div class="flex items-center gap-8">
<a class="flex items-center gap-3" data-path="home" href="#">
<img alt="Playora Logo" class="h-8 w-auto object-contain rounded-md" src="https://lh3.googleusercontent.com/aida/AEtjO1XpNegk89TYjJYiHIFnsNJ1RMLU7suEvJf5Lr5Q5nAwB-0dh-IWe1CmF9t4LWLRI4KDl1DU435QQnk79-5meMHPXgfpK4lA5haVJerb_bNk-UR1QfgWjVir90iAKBEGbmbgynGzhefPvUVAUE-Pet6ChhE_s1-xu4VP0wgKUizrxErufGEmigwjx0TVmzoKtee0NH5kksf2OUdNjfvr_4S75UV4tXGOT4FZ8cSClDafex6A9qHDbTrL0A">
<span class="text-base lg:text-lg tracking-wider text-white font-extrabold uppercase font-sans">PLAYORA</span>
</a>
<nav class="hidden xl:flex items-center gap-1.5">
<a class="text-xs uppercase tracking-wider text-slate-300 hover:text-white hover:bg-[#1f2973] transition-colors px-3 py-2 rounded-md font-medium" data-path="home" href="#">Home</a>
<a aria-current="page" class="transition-colors bg-[#1f2973] text-[#38bdf8] text-xs uppercase tracking-wider px-3 py-2 rounded-md font-semibold border border-[#38bdf8]/40 shadow-[0_0_12px_rgba(56,189,248,0.25)]" data-path="reservasi" href="#">Reservasi</a>
<a class="text-xs uppercase tracking-wider text-slate-300 hover:text-white hover:bg-[#1f2973] transition-colors px-3 py-2 rounded-md font-medium" data-path="cara-bermain" href="#">Cara Bermain</a>
<a class="text-xs uppercase tracking-wider text-slate-300 hover:text-white hover:bg-[#1f2973] transition-colors px-3 py-2 rounded-md font-medium" data-path="tentang-kami" href="#">Tentang Kami</a>
<a class="text-xs uppercase tracking-wider text-slate-300 hover:text-white hover:bg-[#1f2973] transition-colors px-3 py-2 rounded-md font-medium" data-path="reservasi-saya" href="#">Reservasi Saya</a>
</nav>
</div>
<div class="flex items-center gap-3">
<a class="hidden sm:inline-flex items-center justify-center text-xs font-semibold text-white bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:brightness-110 transition-all px-4 py-2 rounded-md tracking-wide shadow-[0_0_15px_rgba(255,101,37,0.4)]" data-path="reservasi" href="#">Reservasi Sekarang</a>
<button aria-label="Notifications" class="relative p-2 rounded-lg bg-[#192160] border border-[#263282] text-slate-300 hover:text-[#38bdf8] transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">notifications</span>
<span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 rounded-full bg-[#ff6525] ring-2 ring-[#192160]"></span>
</button>
<a class="flex items-center pl-1" data-path="profil-pengguna" href="#">
<img alt="Profile" class="w-8 h-8 rounded-full object-cover border-2 border-[#38bdf8]/70 shadow-[0_0_10px_rgba(56,189,248,0.35)]" src="https://lh3.googleusercontent.com/aida/AEtjO1WxhxCjRyd-NxhdI6e6ieosLb0JzJ3SrpYcTKaZYzHzGfmdr1o1abcR4tMYjbPgWsAJVA-tdVSDt5ik0HaYAM2NW10zSZW9gsM3fI-JXctNTEz62zxyYFWRwWqgxHyXmHRq7fpFxYno3IqANgnsI33342wpm-GzTeS4HuDaWPevcr8SqykdP_MTbrppVJMrOMIQYBZIEb-WH8jm2ZFr2CSPepXEy9lD9RRTUIpmd0tpumEzbV0ukfoz">
</a>
</div>
</div>
</header>
<main class="w-full pt-20 bg-[#0e1338]">
<div class="flex flex-col w-full">
<!-- Minimal Indigo Container with Ambient Glow -->
<div class="relative w-full px-4 lg:px-8 py-12 lg:py-16">
<div class="max-w-5xl mx-auto flex flex-col gap-10">
<!-- Success Header Indicator -->
<div class="flex flex-col items-center text-center gap-4">
<div class="relative flex items-center justify-center">
<div class="w-16 h-16 rounded-full bg-[#192160] border border-[#00d2ff]/50 flex items-center justify-center text-[#00d2ff] shadow-[0_0_30px_rgba(0,210,255,0.35)]">
<span class="material-symbols-outlined text-3xl text-emerald-400">check_circle</span>
</div>
</div>
<div class="flex flex-col gap-2 max-w-xl">
<!-- Status Badge Glowing Emerald/Cyan -->
<div class="inline-flex items-center justify-center gap-2 mx-auto px-3.5 py-1 rounded-full bg-[#141a4e] border border-[#00d2ff]/40 text-emerald-300 text-xs font-mono tracking-wider uppercase shadow-[0_0_15px_rgba(0,210,255,0.25)]">
<span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_#34d399] animate-pulse"></span>
<span class="">Booking Secured &amp; Authenticated</span>
</div>
<h1 class="text-3xl lg:text-4xl text-white tracking-tight font-extrabold">
                Reservasi Berhasil
              </h1>
<p class="text-sm text-slate-300 leading-relaxed max-w-lg mx-auto">
                Unit PlayStation kamu telah berhasil dipesan dan siap dimainkan sesuai jadwal. Simpan E-Pass digital ini untuk proses check-in cepat di counter Playora.
              </p>
</div>
</div>
<!-- Futuristic Gaming E-Ticket Pass in Royal Indigo & Warm Orange -->
<div class="relative w-full rounded-2xl bg-[#192160] border border-[#263282] shadow-[0_12px_45px_rgba(7,10,38,0.85)] overflow-hidden">
<!-- Vibrant Warm Orange Neon Top Accent Line -->
<div class="h-1.5 w-full bg-[#263282] flex overflow-hidden">
<div class="w-2/5 bg-gradient-to-r from-[#ff6525] via-[#ff7a36] to-[#00d2ff] shadow-[0_0_14px_#ff6525]"></div>
<div class="w-3/5 bg-[#263282]"></div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12">
<!-- Main Pass Section (Left 8 Cols) -->
<div class="lg:col-span-8 p-6 lg:p-8 flex flex-col justify-between gap-6 border-b lg:border-b-0 lg:border-r border-[#263282]">
<!-- Ticket Top Bar -->
<div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[#263282]">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-[#141a4e] border border-[#38bdf8]/40 flex items-center justify-center text-[#ff7a36] shadow-inner">
<span class="material-symbols-outlined text-2xl">sports_esports</span>
</div>
<div>
<span class="text-sm font-extrabold tracking-wider text-white uppercase font-sans">PLAYORA PASS</span>
<p class="text-[11px] font-mono text-[#38bdf8] uppercase tracking-widest">Official Access Document</p>
</div>
</div>
<div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-950/60 border border-emerald-400/50 text-emerald-300 text-xs font-semibold shadow-[0_0_10px_rgba(16,185,129,0.3)]">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#10b981]"></span>
<span class="">Dikonfirmasi</span>
</div>
</div>
<!-- Unit Display Hero Grid (PS5-03 Featured) -->
<div class="p-5 rounded-xl bg-[#141a4e] border border-[#263282] flex flex-col sm:flex-row sm:items-center justify-between gap-5 relative overflow-hidden group">
<div class="absolute -right-8 -bottom-8 w-32 h-32 bg-[#ff6525]/15 rounded-full blur-2xl pointer-events-none"></div>
<div class="flex flex-col gap-1.5 relative z-10">
<div class="flex items-center gap-2">
<span class="text-[11px] font-mono px-2.5 py-0.5 rounded bg-[#ff6525]/20 border border-[#ff6525]/50 text-[#ffb59a] uppercase font-semibold">Booth VIP 3</span>
<span class="text-xs text-slate-300">Lantai 1 Area Alpha</span>
</div>
<h2 class="text-3xl lg:text-4xl text-white tracking-tight font-extrabold flex items-center gap-2 drop-shadow-[0_0_18px_rgba(56,189,248,0.35)]">
                      PS5-03
                      <span class="material-symbols-outlined text-[#38bdf8] text-2xl" title="Ready to Play">verified</span>
</h2>
<p class="text-xs text-slate-300">
                      PlayStation 5 Disc Edition (Dual 4K 144Hz Gaming TV + 2 DualSense)
                    </p>
</div>
<div class="flex sm:flex-col items-end justify-between sm:justify-center gap-1 bg-[#192160] border border-[#263282] px-4 py-3 rounded-xl min-w-[120px] relative z-10 shadow-sm">
<span class="text-[10px] font-mono text-[#38bdf8] uppercase tracking-wider">Durasi Main</span>
<span class="text-xl text-[#ff7a36] font-bold font-mono">3 Jam</span>
<span class="text-[11px] text-slate-300">180 Menit</span>
</div>
</div>
<!-- Detailed Grid Information -->
<div class="grid grid-cols-2 sm:grid-cols-3 gap-y-4 gap-x-6 py-2">
<div class="flex flex-col gap-0.5">
<span class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">ID Reservasi</span>
<span class="text-xs font-semibold text-white font-mono">#PLY-20241026-089</span>
</div>
<div class="flex flex-col gap-0.5">
<span class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Nama Pengguna</span>
<span class="text-xs font-semibold text-white truncate">Dimas Arya Pratama</span>
</div>

<div class="flex flex-col gap-0.5">
<span class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Tanggal Bermain</span>
<span class="text-xs font-medium text-white">Sabtu, 26 Okt 2024</span>
</div>
<div class="flex flex-col gap-0.5">
<span class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Waktu Sesi</span>
<span class="text-xs font-bold text-[#38bdf8] font-mono">15:00 - 18:00 WIB</span>
</div>
<div class="flex flex-col gap-0.5">
<span class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Status Bayar</span>
<div class="inline-flex items-center gap-1.5">
<span class="text-xs font-bold text-emerald-400 font-mono">Rp77.000</span>
<span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-emerald-950/60 border border-emerald-500/40 text-emerald-400 font-medium">QRIS LUNAS</span>
</div>
</div>
</div>
<!-- Electric Cyan & Warm Orange Session Timeline Bar -->
<div class="flex flex-col gap-2 pt-3 border-t border-[#263282]">
<div class="flex justify-between items-center text-slate-300 text-[11px] font-mono">
<span class="">Check-in (14:50 WIB)</span>
<span class="text-[#38bdf8] font-semibold">15:00 Mulai</span>
<span class="">Checkout (18:00 WIB)</span>
</div>
<div class="w-full h-2 bg-[#0e1338] rounded-full overflow-hidden flex border border-[#263282]">
<div class="w-1/4 bg-[#2563eb] h-full"></div>
<div class="w-2/4 bg-[#00d2ff] h-full shadow-[0_0_8px_#00d2ff]"></div>
<div class="w-1/4 bg-emerald-400 h-full shadow-[0_0_6px_#34d399]"></div>
</div>
</div>
</div>
<!-- Stub Section (Right 4 Cols) -->
<div class="lg:col-span-4 bg-[#141a4e] p-6 lg:p-8 flex flex-col items-center justify-between gap-6 text-center">
<!-- Stub Header -->
<div class="w-full flex items-center justify-between pb-3 border-b border-[#263282]"><span class="text-[11px] font-mono text-[#38bdf8] uppercase tracking-widest font-semibold">KODE VERIFIKASI UNIK</span>
<span class="material-symbols-outlined text-[#38bdf8] text-sm">vpn_key</span></div>
<!-- Crisp High-Contrast QR with Electric Cyan Frame Glow -->
<div class="flex flex-col items-center gap-4 my-auto w-full px-1">
  <div class="w-full flex flex-col items-center gap-1">
    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#192160] border border-[#38bdf8]/40 text-[#38bdf8] text-[10px] font-mono uppercase tracking-widest">
      <span class="material-symbols-outlined text-xs text-[#ff7a36]">key</span>
      <span class="">Kode Check-in Resepsionis</span>
    </div>
    <span class="text-[11px] text-slate-300 font-sans">Tunjukkan ke staf saat tiba di arena</span>
  </div>

  <!-- Illuminated High-Aesthetic Code Display Box -->
  <div class="w-full p-4 rounded-xl bg-[#0e1338] border-2 border-[#00d2ff]/50 shadow-[0_0_24px_rgba(0,210,255,0.25)] flex flex-col items-center gap-3 relative overflow-hidden group">
    <div class="absolute -top-8 -right-8 w-20 h-20 bg-[#00d2ff]/10 rounded-full blur-xl pointer-events-none"></div>
    <div class="text-center">
      <p class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">Unique Check-in Code</p>
      <p class="text-2xl lg:text-3xl font-mono font-extrabold tracking-widest text-[#00d2ff] drop-shadow-[0_0_12px_rgba(56,189,248,0.5)] mt-0.5 select-all" id="checkinCodeText">PLY-8842-GQ</p>
    </div>
    <button type="button" onclick="navigator.clipboard.writeText('PLY-8842-GQ'); this.innerHTML='&lt;span class=\'material-symbols-outlined text-xs text-emerald-400\'&gt;check&lt;/span&gt;&lt;span class=\'text-emerald-300\'&gt;Tersalin!&lt;/span&gt;'; setTimeout(() =&gt; this.innerHTML='&lt;span class=\'material-symbols-outlined text-xs\'&gt;content_copy&lt;/span&gt;&lt;span&gt;Salin Kode&lt;/span&gt;', 2000);" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#192160] hover:bg-[#1f2973] border border-[#263282] hover:border-[#38bdf8]/50 text-slate-200 text-xs font-mono transition-all shadow-sm active:scale-95 cursor-pointer">
      <span class="material-symbols-outlined text-xs">content_copy</span>
      <span class="">Salin Kode</span>
    </button>
  </div>

  <!-- Security PIN & Status Details -->
  <div class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg bg-[#192160] border border-[#263282]">
    <div class="flex flex-col items-start gap-0.5">
      <span class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">PIN Keamanan</span>
      <span class="text-xs font-mono font-bold text-[#ffb59a] tracking-widest">4920</span>
    </div>
    <div class="h-6 w-px bg-[#263282]"></div>
    <div class="flex flex-col items-end gap-0.5">
      <span class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Status Sesi</span>
      <div class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-400">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#10b981]"></span>
        <span class="">Siap Dipakai</span>
      </div>
    </div>
  </div>
</div>
<!-- Verification Badge -->
<div class="w-full flex items-center justify-center gap-1.5 text-slate-300 text-xs pt-3 border-t border-[#263282]">
<span class="material-symbols-outlined text-xs text-emerald-400">verified_user</span>
<span class="font-mono text-[11px] text-[#38bdf8]">Enkripsi Terverifikasi</span>
</div>
</div>
</div>
</div>
<!-- Step-by-Step Guidance Cards in Royal Indigo -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<div class="p-5 rounded-xl bg-[#192160] border border-[#263282] flex flex-col gap-3 hover:border-[#38bdf8]/50 transition-colors"><div class="w-9 h-9 rounded-lg bg-[#141a4e] border border-[#263282] flex items-center justify-center text-[#ff7a36] shadow-inner">
  <span class="material-symbols-outlined text-xl">vpn_key</span>
</div>
<h3 class="text-sm font-bold text-white">1. Sebutkan Kode Unik</h3>
<p class="text-xs text-slate-300 leading-relaxed">
  Tunjukkan atau sebutkan kode unik <span class="text-[#38bdf8] font-mono font-semibold">PLY-8842-GQ</span> kepada kasir/resepsionis saat tiba di arena untuk verifikasi stasiun.
</p></div>
<div class="p-5 rounded-xl bg-[#192160] border border-[#263282] flex flex-col gap-3 hover:border-[#38bdf8]/50 transition-colors">
<div class="w-9 h-9 rounded-lg bg-[#141a4e] border border-[#263282] flex items-center justify-center text-[#ff7a36] shadow-inner">
<span class="material-symbols-outlined text-xl">schedule</span>
</div>
<h3 class="text-sm font-bold text-white">2. Hadir Tepat Waktu</h3>
<p class="text-xs text-slate-300 leading-relaxed">
                Harap hadir minimal <strong class="text-[#ffb59a]">10 menit</strong> sebelum jam main dimulai (14:50 WIB) untuk verifikasi controller profile dan game disc selection.
              </p>
</div>
<div class="p-5 rounded-xl bg-[#192160] border border-[#263282] flex flex-col gap-3 hover:border-[#38bdf8]/50 transition-colors">
<div class="w-9 h-9 rounded-lg bg-[#141a4e] border border-[#263282] flex items-center justify-center text-[#ff7a36] shadow-inner">
<span class="material-symbols-outlined text-xl">timer</span>
</div>
<h3 class="text-sm font-bold text-white">3. Toleransi Waktu Hold</h3>
<p class="text-xs text-slate-300 leading-relaxed">
                Unit PlayStation akan di-hold otomatis hingga maksimal <strong class="text-[#ffb59a]">15 menit</strong> dari jadwal reservasi sebelum dilepaskan ke antrian walk-in.
              </p>
</div>
</div>
<!-- Action Button Area with Energetic Warm Orange CTAs -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
<div class="flex items-center gap-2.5 w-full sm:w-auto">
<!-- Simpan E-Ticket Button solid vibrant orange -->
<button class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 text-xs font-semibold px-5 py-3 rounded-lg bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:brightness-110 text-white shadow-[0_0_18px_rgba(255,101,37,0.4)] transition-all" id="downloadTicketBtn" type="button">
<span class="material-symbols-outlined text-base">download</span>
                Simpan E-Ticket (PDF)
              </button>
<button class="p-3 rounded-lg bg-[#192160] hover:bg-[#222b7a] text-slate-200 border border-[#263282] hover:text-white transition-colors" id="screenshotTicketBtn" title="Screenshot Ticket Pass" type="button">
<span class="material-symbols-outlined text-base">crop_free</span>
</button>
</div>
<div class="flex items-center gap-2.5 w-full sm:w-auto">
<a class="flex-1 sm:flex-none inline-flex items-center justify-center text-xs font-medium px-4 py-3 rounded-lg bg-[#192160] hover:bg-[#222b7a] text-slate-200 border border-[#263282] transition-colors" data-path="home" href="#">
                Kembali ke Home
              </a>
<!-- Lihat Reservasi Saya Button solid vibrant warm orange -->
<a class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 text-xs font-semibold px-5 py-3 rounded-lg bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:brightness-110 text-white shadow-[0_0_18px_rgba(255,101,37,0.4)] transition-all" data-path="reservasi-saya" href="#">
<span class="">Lihat Reservasi Saya</span>
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
<!-- Interactive Logic for Ticket Download & Feedback -->
<script>
        (function () {
          const downloadBtn = document.getElementById('downloadTicketBtn');
          const screenshotBtn = document.getElementById('screenshotTicketBtn');

          if (downloadBtn) {
            downloadBtn.addEventListener('click', function () {
              const originalText = downloadBtn.innerHTML;
              downloadBtn.innerHTML = '<span class="material-symbols-outlined text-base animate-spin">progress_activity</span> Mengunduh Pass...';
              downloadBtn.disabled = true;
              
              setTimeout(() => {
                downloadBtn.innerHTML = '<span class="material-symbols-outlined text-base text-white">check</span> Tersimpan di Unduhan';
                setTimeout(() => {
                  downloadBtn.innerHTML = originalText;
                  downloadBtn.disabled = false;
                }, 2500);
              }, 1200);
            });
          }

          if (screenshotBtn) {
            screenshotBtn.addEventListener('click', function () {
              screenshotBtn.classList.add('bg-[#ff6525]', 'text-white', 'border-[#ff7a36]');
              alert('Tangkapan Layar E-Ticket PLY-20241026-089 berhasil disimpan ke galeri perangkat.');
              setTimeout(() => {
                screenshotBtn.classList.remove('bg-[#ff6525]', 'text-white', 'border-[#ff7a36]');
              }, 1000);
            });
          }
        })();
      </script>
</div>
</main>
<!-- Footer in Rich Royal Indigo -->
<footer class="w-full bg-[#0a0e29] border-t border-[#263282]">
<div class="w-full px-4 lg:px-8 py-12">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
<div class="lg:col-span-4 flex flex-col gap-3">
<div class="flex items-center gap-3"><span class="text-[11px] font-mono text-[#38bdf8] uppercase tracking-widest font-semibold">KODE VERIFIKASI UNIK</span>
<span class="material-symbols-outlined text-[#38bdf8] text-sm">vpn_key</span></div>
<p class="text-xs text-slate-300 leading-relaxed max-w-sm">
            Ecosystem rental PlayStation modern berstandar turnamen. Pengalaman gaming terkurasi dengan unit PlayStation 5 &amp; PS4 Pro optimal, monitor 4K 144Hz, dan private suites.
          </p>
<div class="flex items-center gap-2 pt-1">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded bg-[#141a4e] border border-[#263282] text-emerald-400 text-[11px] font-mono">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#10b981]"></span>
              ONLINE 10:00 - 02:00 WIB
            </div>
</div>
</div>
<div class="lg:col-span-3 flex flex-col gap-2">
<span class="text-xs text-white font-semibold uppercase tracking-wider">Katalog Rental</span>
<p class="text-xs text-slate-300">PlayStation 5 Pro &amp; DualSense Edge Wireless</p>
<p class="text-xs text-slate-300">PlayStation 4 Pro Glacier White Setup</p>
<p class="text-xs text-slate-300">VR2 Immersive Combat Simulator</p>
<p class="text-xs text-slate-300">Aksesori: Headset Pulse 3D &amp; Racing Wheel</p>
</div>
<div class="lg:col-span-2 flex flex-col gap-2">
<span class="text-xs text-white font-semibold uppercase tracking-wider">Navigasi</span>
<a class="text-xs text-slate-300 hover:text-[#38bdf8] transition-colors" data-path="home" href="#">Beranda</a>
<a class="text-xs text-slate-300 hover:text-[#38bdf8] transition-colors" data-path="reservasi" href="#">Booking Station</a>
<a class="text-xs text-slate-300 hover:text-[#38bdf8] transition-colors" data-path="cara-bermain" href="#">Aturan &amp; Ketentuan</a>
<a class="text-xs text-slate-300 hover:text-[#38bdf8] transition-colors" data-path="tentang-kami" href="#">Lokasi Arena</a>
</div>
<div class="lg:col-span-3 flex flex-col gap-2">
<span class="text-xs text-white font-semibold uppercase tracking-wider">Arena Hub</span>
<p class="text-xs text-slate-300 leading-relaxed">Jl. Boulevard Gaming District No. 88, Senopati, Jakarta Selatan</p>
<p class="text-xs text-slate-300">Operational: Senin - Minggu (10:00 - 02:00 WIB)</p>
<div class="flex items-center gap-3 pt-2 text-[#38bdf8]">
<span class="material-symbols-outlined text-lg hover:text-white cursor-pointer transition-colors">sports_esports</span>
<span class="material-symbols-outlined text-lg hover:text-white cursor-pointer transition-colors">smart_display</span>
<span class="material-symbols-outlined text-lg hover:text-white cursor-pointer transition-colors">chat</span>
<span class="material-symbols-outlined text-lg hover:text-white cursor-pointer transition-colors">podcasts</span>
</div>
</div>
</div>
<div class="mt-8 pt-6 border-t border-[#263282] flex flex-col md:flex-row items-center justify-between gap-4 text-slate-400 text-xs">
<p class="">© 2025 PLAYORA Arena Gaming Interactive. All rights reserved.</p>
<div class="flex items-center gap-6">
<a class="hover:text-[#38bdf8] transition-colors" data-path="kebijakan-privasi" href="#">Kebijakan Privasi</a>
<a class="hover:text-[#38bdf8] transition-colors" data-path="syarat-layanan" href="#">Syarat Layanan</a>
</div>
</div>
</div>
</footer>




</body></html>