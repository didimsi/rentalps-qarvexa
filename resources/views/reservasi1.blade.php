<!DOCTYPE html><html class="dark" lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta content="web_standard" name="shell-type">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;family=JetBrains+Mono:wght@400;500;600&amp;display=swap" rel="stylesheet">
<style>
    @layer base {
      html, body { margin: 0; padding: 0; }
      body { overscroll-behavior: none; }
      main > :first-child { margin-top: 0 !important; }
      main > :last-child { margin-bottom: 0 !important; }
    }
    ::-webkit-scrollbar { display: none; }
    .glow-orange {
      box-shadow: 0 0 25px -4px rgba(255, 101, 37, 0.4), 0 0 10px -2px rgba(255, 122, 54, 0.3);
    }
    .glow-orange-sm {
      box-shadow: 0 0 16px -2px rgba(255, 101, 37, 0.35);
    }
    .glow-cyan-sm {
      box-shadow: 0 0 16px -2px rgba(0, 210, 255, 0.35);
    }
    .glass-card {
      background: linear-gradient(180deg, rgba(24, 32, 92, 0.85) 0%, rgba(18, 23, 69, 0.95) 100%);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
  </style>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "midnight": "#0e1338",
            "canvas-base": "#121745",
            "surface-dim": "#10143d",
            "surface-card": "#18205c",
            "surface-card-high": "#1f2973",
            "surface-elevated": "#25328c",
            "border-hairline": "#2a3780",
            "border-hairline-light": "#3b4ca6",
            "brand-orange": "#ff6525",
            "brand-orange-light": "#ff7a36",
            "neon-cyan": "#00d2ff",
            "cyan-soft": "#38bdf8",
            "on-background": "#f0f4ff",
            "on-surface-variant": "#a2adcf"
          },
          fontFamily: {
            "headline": ["Plus Jakarta Sans", "sans-serif"],
            "body": ["Inter", "sans-serif"],
            "mono": ["JetBrains Mono", "monospace"]
          }
        }
      }
    };
  </script>
</head>
<body class="bg-[#121745] font-body text-[#f0f4ff] antialiased selection:bg-[#ff6525] selection:text-white">
<!-- Header Navigation -->
<header class="fixed top-0 left-0 right-0 z-50 bg-[#121745]/90 backdrop-blur-md border-b border-[#2a3780]">
<div class="h-20 w-full px-4 sm:px-8 lg:px-12 flex items-center justify-between gap-4">
<div class="flex items-center gap-8">
<a class="flex items-center gap-3 group" data-path="home" href="#">
<img src="https://lh3.googleusercontent.com/aida/AEtjO1XpNegk89TYjJYiHIFnsNJ1RMLU7suEvJf5Lr5Q5nAwB-0dh-IWe1CmF9t4LWLRI4KDl1DU435QQnk79-5meMHPXgfpK4lA5haVJerb_bNk-UR1QfgWjVir90iAKBEGbmbgynGzhefPvUVAUE-Pet6ChhE_s1-xu4VP0wgKUizrxErufGEmigwjx0TVmzoKtee0NH5kksf2OUdNjfvr_4S75UV4tXGOT4FZ8cSClDafex6A9qHDbTrL0A" alt="QARVEXA Logo" class="h-8 w-auto object-contain rounded-md">
<span class="font-headline text-xl tracking-tight text-white font-extrabold uppercase">QARVEXA</span>
</a>
<nav class="hidden xl:flex items-center gap-1.5" data-active-classes="bg-[#1f2973] text-white px-3.5 py-2 rounded-lg border border-[#2a3780]">
<a class="font-body text-sm font-medium text-[#a2adcf] hover:text-white hover:bg-[#18205c] transition-all px-3.5 py-2 rounded-lg" data-path="home" href="#">Home</a>
<a aria-current="page" class="transition-all bg-[#1f2973] text-white font-semibold text-sm px-3.5 py-2 rounded-lg border border-[#ff6525]/60 shadow-sm" data-path="reservasi" href="#">Reservasi</a>
<a class="font-body text-sm font-medium text-[#a2adcf] hover:text-white hover:bg-[#18205c] transition-all px-3.5 py-2 rounded-lg" data-path="cara-bermain" href="#">Cara Bermain</a>
<a class="font-body text-sm font-medium text-[#a2adcf] hover:text-white hover:bg-[#18205c] transition-all px-3.5 py-2 rounded-lg" data-path="tentang-kami" href="#">Tentang Kami</a>
<a class="font-body text-sm font-medium text-[#a2adcf] hover:text-white hover:bg-[#18205c] transition-all px-3.5 py-2 rounded-lg" data-path="reservasi-saya" href="#">Reservasi Saya</a>
</nav>
</div>
<div class="flex items-center gap-3">
<a class="hidden sm:inline-flex items-center justify-center font-headline text-sm font-semibold bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:from-[#ff7a36] hover:to-[#ff8d52] text-white transition-all px-5 py-2.5 rounded-lg shadow-lg shadow-orange-600/30 active:scale-95" data-path="reservasi" href="#">Reservasi Sekarang</a>
<button aria-label="Notifications" class="relative p-2.5 rounded-lg bg-[#18205c] border border-[#2a3780] text-[#a2adcf] hover:text-white hover:border-[#3b4ca6] transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-[#ff6525] shadow-[0_0_8px_#ff6525]"></span>
</button>
<a class="flex items-center pl-1 group" data-path="profil-pengguna" href="#">
<img alt="Profile" class="w-9 h-9 rounded-full object-cover border-2 border-[#2a3780] group-hover:border-[#ff6525] transition-all" src="https://lh3.googleusercontent.com/aida/AEtjO1WxhxCjRyd-NxhdI6e6ieosLb0JzJ3SrpYcTKaZYzHzGfmdr1o1abcR4tMYjbPgWsAJVA-tdVSDt5ik0HaYAM2NW10zSZW9gsM3fI-JXctNTEz62zxyYFWRwWqgxHyXmHRq7fpFxYno3IqANgnsI33342wpm-GzTeS4HuDaWPevcr8SqykdP_MTbrppVJMrOMIQYBZIEb-WH8jm2ZFr2CSPepXEy9lD9RRTUIpmd0tpumEzbV0ukfoz">
</a>
</div>
</div>
</header>
<!-- Main Content -->
<main class="w-full pt-24 bg-[#121745] min-h-screen">
<div class="flex flex-col w-full">
<section class="relative w-full px-4 sm:px-8 lg:px-12 pt-6 pb-20">
<!-- Background ambient glow like ref image -->
<div class="absolute top-10 left-1/3 w-96 h-96 bg-[#25328c]/40 rounded-full blur-3xl pointer-events-none -z-0"></div>
<!-- Header Info Bar -->
<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 relative z-10">
<div>
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-[#2a3780] bg-[#18205c] text-[#00d2ff] font-mono text-xs uppercase tracking-wider mb-3">
<span class="w-2 h-2 rounded-full bg-[#00d2ff] animate-pulse shadow-[0_0_6px_#00d2ff]"></span>
              Direct Console Booking System
            </div>
<h1 class="font-headline text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Booking Station PlayStation</h1>
<p class="font-body text-sm sm:text-base text-[#a2adcf] mt-1.5">Pilih station, tentukan slot waktu real-time, dan kunci jadwal bermain Anda tanpa antre.</p>
</div>
<!-- Status Indicators -->
<div class="flex items-center gap-4 bg-[#18205c] px-4 py-2.5 rounded-xl border border-[#2a3780]">
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.6)]"></span>
<span class="font-body text-xs text-zinc-300 font-medium">Tersedia</span>
</div>
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-rose-500/80"></span>
<span class="font-body text-xs text-[#a2adcf]">Terisi</span>
</div>
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-[#ff6525] shadow-[0_0_10px_#ff6525]"></span>
<span class="font-body text-xs text-[#ffb28e] font-semibold">Pilihan Anda</span>
</div>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start relative z-10">
<!-- Left Column: Steps -->
<div class="lg:col-span-8 flex flex-col gap-6">
<!-- Step 01: Unit Selection -->
<div class="bg-[#18205c] rounded-2xl p-5 sm:p-7 border border-[#2a3780] flex flex-col gap-5 shadow-lg">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
<div class="flex items-center gap-3">
<span class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-[#ff6525] to-[#ff7a36] text-white font-headline text-sm font-bold shadow-md shadow-orange-600/30">01</span>
<div>
<h2 class="font-headline text-lg sm:text-xl text-white font-bold">Pilih Unit PlayStation</h2>
<p class="font-body text-xs sm:text-sm text-[#a2adcf]">Tentukan tipe hardware dan pilih booth yang siap digunakan.</p>
</div>
</div>
<!-- Console Type Toggle -->
<div class="inline-flex p-1 bg-[#10143d] rounded-xl border border-[#2a3780] self-start sm:self-auto" id="consoleTypeGroup">
<button class="px-4 py-1.5 font-headline text-xs sm:text-sm font-semibold rounded-lg bg-[#00d2ff] text-[#0e1338] transition-all flex items-center gap-1.5 shadow-sm shadow-cyan-400/30 font-bold" id="tabBtnPs5" onclick="switchTab('ps5')" type="button">
<span class="material-symbols-outlined text-[16px]">videogame_asset</span>
                    PS5 Pro / Disc (6 Unit)
                  </button>
<button class="px-4 py-1.5 font-headline text-xs sm:text-sm font-medium rounded-lg text-[#a2adcf] hover:text-white transition-all flex items-center gap-1.5" id="tabBtnPs4" onclick="switchTab('ps4')" type="button">
<span class="material-symbols-outlined text-[16px]">sports_esports</span>
                    PS4 Pro (4 Unit)
                  </button>
</div>
</div>
<!-- PS5 Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-1" id="gridPs5">
<!-- PS5-01 -->
<div class="station-card cursor-pointer p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/60 hover:bg-[#1a2366] transition-all flex flex-col justify-between h-52 group" onclick="selectUnit(this, 'PS5-01', 'PS5 Disc 4K OLED', 28000, 'VIP Suite Booth 1', 'Tersedia')">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-white tracking-tight group-hover:text-[#38bdf8] transition-colors">PS5-01</span>
<span class="font-mono text-[11px] text-[#a2adcf] uppercase block mt-0.5">VIP Booth 1</span>
</div>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-950/60 border border-emerald-800/60 text-emerald-400 font-mono text-[11px]">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span>
                      Tersedia
                    </span>
</div>
<div class="flex flex-col gap-2">
<div class="flex items-center gap-1.5 text-zinc-300 font-body text-xs">
<span class="material-symbols-outlined text-[16px] text-[#00d2ff]">tv</span>
<span class="">LG OLED C3 55" 120Hz</span>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#2a3780] text-xs">
<span class="text-[#a2adcf]">DualSense 2x</span>
<span class="font-mono font-semibold text-zinc-100">Rp28.000<span class="text-[#a2adcf] font-normal">/jam</span></span>
</div>
</div>
</div>
<!-- PS5-02 (Occupied) -->
<div class="station-card opacity-50 cursor-not-allowed p-4 rounded-xl bg-[#0c1033] border border-[#2a3780]/70 flex flex-col justify-between h-52">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-zinc-500 tracking-tight">PS5-02</span>
<span class="font-mono text-[11px] text-zinc-500 uppercase block mt-0.5">Regular Station</span>
</div>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-950/40 border border-rose-900/50 text-rose-400 font-mono text-[11px]">
<span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                      Terisi
                    </span>
</div>
<div class="bg-[#18205c] border border-[#2a3780] p-2 rounded-lg flex flex-col items-center gap-0.5 text-center">
<span class="font-mono text-[11px] text-rose-400 font-semibold">Sedang Bermain</span>
<span class="font-mono text-xs text-zinc-400">Hingga 18:30 WIB</span>
</div>
<div class="flex items-center justify-between text-zinc-500 font-body text-xs border-t border-[#2a3780]/50 pt-2">
<span class="">Sony Bravia 50"</span>
<span class="font-mono">Rp28.000/jam</span>
</div>
</div>
<!-- PS5-03 (Selected by default) -->
<div class="station-card cursor-pointer p-4 rounded-xl bg-[#1f2973] border-2 border-[#ff6525] glow-orange transition-all flex flex-col justify-between h-52 relative" id="defaultSelectedUnit" onclick="selectUnit(this, 'PS5-03', 'PlayStation 5 Disc Edition', 28000, 'VIP Gaming Booth 3', 'Terpilih')">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-white tracking-tight">PS5-03</span>
<span class="font-mono text-[11px] text-[#ffb28e] uppercase block mt-0.5">Sofa VIP Premium</span>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gradient-to-r from-[#ff6525] to-[#ff7a36] text-white font-mono text-[11px] font-bold shadow-[0_0_10px_rgba(255,101,37,0.5)]">
<span class="material-symbols-outlined text-[13px]">check_circle</span>
                      Dipilih
                    </span>
</div>
<div class="flex flex-col gap-2">
<div class="flex items-center gap-1.5 text-[#38bdf8] font-body text-xs">
<span class="material-symbols-outlined text-[16px] text-[#00d2ff]">weekend</span>
<span class="">Leather Recliner &amp; Ac Akustik</span>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#ff6525]/40 text-xs">
<span class="text-[#a2adcf]">DualSense Edge 2x</span>
<span class="font-mono font-bold text-white">Rp28.000<span class="text-[#ffb28e] font-normal">/jam</span></span>
</div>
</div>
</div>
<!-- PS5-04 -->
<div class="station-card cursor-pointer p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/60 hover:bg-[#1a2366] transition-all flex flex-col justify-between h-52 group" onclick="selectUnit(this, 'PS5-04', 'PlayStation 5 Disc Standard', 28000, 'Station 04 - Corner', 'Tersedia')">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-white tracking-tight group-hover:text-[#38bdf8] transition-colors">PS5-04</span>
<span class="font-mono text-[11px] text-[#a2adcf] uppercase block mt-0.5">Corner Space</span>
</div>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-950/60 border border-emerald-800/60 text-emerald-400 font-mono text-[11px]">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span>
                      Tersedia
                    </span>
</div>
<div class="flex flex-col gap-2">
<div class="flex items-center gap-1.5 text-zinc-300 font-body text-xs">
<span class="material-symbols-outlined text-[16px] text-[#00d2ff]">tv</span>
<span class="">Samsung QLED 55" Gaming</span>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#2a3780] text-xs">
<span class="text-[#a2adcf]">DualSense 2x</span>
<span class="font-mono font-semibold text-zinc-100">Rp28.000<span class="text-[#a2adcf] font-normal">/jam</span></span>
</div>
</div>
</div>
<!-- PS5-05 (Occupied) -->
<div class="station-card opacity-50 cursor-not-allowed p-4 rounded-xl bg-[#0c1033] border border-[#2a3780]/70 flex flex-col justify-between h-52">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-zinc-500 tracking-tight">PS5-05</span>
<span class="font-mono text-[11px] text-zinc-500 uppercase block mt-0.5">Booth Tengah</span>
</div>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-950/40 border border-rose-900/50 text-rose-400 font-mono text-[11px]">
<span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                      Terisi
                    </span>
</div>
<div class="bg-[#18205c] border border-[#2a3780] p-2 rounded-lg flex flex-col items-center gap-0.5 text-center">
<span class="font-mono text-[11px] text-rose-400 font-semibold">Sedang Bermain</span>
<span class="font-mono text-xs text-zinc-400">Hingga 17:15 WIB</span>
</div>
<div class="flex items-center justify-between text-zinc-500 font-body text-xs border-t border-[#2a3780]/50 pt-2">
<span class="">Sony Bravia 50"</span>
<span class="font-mono">Rp28.000/jam</span>
</div>
</div>
<!-- PS5-06 -->
<div class="station-card cursor-pointer p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/60 hover:bg-[#1a2366] transition-all flex flex-col justify-between h-52 group" onclick="selectUnit(this, 'PS5-06', 'PlayStation 5 Disc Arena', 28000, 'Station 06 - Racing Ready', 'Tersedia')">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-white tracking-tight group-hover:text-[#38bdf8] transition-colors">PS5-06</span>
<span class="font-mono text-[11px] text-[#a2adcf] uppercase block mt-0.5">Racing Ready</span>
</div>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-950/60 border border-emerald-800/60 text-emerald-400 font-mono text-[11px]">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span>
                      Tersedia
                    </span>
</div>
<div class="flex flex-col gap-2">
<div class="flex items-center gap-1.5 text-zinc-300 font-body text-xs">
<span class="material-symbols-outlined text-[16px] text-[#00d2ff]">sports_score</span>
<span class="">Cockpit Mount Ready</span>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#2a3780] text-xs">
<span class="text-[#a2adcf]">DualSense 2x</span>
<span class="font-mono font-semibold text-zinc-100">Rp28.000<span class="text-[#a2adcf] font-normal">/jam</span></span>
</div>
</div>
</div>
</div>
<!-- PS4 Grid -->
<div class="hidden grid-cols-1 sm:grid-cols-2 gap-4 pt-1" id="gridPs4">
<div class="station-card cursor-pointer p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/60 hover:bg-[#1a2366] transition-all flex flex-col justify-between h-44 group" onclick="selectUnit(this, 'PS4-01', 'PlayStation 4 Pro 1TB HDR', 18000, 'Station PS4 - Corner', 'Tersedia')">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-white tracking-tight group-hover:text-[#38bdf8] transition-colors">PS4-01</span>
<p class="font-mono text-[11px] text-[#a2adcf] uppercase mt-0.5">Pro HDR Studio</p>
</div>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-950/60 border border-emerald-800/60 text-emerald-400 font-mono text-[11px]">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                      Tersedia
                    </span>
</div>
<div class="flex items-center justify-between border-t border-[#2a3780] pt-2 text-xs">
<span class="text-[#a2adcf]">DualShock 4 x2</span>
<span class="font-mono font-semibold text-zinc-200">Rp18.000<span class="text-[#a2adcf] font-normal">/jam</span></span>
</div>
</div>
<div class="station-card opacity-50 cursor-not-allowed p-4 rounded-xl bg-[#0c1033] border border-[#2a3780]/70 flex flex-col justify-between h-44">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-zinc-500">PS4-02</span>
<p class="font-mono text-[11px] text-zinc-500 uppercase mt-0.5">Standard Bay</p>
</div>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-950/40 border border-rose-900/50 text-rose-400 font-mono text-[11px]">
<span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                      Terisi
                    </span>
</div>
<div class="bg-[#18205c] border border-[#2a3780] p-2 rounded-lg text-center font-mono text-xs text-rose-400">
                    Bermain hingga 16:45 WIB
                  </div>
</div>
<div class="station-card cursor-pointer p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/60 hover:bg-[#1a2366] transition-all flex flex-col justify-between h-44 group" onclick="selectUnit(this, 'PS4-03', 'PlayStation 4 Pro 1TB HDR', 18000, 'Station PS4 - Hub 3', 'Tersedia')">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-white tracking-tight group-hover:text-[#38bdf8] transition-colors">PS4-03</span>
<p class="font-mono text-[11px] text-[#a2adcf] uppercase mt-0.5">Pro Arena</p>
</div>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-950/60 border border-emerald-800/60 text-emerald-400 font-mono text-[11px]">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                      Tersedia
                    </span>
</div>
<div class="flex items-center justify-between border-t border-[#2a3780] pt-2 text-xs">
<span class="text-[#a2adcf]">DualShock 4 x2</span>
<span class="font-mono font-semibold text-zinc-200">Rp18.000<span class="text-[#a2adcf] font-normal">/jam</span></span>
</div>
</div>
<div class="station-card cursor-pointer p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/60 hover:bg-[#1a2366] transition-all flex flex-col justify-between h-44 group" onclick="selectUnit(this, 'PS4-04', 'PlayStation 4 Pro 1TB HDR', 18000, 'Station PS4 - Hub 4', 'Tersedia')">
<div class="flex items-start justify-between">
<div>
<span class="font-headline text-2xl font-extrabold text-white tracking-tight group-hover:text-[#38bdf8] transition-colors">PS4-04</span>
<p class="font-mono text-[11px] text-[#a2adcf] uppercase mt-0.5">Co-Op Cozy</p>
</div>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-950/60 border border-emerald-800/60 text-emerald-400 font-mono text-[11px]">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                      Tersedia
                    </span>
</div>
<div class="flex items-center justify-between border-t border-[#2a3780] pt-2 text-xs">
<span class="text-[#a2adcf]">DualShock 4 x2</span>
<span class="font-mono font-semibold text-zinc-200">Rp18.000<span class="text-[#a2adcf] font-normal">/jam</span></span>
</div>
</div>
</div>
</div>
<!-- Step 02: Schedule & Slots -->
<div class="bg-[#18205c] rounded-2xl p-5 sm:p-7 border border-[#2a3780] flex flex-col gap-5 shadow-lg">
<div class="flex items-center gap-3">
<span class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-[#ff6525] to-[#ff7a36] text-white font-headline text-sm font-bold shadow-md shadow-orange-600/30">02</span>
<div>
<h2 class="font-headline text-lg sm:text-xl text-white font-bold">Tentukan Jadwal Main</h2>
<p class="font-body text-xs sm:text-sm text-[#a2adcf]">Pilih tanggal dan slot jam mulai untuk mengunci stasiun konsol.</p>
</div>
</div>
<!-- Date Picker Chips -->
<div class="flex flex-col gap-2">
<label class="font-mono text-xs text-[#a2adcf] uppercase tracking-wider">Pilih Tanggal</label>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="datePickerContainer">
<button class="date-chip flex flex-col items-center py-3 px-3 rounded-xl bg-[#1f2973] border-2 border-[#ff6525] text-white font-semibold transition-all text-center glow-orange-sm" onclick="selectDate(this, 'Sabtu, 26 Oktober 2024')" type="button">
<span class="font-mono text-[10px] text-[#ffb28e] tracking-wider">HARI INI</span>
<span class="font-headline text-base sm:text-lg text-white font-bold my-0.5">26 Okt</span>
<span class="font-body text-xs text-orange-200">Sabtu</span>
</button>
<button class="date-chip flex flex-col items-center py-3 px-3 rounded-xl bg-[#10143d] border border-[#2a3780] text-zinc-200 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] transition-all text-center" onclick="selectDate(this, 'Minggu, 27 Oktober 2024')" type="button">
<span class="font-mono text-[10px] text-zinc-500 tracking-wider">BESOK</span>
<span class="font-headline text-base sm:text-lg text-zinc-200 font-bold my-0.5">27 Okt</span>
<span class="font-body text-xs text-zinc-400">Minggu</span>
</button>
<button class="date-chip flex flex-col items-center py-3 px-3 rounded-xl bg-[#10143d] border border-[#2a3780] text-zinc-200 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] transition-all text-center" onclick="selectDate(this, 'Senin, 28 Oktober 2024')" type="button">
<span class="font-mono text-[10px] text-zinc-500 tracking-wider">WEEKDAY</span>
<span class="font-headline text-base sm:text-lg text-zinc-200 font-bold my-0.5">28 Okt</span>
<span class="font-body text-xs text-zinc-400">Senin</span>
</button>
<button class="date-chip flex flex-col items-center py-3 px-3 rounded-xl bg-[#10143d] border border-[#2a3780] text-zinc-200 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] transition-all text-center" onclick="selectDate(this, 'Selasa, 29 Oktober 2024')" type="button">
<span class="font-mono text-[10px] text-zinc-500 tracking-wider">WEEKDAY</span>
<span class="font-headline text-base sm:text-lg text-zinc-200 font-bold my-0.5">29 Okt</span>
<span class="font-body text-xs text-zinc-400">Selasa</span>
</button>
</div>
</div>
<!-- Time Slots -->
<div class="flex flex-col gap-2 pt-2">
<div class="flex items-center justify-between">
<label class="font-mono text-xs text-[#a2adcf] uppercase tracking-wider">Jam Mulai Bermain</label>
<span class="font-mono text-xs text-emerald-400 flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span>
                    Sesi Berjalan Lancar
                  </span>
</div>
<div class="grid grid-cols-4 sm:grid-cols-8 gap-2" id="timeSlotContainer">
<button class="time-slot py-2 px-1 rounded-lg text-center bg-[#10143d] border border-[#2a3780] text-zinc-300 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] font-mono text-xs sm:text-sm font-medium transition-all" onclick="selectTime(this, '13:00')" type="button">13:00</button>
<button class="time-slot py-2 px-1 rounded-lg text-center bg-[#10143d] border border-[#2a3780] text-zinc-300 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] font-mono text-xs sm:text-sm font-medium transition-all" onclick="selectTime(this, '14:00')" type="button">14:00</button>
<button class="time-slot py-2 px-1 rounded-lg text-center bg-[#00d2ff] border border-[#00d2ff] text-[#0e1338] font-mono text-xs sm:text-sm font-bold shadow-md shadow-cyan-400/30" onclick="selectTime(this, '15:00')" type="button">15:00</button>
<button class="time-slot py-2 px-1 rounded-lg text-center bg-[#10143d] border border-[#2a3780] text-zinc-300 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] font-mono text-xs sm:text-sm font-medium transition-all" onclick="selectTime(this, '16:00')" type="button">16:00</button>
<button class="time-slot py-2 px-1 rounded-lg text-center bg-[#10143d] border border-[#2a3780] text-zinc-300 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] font-mono text-xs sm:text-sm font-medium transition-all" onclick="selectTime(this, '17:00')" type="button">17:00</button>
<button class="time-slot py-2 px-1 rounded-lg text-center bg-[#10143d] border border-[#2a3780] text-zinc-300 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] font-mono text-xs sm:text-sm font-medium transition-all" onclick="selectTime(this, '19:00')" type="button">19:00</button>
<button class="time-slot py-2 px-1 rounded-lg text-center bg-[#10143d] border border-[#2a3780] text-zinc-300 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] font-mono text-xs sm:text-sm font-medium transition-all" onclick="selectTime(this, '20:00')" type="button">20:00</button>
<button class="time-slot py-2 px-1 rounded-lg text-center bg-[#10143d] border border-[#2a3780] text-zinc-300 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] font-mono text-xs sm:text-sm font-medium transition-all" onclick="selectTime(this, '21:00')" type="button">21:00</button>
</div>
</div>
</div>
<!-- Step 03: Duration & Add-ons -->
<div class="bg-[#18205c] rounded-2xl p-5 sm:p-7 border border-[#2a3780] flex flex-col gap-5 shadow-lg">
<div class="flex items-center gap-3">
<span class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-[#ff6525] to-[#ff7a36] text-white font-headline text-sm font-bold shadow-md shadow-orange-600/30">03</span>
<div>
<h2 class="font-headline text-lg sm:text-xl text-white font-bold">Pilih Durasi &amp; Ekstra</h2>
<p class="font-body text-xs sm:text-sm text-[#a2adcf]">Paket multi-jam otomatis mendapatkan potongan promo arena.</p>
</div>
</div>
<!-- Duration Selector Cards -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="durationContainer">
<div class="duration-card cursor-pointer p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/50 hover:bg-[#1a2366] transition-all flex flex-col justify-between" onclick="selectDuration(this, 1, 0)">
<span class="font-mono text-xs text-[#a2adcf]">STANDARD</span>
<span class="font-headline text-2xl font-extrabold text-white my-1">1 Jam</span>
<span class="font-body text-xs text-zinc-500">Tanpa Diskon</span>
</div>
<div class="duration-card cursor-pointer p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/50 hover:bg-[#1a2366] transition-all flex flex-col justify-between" onclick="selectDuration(this, 2, 0)">
<span class="font-mono text-xs text-[#a2adcf]">DUO SESI</span>
<span class="font-headline text-2xl font-extrabold text-white my-1">2 Jam</span>
<span class="font-body text-xs text-[#38bdf8]">Free 1x Refill Drink</span>
</div>
<div class="duration-card cursor-pointer p-4 rounded-xl bg-[#1f2973] border-2 border-[#ff6525] glow-orange-sm transition-all flex flex-col justify-between relative overflow-hidden" onclick="selectDuration(this, 3, 9000)">
<div class="absolute top-0 right-0 bg-[#00d2ff] text-[#0e1338] font-mono text-[9px] px-2 py-0.5 rounded-bl uppercase font-bold tracking-wider">
                    Hemat 10%
                  </div>
<span class="font-mono text-xs text-[#ffb28e] font-bold">POPULER</span>
<span class="font-headline text-2xl font-extrabold text-white my-1">3 Jam</span>
<span class="font-mono text-xs text-emerald-400 font-semibold">Hemat Rp9.000</span>
</div>
<div class="duration-card cursor-pointer p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/50 hover:bg-[#1a2366] transition-all flex flex-col justify-between" onclick="selectDuration(this, 4, 15000)">
<span class="font-mono text-xs text-[#a2adcf]">MARATHON</span>
<span class="font-headline text-2xl font-extrabold text-white my-1">4 Jam</span>
<span class="font-mono text-xs text-emerald-400 font-semibold">Hemat Rp15.000</span>
</div>
</div>
<!-- Add-ons -->
<div class="flex flex-col gap-2 pt-2">
<span class="font-mono text-xs text-[#a2adcf] uppercase tracking-wider">Perlengkapan &amp; Add-Ons</span>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
<label class="flex items-center justify-between p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/50 hover:bg-[#1a2366] cursor-pointer transition-all group">
<div class="flex items-center gap-3">
<input class="w-4 h-4 rounded bg-[#1f2973] border-[#2a3780] text-[#ff6525] focus:ring-[#ff6525] focus:ring-offset-0 focus:ring-offset-transparent cursor-pointer" id="addonStick" onchange="toggleAddon('stick', 10000)" type="checkbox">
<div>
<span class="font-headline text-xs sm:text-sm font-semibold text-zinc-100 group-hover:text-[#38bdf8] transition-colors block">+1 Stick Controller Tambahan</span>
<span class="font-body text-xs text-[#a2adcf]">Bermain hingga 3 player co-op</span>
</div>
</div>
<span class="font-mono text-xs sm:text-sm font-bold text-[#ff7a36]">+Rp10.000</span>
</label>
<label class="flex items-center justify-between p-4 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#00d2ff]/50 hover:bg-[#1a2366] cursor-pointer transition-all group">
<div class="flex items-center gap-3">
<input class="w-4 h-4 rounded bg-[#1f2973] border-[#2a3780] text-[#ff6525] focus:ring-[#ff6525] focus:ring-offset-0 focus:ring-offset-transparent cursor-pointer" id="addonSnack" onchange="toggleAddon('snack', 15000)" type="checkbox">
<div>
<span class="font-headline text-xs sm:text-sm font-semibold text-zinc-100 group-hover:text-[#38bdf8] transition-colors block">Gamer Snack Combo</span>
<span class="font-body text-xs text-[#a2adcf]">French Fries + Premium Soda Can</span>
</div>
</div>
<span class="font-mono text-xs sm:text-sm font-bold text-[#ff7a36]">+Rp15.000</span>
</label>
</div>
</div>
</div>
</div>
<!-- Right Column: Sticky Summary -->
<div class="lg:col-span-4 lg:sticky lg:top-24">
<div class="glass-card rounded-2xl p-5 sm:p-7 border border-[#2a3780] shadow-2xl flex flex-col gap-5 relative overflow-hidden">
<div class="absolute -right-16 -top-16 w-48 h-48 bg-[#00d2ff]/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute -left-16 -bottom-16 w-48 h-48 bg-[#ff6525]/15 rounded-full blur-3xl pointer-events-none"></div>
<!-- Summary Header -->
<div class="flex items-center justify-between pb-3 border-b border-[#2a3780] relative z-10">
<div>
<span class="font-mono text-[11px] text-[#a2adcf] uppercase tracking-wider block">Ringkasan Reservasi</span>
<span class="inline-flex items-center gap-1 font-body text-xs text-[#00d2ff] font-semibold" id="summaryUnitBadge">VIP Gaming Booth</span>
</div>
<span class="font-headline text-3xl font-extrabold text-[#ff7a36] tracking-tight drop-shadow-[0_0_12px_rgba(255,101,37,0.4)]" id="summaryUnitCode">PS5-03</span>
</div>
<!-- Unit Details Info -->
<div class="bg-[#10143d]/90 border border-[#2a3780] p-4 rounded-xl flex flex-col gap-3 relative z-10">
<div class="flex items-center justify-between font-body text-xs sm:text-sm">
<span class="text-[#a2adcf] flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-[#00d2ff]">sports_esports</span>
                    Tipe Unit
                  </span>
<span class="text-zinc-100 font-semibold text-right" id="summaryUnitName">PlayStation 5 Disc Edition</span>
</div>
<div class="flex items-center justify-between font-body text-xs sm:text-sm">
<span class="text-[#a2adcf] flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-[#00d2ff]">calendar_today</span>
                    Tanggal
                  </span>
<span class="text-zinc-100 font-semibold text-right" id="summaryDate">Sabtu, 26 Oktober 2024</span>
</div>
<div class="flex items-center justify-between font-body text-xs sm:text-sm">
<span class="text-[#a2adcf] flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-[#00d2ff]">schedule</span>
                    Sesi Main
                  </span>
<span class="text-zinc-100 font-semibold text-right" id="summaryTime">15:00 - 18:00 WIB (3 Jam)</span>
</div>
</div>
<!-- Price Breakdown -->
<div class="flex flex-col gap-2.5 font-body text-xs sm:text-sm relative z-10">
<div class="flex items-center justify-between">
<span class="text-[#a2adcf]" id="summaryRateLabel">Tarif Rental (Rp28.000 x 3 jam)</span>
<span class="text-zinc-200 font-mono" id="summaryBasePrice">Rp84.000</span>
</div>
<div class="flex items-center justify-between" id="summaryAddonsRow" style="display: none;">
<span class="text-[#a2adcf]">Add-ons Tambahan</span>
<span class="text-[#ffb28e] font-mono" id="summaryAddonsPrice">Rp0</span>
</div>
<div class="flex items-center justify-between text-emerald-400 font-medium" id="summaryDiscountRow">
<span class="flex items-center gap-1">Diskon Promo Paket (3 Jam)</span>
<span class="font-mono font-semibold" id="summaryDiscountPrice">-Rp9.000</span>
</div>
<div class="flex items-center justify-between text-[#a2adcf]">
<span class="">Biaya Layanan &amp; Konsol Setup</span>
<span class="font-mono text-zinc-300">Rp2.000</span>
</div>
<div class="h-px w-full bg-[#2a3780] my-1"></div>
<div class="flex items-baseline justify-between pt-1">
<div>
<span class="font-headline text-xs uppercase block font-bold text-zinc-300 tracking-wider">Total Pembayaran</span>
<span class="font-mono text-[10px] text-[#a2adcf]">Sudah termasuk PPN 11%</span>
</div>
<span class="font-headline text-2xl sm:text-3xl font-extrabold text-white" id="summaryGrandTotal">Rp77.000</span>
</div>
</div>
<!-- Payment Method Selector -->
<div class="flex flex-col gap-2 pt-1 relative z-10">
<label class="font-mono text-[11px] text-[#a2adcf] uppercase tracking-wider">Metode Pembayaran</label>
<div class="grid grid-cols-3 gap-2">
<button class="payment-btn p-2 rounded-xl bg-[#1f2973] border-2 border-[#ff6525] glow-orange-sm transition-all text-center flex flex-col items-center gap-1" onclick="selectPayment(this)" type="button">
<span class="material-symbols-outlined text-[18px] text-[#ff7a36]">qr_code_2</span>
<span class="font-mono text-[11px] text-white font-bold">QRIS Instant</span>
</button>
<button class="payment-btn p-2 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#ff6525]/40 transition-all text-center flex flex-col items-center gap-1" onclick="selectPayment(this)" type="button">
<span class="material-symbols-outlined text-[18px] text-[#a2adcf]">account_balance</span>
<span class="font-mono text-[11px] text-[#a2adcf]">Virtual Acc</span>
</button>
<button class="payment-btn p-2 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#ff6525]/40 transition-all text-center flex flex-col items-center gap-1" onclick="selectPayment(this)" type="button">
<span class="material-symbols-outlined text-[18px] text-[#a2adcf]">wallet</span>
<span class="font-mono text-[11px] text-[#a2adcf]">E-Wallet</span>
</button>
</div>
</div>
<!-- CTA Button -->
<button class="w-full mt-1 py-3.5 px-6 rounded-xl bg-gradient-to-r from-[#ff6525] via-[#ff7a36] to-[#ff8d52] hover:from-[#ff7a36] hover:to-[#ffa066] text-white font-headline text-sm sm:text-base font-bold flex items-center justify-center gap-2.5 transition-all shadow-lg shadow-orange-600/35 hover:shadow-orange-600/50 active:scale-98" onclick="triggerCheckoutModal()" type="button">
<span class="">Konfirmasi Reservasi</span>
<span class="material-symbols-outlined text-[20px]">sports_esports</span>
</button>
<div class="flex items-start gap-2.5 p-3 rounded-xl bg-[#10143d] border border-[#2a3780] text-[#a2adcf] font-body text-[11px] leading-relaxed relative z-10">
<span class="material-symbols-outlined text-[16px] text-emerald-400 flex-shrink-0 mt-0.5">verified_user</span>
<span class="">Garansi unit steril dengan controller bersih alkohol. Stasiun di-hold maksimal 15 menit dari jadwal booking.</span>
</div>
</div>
</div>
</div>
</section>
<!-- Checkout Success Modal -->
<div class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/80 backdrop-blur-md p-4" id="checkoutSuccessModal">
<div class="bg-[#18205c] rounded-2xl p-6 sm:p-8 max-w-md w-full border border-[#ff6525]/50 glow-orange flex flex-col items-center text-center gap-5 shadow-2xl animate-in fade-in duration-200">
<div class="w-16 h-16 rounded-full bg-orange-950/70 border border-[#ff6525]/60 text-[#ff7a36] flex items-center justify-center shadow-[0_0_20px_rgba(255,101,37,0.4)]">
<span class="material-symbols-outlined text-[36px]">check_circle</span>
</div>
<div>
<h3 class="font-headline text-xl sm:text-2xl text-white font-bold">Reservasi Siap Diverifikasi!</h3>
<p class="font-body text-xs sm:text-sm text-[#a2adcf] mt-1.5 leading-relaxed">Kode booking telah diterbitkan untuk stasiun <span class="text-[#ff7a36] font-bold" id="modalStationCode">PS5-03</span>. Silakan tunjukkan QR pada resepsionis arena.</p>
</div>
<div class="p-5 bg-[#10143d] border border-[#2a3780] rounded-xl w-full flex items-center justify-center">
<div class="w-40 h-40 bg-[#18205c] border border-[#3b4ca6] rounded-lg flex flex-col items-center justify-center text-[#00d2ff]">
<span class="material-symbols-outlined text-[64px]">qr_code</span>
<span class="font-mono text-[10px] tracking-widest uppercase mt-1 text-[#a2adcf]">QARVEXA-2610-03</span>
</div>
</div>
<div class="flex items-center justify-between w-full text-zinc-200 font-body text-sm bg-[#10143d] border border-[#2a3780] px-4 py-3 rounded-xl">
<span class="text-[#a2adcf]">Total Tagihan</span>
<span class="font-headline text-lg text-[#ff7a36] font-bold" id="modalTotal">Rp77.000</span>
</div>
<button class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:from-[#ff7a36] hover:to-[#ffa066] text-white font-headline text-sm font-semibold transition-all shadow-md shadow-orange-600/30" onclick="closeCheckoutModal()" type="button">Selesai &amp; Lihat Tiket</button>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="w-full bg-[#0d1033] border-t border-[#2a3780]">
<div class="w-full px-4 sm:px-8 lg:px-12 py-16">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
<div class="lg:col-span-4 flex flex-col gap-4">
<div class="flex items-center gap-3">
<img src="https://lh3.googleusercontent.com/aida/AEtjO1XpNegk89TYjJYiHIFnsNJ1RMLU7suEvJf5Lr5Q5nAwB-0dh-IWe1CmF9t4LWLRI4KDl1DU435QQnk79-5meMHPXgfpK4lA5haVJerb_bNk-UR1QfgWjVir90iAKBEGbmbgynGzhefPvUVAUE-Pet6ChhE_s1-xu4VP0wgKUizrxErufGEmigwjx0TVmzoKtee0NH5kksf2OUdNjfvr_4S75UV4tXGOT4FZ8cSClDafex6A9qHDbTrL0A" alt="QARVEXA Logo" class="h-8 w-auto object-contain rounded-md">
<span class="font-headline text-xl text-white font-extrabold tracking-tight uppercase">QARVEXA</span>
</div>
<p class="font-body text-sm text-[#a2adcf] max-w-sm leading-relaxed">Ecosystem rental PlayStation modern berstandar turnamen. Pengalaman gaming ultra-imersif dengan unit PlayStation 5 Pro &amp; PS4 Pro terawat optimal, monitor 4K 144Hz, dan private VIP suites.</p>
<div class="flex items-center gap-3 pt-1">
<div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#18205c] border border-[#2a3780] text-emerald-400 font-mono text-xs">
<span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span>ONLINE 10:00 - 02:00 WIB
            </div>
</div>
</div>
<div class="lg:col-span-3 flex flex-col gap-2.5">
<span class="font-mono text-xs text-white font-bold uppercase tracking-wider mb-1">Katalog Rental</span>
<p class="font-body text-xs sm:text-sm text-[#a2adcf]">PlayStation 5 Pro &amp; DualSense Edge Wireless</p>
<p class="font-body text-xs sm:text-sm text-[#a2adcf]">PlayStation 4 Pro Glacier White Setup</p>
<p class="font-body text-xs sm:text-sm text-[#a2adcf]">VR2 Immersive Combat Simulator</p>
<p class="font-body text-xs sm:text-sm text-[#a2adcf]">Aksesori: Headset Pulse 3D &amp; Racing Wheel</p>
</div>
<div class="lg:col-span-2 flex flex-col gap-2.5">
<span class="font-mono text-xs text-white font-bold uppercase tracking-wider mb-1">Navigasi</span>
<a class="font-body text-xs sm:text-sm text-[#a2adcf] hover:text-[#00d2ff] transition-colors" data-path="home" href="#">Beranda</a>
<a class="font-body text-xs sm:text-sm text-[#a2adcf] hover:text-[#00d2ff] transition-colors" data-path="reservasi" href="#">Booking Station</a>
<a class="font-body text-xs sm:text-sm text-[#a2adcf] hover:text-[#00d2ff] transition-colors" data-path="cara-bermain" href="#">Aturan &amp; Ketentuan</a>
<a class="font-body text-xs sm:text-sm text-[#a2adcf] hover:text-[#00d2ff] transition-colors" data-path="tentang-kami" href="#">Lokasi Arena</a>
</div>
<div class="lg:col-span-3 flex flex-col gap-2.5">
<span class="font-mono text-xs text-white font-bold uppercase tracking-wider mb-1">Arena Hub</span>
<p class="font-body text-xs sm:text-sm text-[#a2adcf]">Jl. Boulevard Gaming District No. 88, Senopati, Jakarta Selatan</p>
<p class="font-body text-xs sm:text-sm text-[#a2adcf]">Operational: Senin - Minggu (10:00 - 02:00 WIB)</p>
<div class="flex items-center gap-4 pt-2 text-[#a2adcf]">
<span class="material-symbols-outlined hover:text-[#ff6525] cursor-pointer transition-colors text-[20px]">sports_esports</span>
<span class="material-symbols-outlined hover:text-[#ff6525] cursor-pointer transition-colors text-[20px]">smart_display</span>
<span class="material-symbols-outlined hover:text-[#ff6525] cursor-pointer transition-colors text-[20px]">chat</span>
<span class="material-symbols-outlined hover:text-[#ff6525] cursor-pointer transition-colors text-[20px]">podcasts</span>
</div>
</div>
</div>
<div class="mt-14 pt-8 border-t border-[#2a3780] flex flex-col md:flex-row items-center justify-between gap-4 text-[#a2adcf]">
<p class="font-body text-xs sm:text-sm">© 2025 QARVEXA Arena Gaming Interactive. All rights reserved.</p>
<div class="flex items-center gap-6 font-body text-xs sm:text-sm">
<a class="hover:text-white transition-colors" data-path="kebijakan-privasi" href="#">Kebijakan Privasi</a>
<a class="hover:text-white transition-colors" data-path="syarat-layanan" href="#">Syarat Layanan</a>
</div>
</div>
</div>
</footer>
<script>
    let bookingState = {
      unitCode: 'PS5-03',
      unitName: 'PlayStation 5 Disc Edition',
      hourlyRate: 28000,
      unitBadge: 'VIP Gaming Booth',
      date: 'Sabtu, 26 Oktober 2024',
      startTime: '15:00',
      duration: 3,
      discount: 9000,
      serviceFee: 2000,
      stickAddon: 0,
      snackAddon: 0
    };

    function switchTab(type) {
      const btnPs5 = document.getElementById('tabBtnPs5');
      const btnPs4 = document.getElementById('tabBtnPs4');
      const gridPs5 = document.getElementById('gridPs5');
      const gridPs4 = document.getElementById('gridPs4');

      if (type === 'ps5') {
        btnPs5.className = 'px-4 py-1.5 font-headline text-xs sm:text-sm font-semibold rounded-lg bg-[#00d2ff] text-[#0e1338] transition-all flex items-center gap-1.5 shadow-sm shadow-cyan-400/30 font-bold';
        btnPs4.className = 'px-4 py-1.5 font-headline text-xs sm:text-sm font-medium rounded-lg text-[#a2adcf] hover:text-white transition-all flex items-center gap-1.5';
        gridPs5.classList.remove('hidden');
        gridPs4.classList.add('hidden');
      } else {
        btnPs4.className = 'px-4 py-1.5 font-headline text-xs sm:text-sm font-semibold rounded-lg bg-[#00d2ff] text-[#0e1338] transition-all flex items-center gap-1.5 shadow-sm shadow-cyan-400/30 font-bold';
        btnPs5.className = 'px-4 py-1.5 font-headline text-xs sm:text-sm font-medium rounded-lg text-[#a2adcf] hover:text-white transition-all flex items-center gap-1.5';
        gridPs4.classList.remove('hidden');
        gridPs5.classList.add('hidden');
        gridPs4.classList.add('grid');
      }
    }

    function selectUnit(element, code, name, rate, badge, status) {
      if (status === 'Terisi') return;

      document.querySelectorAll('.station-card').forEach(card => {
        if (!card.classList.contains('cursor-not-allowed')) {
          card.classList.remove('border-2', 'border-[#ff6525]', 'bg-[#1f2973]', 'glow-orange');
          card.classList.add('bg-[#10143d]', 'border', 'border-[#2a3780]');
          const badgeElem = card.querySelector('.font-mono.text-\\[11px\\].font-bold');
          if (badgeElem) {
            badgeElem.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-950/60 border border-emerald-800/60 text-emerald-400 font-mono text-[11px]';
            badgeElem.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span> Tersedia';
          }
        }
      });

      element.classList.remove('bg-[#10143d]', 'border', 'border-[#2a3780]');
      element.classList.add('bg-[#1f2973]', 'border-2', 'border-[#ff6525]', 'glow-orange');

      const badgeElem = element.querySelector('.font-mono.text-\\[11px\\]');
      if (badgeElem && !badgeElem.classList.contains('text-[#a2adcf]')) {
        badgeElem.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gradient-to-r from-[#ff6525] to-[#ff7a36] text-white font-mono text-[11px] font-bold shadow-[0_0_10px_rgba(255,101,37,0.5)]';
        badgeElem.innerHTML = '<span class="material-symbols-outlined text-[13px]">check_circle</span> Dipilih';
      }

      bookingState.unitCode = code;
      bookingState.unitName = name;
      bookingState.hourlyRate = rate;
      bookingState.unitBadge = badge;

      updateSummary();
    }

    function selectDate(element, dateStr) {
      document.querySelectorAll('.date-chip').forEach(chip => {
        chip.className = 'date-chip flex flex-col items-center py-3 px-3 rounded-xl bg-[#10143d] border border-[#2a3780] text-zinc-200 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] transition-all text-center';
        const topLabel = chip.querySelector('span:first-child');
        const middleLabel = chip.querySelector('span:nth-child(2)');
        const bottomLabel = chip.querySelector('span:last-child');
        if (topLabel) topLabel.className = 'font-mono text-[10px] text-zinc-500 tracking-wider';
        if (middleLabel) middleLabel.className = 'font-headline text-base sm:text-lg text-zinc-200 font-bold my-0.5';
        if (bottomLabel) bottomLabel.className = 'font-body text-xs text-zinc-400';
      });

      element.className = 'date-chip flex flex-col items-center py-3 px-3 rounded-xl bg-[#1f2973] border-2 border-[#ff6525] text-white font-semibold transition-all text-center glow-orange-sm';
      const topLabel = element.querySelector('span:first-child');
      const middleLabel = element.querySelector('span:nth-child(2)');
      const bottomLabel = element.querySelector('span:last-child');
      if (topLabel) topLabel.className = 'font-mono text-[10px] text-[#ffb28e] tracking-wider';
      if (middleLabel) middleLabel.className = 'font-headline text-base sm:text-lg text-white font-bold my-0.5';
      if (bottomLabel) bottomLabel.className = 'font-body text-xs text-orange-200';

      bookingState.date = dateStr;
      updateSummary();
    }

    function selectTime(element, timeStr) {
      document.querySelectorAll('.time-slot').forEach(slot => {
        slot.className = 'time-slot py-2 px-1 rounded-lg text-center bg-[#10143d] border border-[#2a3780] text-zinc-300 hover:border-[#00d2ff]/50 hover:bg-[#1a2366] font-mono text-xs sm:text-sm font-medium transition-all';
      });
      element.className = 'time-slot py-2 px-1 rounded-lg text-center bg-[#00d2ff] border border-[#00d2ff] text-[#0e1338] font-mono text-xs sm:text-sm font-bold shadow-md shadow-cyan-400/30';
      bookingState.startTime = timeStr;
      updateSummary();
    }

    function selectDuration(element, hours, discount) {
      document.querySelectorAll('.duration-card').forEach(card => {
        card.classList.remove('border-2', 'border-[#ff6525]', 'bg-[#1f2973]', 'glow-orange-sm');
        card.classList.add('bg-[#10143d]', 'border', 'border-[#2a3780]');
      });
      element.classList.remove('bg-[#10143d]', 'border', 'border-[#2a3780]');
      element.classList.add('bg-[#1f2973]', 'border-2', 'border-[#ff6525]', 'glow-orange-sm');

      bookingState.duration = hours;
      bookingState.discount = discount;
      updateSummary();
    }

    function toggleAddon(type, price) {
      if (type === 'stick') {
        const isChecked = document.getElementById('addonStick').checked;
        bookingState.stickAddon = isChecked ? price : 0;
      } else if (type === 'snack') {
        const isChecked = document.getElementById('addonSnack').checked;
        bookingState.snackAddon = isChecked ? price : 0;
      }
      updateSummary();
    }

    function selectPayment(element) {
      document.querySelectorAll('.payment-btn').forEach(btn => {
        btn.className = 'payment-btn p-2 rounded-xl bg-[#10143d] border border-[#2a3780] hover:border-[#ff6525]/40 transition-all text-center flex flex-col items-center gap-1';
        const text = btn.querySelector('span:last-child');
        const icon = btn.querySelector('span:first-child');
        if (text) text.className = 'font-mono text-[11px] text-[#a2adcf]';
        if (icon) icon.className = 'material-symbols-outlined text-[18px] text-[#a2adcf]';
      });

      element.className = 'payment-btn p-2 rounded-xl bg-[#1f2973] border-2 border-[#ff6525] glow-orange-sm transition-all text-center flex flex-col items-center gap-1';
      const activeText = element.querySelector('span:last-child');
      const activeIcon = element.querySelector('span:first-child');
      if (activeText) activeText.className = 'font-mono text-[11px] text-white font-bold';
      if (activeIcon) activeIcon.className = 'material-symbols-outlined text-[18px] text-[#ff7a36]';
    }

    function formatRp(num) {
      return 'Rp' + num.toLocaleString('id-ID');
    }

    function updateSummary() {
      document.getElementById('summaryUnitCode').textContent = bookingState.unitCode;
      document.getElementById('summaryUnitBadge').textContent = bookingState.unitBadge;
      document.getElementById('summaryUnitName').textContent = bookingState.unitName;
      document.getElementById('summaryDate').textContent = bookingState.date;

      const startH = parseInt(bookingState.startTime.split(':')[0], 10);
      const endH = startH + bookingState.duration;
      const endHStr = (endH < 10 ? '0' : '') + endH + ':00';
      document.getElementById('summaryTime').textContent = `${bookingState.startTime} - ${endHStr} WIB (${bookingState.duration} Jam)`;

      const basePrice = bookingState.hourlyRate * bookingState.duration;
      document.getElementById('summaryRateLabel').textContent = `Tarif Rental (${formatRp(bookingState.hourlyRate)} x ${bookingState.duration} jam)`;
      document.getElementById('summaryBasePrice').textContent = formatRp(basePrice);

      const addonsTotal = bookingState.stickAddon + bookingState.snackAddon;
      const addonsRow = document.getElementById('summaryAddonsRow');
      if (addonsTotal > 0) {
        addonsRow.style.display = 'flex';
        document.getElementById('summaryAddonsPrice').textContent = '+' + formatRp(addonsTotal);
      } else {
        addonsRow.style.display = 'none';
      }

      const discountRow = document.getElementById('summaryDiscountRow');
      if (bookingState.discount > 0) {
        discountRow.style.display = 'flex';
        document.getElementById('summaryDiscountPrice').textContent = '-' + formatRp(bookingState.discount);
      } else {
        discountRow.style.display = 'none';
      }

      const grandTotal = basePrice + addonsTotal - bookingState.discount + bookingState.serviceFee;
      document.getElementById('summaryGrandTotal').textContent = formatRp(grandTotal);
    }

    function triggerCheckoutModal() {
      const modal = document.getElementById('checkoutSuccessModal');
      document.getElementById('modalStationCode').textContent = bookingState.unitCode;
      document.getElementById('modalTotal').textContent = document.getElementById('summaryGrandTotal').textContent;
      modal.classList.remove('hidden');
    }

    function closeCheckoutModal() {
      document.getElementById('checkoutSuccessModal').classList.add('hidden');
    }
  </script>


</body></html>