<!DOCTYPE html><html class="dark" lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>QARVEXA — Rental PlayStation Modern &amp; Reservasi Online</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=JetBrains+Mono:wght@400;500;600&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<style>
    @layer base {
      html, body {
        margin: 0;
        padding: 0;
        background-color: #10143d;
        color: #cbd5e1;
      }
    }
  </style>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "surface-dim": "#0c0f32",
            "surface": "#121745",
            "surface-card": "#181f5c",
            "surface-card-subtle": "#1d256e",
            "surface-card-high": "#242e82",
            "surface-border": "#2c398e",
            "surface-border-subtle": "#202a6c",
            "brand-orange": "#ff6525",
            "brand-orange-hover": "#ff7a36",
            "accent-cyan": "#38bdf8",
            "accent-cyan-bright": "#00d2ff",
            "on-surface": "#ffffff",
            "on-surface-muted": "#cbd5e1",
            "on-surface-subtle": "#94a3b8"
          },
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'sans-serif'],
            headline: ['Outfit', 'sans-serif'],
            mono: ['JetBrains Mono', 'monospace']
          },
          boxShadow: {
            'glow-orange-sm': '0 0 15px -2px rgba(255, 101, 37, 0.35)',
            'glow-orange-md': '0 0 25px -3px rgba(255, 101, 37, 0.45)',
            'glow-orange-lg': '0 0 40px -4px rgba(255, 122, 54, 0.55)',
            'glow-cyan-sm': '0 0 15px -3px rgba(56, 189, 248, 0.35)',
            'glow-cyan-md': '0 0 25px -4px rgba(0, 210, 255, 0.4)',
          }
        }
      }
    };
  </script>
</head>
<body class="bg-[#10143d] font-sans text-[#cbd5e1] antialiased selection:bg-[#ff6525] selection:text-white">
<!-- Slim Airy Navbar with Rich Indigo & Cyan Accent -->
<header class="fixed top-0 left-0 right-0 z-50 bg-[#10143d]/90 backdrop-blur-md border-b border-[#2a378d]/80">
<div class="max-w-6xl mx-auto h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
<div class="flex items-center gap-10">
<a class="flex items-center gap-3 group" data-path="home" href="#">
<img src="{{ asset('images/QARVEXA-logo.png') }}" alt="QARVEXA Logo" class="h-8 w-auto object-contain rounded-md">
<span class="font-headline font-bold text-base tracking-wider text-white uppercase flex items-center gap-1.5">
          QARVEXA
          <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#38bdf8] shadow-[0_0_8px_#38bdf8] animate-pulse"></span>
</span>
</a>
<nav class="hidden md:flex items-center gap-7 text-xs font-medium tracking-wide">
<a class="text-white hover:text-[#38bdf8] transition-colors" data-path="home" href="#">Beranda</a>
<a class="text-slate-300 hover:text-[#38bdf8] transition-colors" href="#unit-tarif">Unit &amp; Tarif</a>
<a class="text-slate-300 hover:text-[#38bdf8] transition-colors" href="#cara-kerja">Cara Bermain</a>
<a class="text-slate-300 hover:text-[#38bdf8] transition-colors" href="#lokasi">Lokasi &amp; Jam</a>
</nav>
</div>
<div class="flex items-center gap-3.5">
<div class="hidden sm:flex items-center gap-2 pr-2 border-r border-[#2a378d]">
<div class="w-7 h-7 rounded-full overflow-hidden border border-[#38bdf8]/50 shadow-glow-cyan-sm">
<img alt="User Avatar Profile" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida/AEtjO1WxhxCjRyd-NxhdI6e6ieosLb0JzJ3SrpYcTKaZYzHzGfmdr1o1abcR4tMYjbPgWsAJVA-tdVSDt5ik0HaYAM2NW10zSZW9gsM3fI-JXctNTEz62zxyYFWRwWqgxHyXmHRq7fpFxYno3IqANgnsI33342wpm-GzTeS4HuDaWPevcr8SqykdP_MTbrppVJMrOMIQYBZIEb-WH8jm2ZFr2CSPepXEy9lD9RRTUIpmd0tpumEzbV0ukfoz">
</div>
<span class="text-[11px] font-mono text-[#7bd0ff] font-medium">VIP Lounge</span>
</div>
<a class="inline-flex items-center justify-center text-xs font-semibold bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:from-[#ff7a36] hover:to-[#ff8d4d] text-white px-4 py-2 rounded-full transition-all shadow-glow-orange-sm hover:shadow-glow-orange-md" data-path="reservasi" href="#">
          Reservasi Online
        </a>
</div>
</div>
</header>
<main class="w-full pt-16">
<!-- Hero Section -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20 pb-16 relative">
<!-- Ambient Indigo & Sky Blue Glows -->
<div class="absolute top-10 left-1/4 w-96 h-96 bg-[#2a378d]/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
<div class="absolute top-20 right-1/4 w-96 h-96 bg-[#38bdf8]/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
<!-- Headline & Left Content -->
<div class="lg:col-span-7 flex flex-col items-start">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-[#38bdf8]/40 bg-[#181f5c]/90 text-[11px] font-mono text-[#7bd0ff] mb-6 shadow-glow-cyan-sm">
<span class="w-1.5 h-1.5 rounded-full bg-[#00d2ff] animate-ping"></span>
<span class="">Esports Lounge • 16 Station PS5 &amp; PS4 Pro</span>
</div>
<h1 class="font-headline text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-white tracking-tight leading-[1.18] mb-4">
            Main Lebih Mudah,<br>
<span class="text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#7bd0ff] to-[#ff9866]">Reservasi Lebih Cepat.</span>
</h1>
<p class="text-[#cbd5e1] text-sm sm:text-base leading-relaxed max-w-lg mb-8">
            Nikmati setup konsol PlayStation 5 &amp; PS4 Pro terlengkap dengan layar 4K 120Hz OLED, controller steril siap pakai, sofa ergonomis, dan suasana RGB premium ber-AC.
          </p>
<div class="flex flex-wrap items-center gap-3.5 w-full sm:w-auto">
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-xs font-semibold bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:from-[#ff7a36] hover:to-[#ff8d4d] text-white px-6 py-3 rounded-full transition-all shadow-glow-orange-md hover:shadow-glow-orange-lg transform hover:-translate-y-0.5" data-path="reservasi" href="#">
<span class="">Pilih Unit &amp; Booking</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-xs font-medium border border-[#2a378d] hover:border-[#38bdf8]/50 bg-[#181f5c]/70 hover:bg-[#1d256e] text-slate-100 px-5 py-3 rounded-full transition-colors" href="#unit-tarif">
<span class="">Lihat Unit &amp; Tarif</span>
</a>
</div>
<div class="mt-10 pt-6 border-t border-[#2a378d]/80 w-full flex flex-wrap items-center gap-6 text-xs text-[#94a3b8]">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">verified</span>
<span class="text-slate-200">100% Game Original</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">clean_hands</span>
<span class="text-slate-200">Sanitasi UV DualSense</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">schedule</span>
<span class="text-slate-200">Jadwal Pasti Terkunci</span>
</div>
</div>
</div>
<!-- Right Preview Showcase -->
<div class="lg:col-span-5">
<div class="rounded-2xl border border-[#2a378d] bg-[#181f5c]/80 p-2.5 shadow-glow-cyan-sm hover:border-[#38bdf8]/50 transition-colors">
<div class="relative w-full h-[330px] rounded-xl overflow-hidden bg-[#0c0f32]">
<img alt="Setup Gaming Arena QARVEXA PlayStation" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrIuZgmxmiH5E7oXFidCWy1JPrN9WXEe9_oUZaqXY_eUniMWEARe1GjXUiBPScH5UI-dmSRYBcVrjkf7TFUTd5PtuZjd4t7_8FXJhagah5LRwM9cX4RI6TwtHBYcbKRc83BK8GyFUhTC5ORE1_a8juK2cbt-8KPBb6anvYLl0SGPbljcaNC0Ov3VPQYf7A0gBtizwuGMX0uTA6MneWCq3QNkLnjHn4jPqavuk6n6XJHNXwrOmnPn0">
<div class="absolute inset-0 bg-gradient-to-t from-[#0c0f32]/95 via-[#10143d]/30 to-transparent"></div>
<div class="absolute bottom-3 left-3 right-3 p-3.5 rounded-xl bg-[#121745]/95 border border-[#38bdf8]/30 backdrop-blur-md flex items-center justify-between text-xs">
<div>
<div class="text-white font-semibold flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-[#00d2ff] shadow-[0_0_8px_#00d2ff]"></span>
                    Station PS5 Private
                  </div>
<div class="text-[11px] text-[#94a3b8] mt-0.5">55" 4K OLED • DualSense Haptic RGB</div>
</div>
<span class="text-[11px] font-mono text-[#38bdf8] bg-[#1d256e]/80 px-2.5 py-1 rounded-full border border-[#38bdf8]/30">Ready</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Minimal Key Facts Strip -->
<section class="border-y border-[#2a378d]/80 bg-[#121745]">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-7">
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 divide-y md:divide-y-0 md:divide-x divide-[#2a378d]/80">
<div class="flex flex-col pt-3 md:pt-0 md:px-4 first:px-0">
<span class="text-xl font-bold font-headline text-white tracking-tight">10 Unit</span>
<span class="text-xs text-[#94a3b8] mt-0.5">PlayStation 5 Disc Ready</span>
</div>
<div class="flex flex-col pt-3 md:pt-0 md:px-4">
<span class="text-xl font-bold font-headline text-white tracking-tight">6 Unit</span>
<span class="text-xs text-[#94a3b8] mt-0.5">PlayStation 4 Pro 1TB</span>
</div>
<div class="flex flex-col pt-3 md:pt-0 md:px-4">
<span class="text-xl font-bold font-headline text-white tracking-tight">55" 4K 120Hz</span>
<span class="text-xs text-[#94a3b8] mt-0.5">Display Sony Bravia OLED</span>
</div>
<div class="flex flex-col pt-3 md:pt-0 md:px-4">
<span class="text-xl font-bold font-headline text-white tracking-tight">10:00 — 02:00</span>
<span class="text-xs text-[#94a3b8] mt-0.5">Operasional Setiap Hari (WIB)</span>
</div>
</div>
</div>
</section>
<!-- 3 Langkah Mudah Reservasi -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20" id="cara-kerja">
<div class="mb-10 text-center max-w-xl mx-auto">
<span class="text-[11px] font-mono uppercase tracking-wider text-[#38bdf8] font-semibold">Alur Reservasi</span>
<h2 class="text-2xl font-bold font-headline text-white mt-1">3 Langkah Bermain di QARVEXA</h2>
<p class="text-xs sm:text-sm text-[#cbd5e1] mt-2">Semua proses dilakukan mandiri secara online dalam hitungan menit.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
<div class="p-6 rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 hover:border-[#38bdf8]/50 hover:bg-[#1d256e] transition-all flex flex-col group">
<div class="text-xs font-mono font-semibold text-[#ff7a36] mb-3 flex items-center justify-between">
<span class="">01</span>
<span class="material-symbols-outlined text-[18px] text-[#38bdf8]/60 group-hover:text-[#38bdf8] transition-colors">videogame_asset</span>
</div>
<h3 class="font-headline font-semibold text-white text-base mb-2">Pilih Konsol &amp; Meja</h3>
<p class="text-xs text-[#94a3b8] leading-relaxed">
            Tentukan PlayStation 5 atau PS4 Pro, lalu pilih nomor station dan posisi duduk yang Anda sukai secara bebas.
          </p>
</div>
<div class="p-6 rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 hover:border-[#38bdf8]/50 hover:bg-[#1d256e] transition-all flex flex-col group">
<div class="text-xs font-mono font-semibold text-[#ff7a36] mb-3 flex items-center justify-between">
<span class="">02</span>
<span class="material-symbols-outlined text-[18px] text-[#38bdf8]/60 group-hover:text-[#38bdf8] transition-colors">event_available</span>
</div>
<h3 class="font-headline font-semibold text-white text-base mb-2">Tentukan Jadwal &amp; Sesi</h3>
<p class="text-xs text-[#94a3b8] leading-relaxed">
            Pilih jam mulai dan durasi sewa bermain. Lakukan konfirmasi cepat tanpa perlu bayar tunai di tempat.
          </p>
</div>
<div class="p-6 rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 hover:border-[#38bdf8]/50 hover:bg-[#1d256e] transition-all flex flex-col group">
<div class="text-xs font-mono font-semibold text-[#ff7a36] mb-3 flex items-center justify-between">
<span class="">03</span>
<span class="material-symbols-outlined text-[18px] text-[#38bdf8]/60 group-hover:text-[#38bdf8] transition-colors">play_circle</span>
</div>
<h3 class="font-headline font-semibold text-white text-base mb-2">Datang &amp; Langsung Main</h3>
<p class="text-xs text-[#94a3b8] leading-relaxed">
            Meja Anda sudah disiapkan dan didesinfeksi. Tunjukkan kode reservasi digital ke staf kami saat tiba.
          </p>
</div>
</div>
</section>
<!-- Pilihan Unit & Tarif -->
<section class="border-t border-[#2a378d]/80 bg-[#121745]" id="unit-tarif">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
<div class="text-center max-w-xl mx-auto mb-12">
<span class="text-[11px] font-mono uppercase tracking-wider text-[#38bdf8] font-semibold">Tarif Transparan</span>
<h2 class="text-2xl font-bold font-headline text-white mt-1">Pilihan Unit &amp; Harga Sewa</h2>
<p class="text-xs sm:text-sm text-[#cbd5e1] mt-2">Termasuk 2 wireless gamepad per station. Bebas berganti game kapan saja.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl mx-auto items-stretch">
<!-- Card PS4 Pro -->
<div class="rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 p-6 sm:p-7 flex flex-col justify-between hover:border-[#38bdf8]/40 transition-all">
<div>
<div class="flex items-center justify-between mb-2">
<span class="text-xs font-mono uppercase tracking-wider text-[#94a3b8]">Reguler Station</span>
<span class="text-[11px] text-slate-200 bg-[#121745] px-2.5 py-0.5 rounded-full border border-[#2a378d]">Hemat</span>
</div>
<h3 class="font-headline font-bold text-white text-lg">PlayStation 4 Pro</h3>
<div class="mt-4 mb-6">
<span class="text-3xl font-bold font-headline text-white">Rp 15.000</span>
<span class="text-xs text-[#94a3b8]"> / jam</span>
</div>
<ul class="space-y-3 text-xs text-slate-200 border-t border-[#2a378d]/80 pt-5">
<li class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">check</span>
<span class="">Konsol PlayStation 4 Pro 1TB</span>
</li>
<li class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">check</span>
<span class="">Monitor 50" 4K HDR Sony</span>
</li>
<li class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">check</span>
<span class="">2x Controller DualShock 4</span>
</li>
<li class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">check</span>
<span class="">Koleksi game casual &amp; olahraga lengkap</span>
</li>
</ul>
</div>
<div class="pt-6 mt-6 border-t border-[#2a378d]/80">
<a class="block w-full text-center text-xs font-semibold text-white border border-[#2a378d] hover:border-[#38bdf8]/50 bg-[#1d256e] hover:bg-[#242e82] py-2.5 rounded-full transition-colors" data-path="reservasi" href="#">
                Pilih PS4 Pro
              </a>
</div>
</div>
<!-- Card PS5 (Featured with Glowing Orange & Cyan Accents) -->
<div class="rounded-2xl border-2 border-[#38bdf8]/70 bg-gradient-to-b from-[#1d256e] to-[#181f5c] p-6 sm:p-7 flex flex-col justify-between relative shadow-glow-cyan-sm hover:shadow-glow-cyan-md transition-all">
<div class="absolute -top-3 right-6">
<span class="text-[11px] font-mono text-white bg-gradient-to-r from-[#ff6525] to-[#ff7a36] px-3 py-0.5 rounded-full font-bold shadow-glow-orange-sm tracking-wider uppercase">Terpopuler</span>
</div>
<div>
<div class="flex items-center justify-between mb-2">
<span class="text-xs font-mono uppercase tracking-wider text-[#38bdf8] font-medium">Next-Gen Station</span>
</div>
<h3 class="font-headline font-bold text-white text-lg">PlayStation 5 Disc Edition</h3>
<div class="mt-4 mb-6">
<span class="text-3xl font-bold font-headline text-white">Rp 28.000</span>
<span class="text-xs text-[#94a3b8]"> / jam</span>
</div>
<ul class="space-y-3 text-xs text-slate-100 border-t border-[#2a378d]/80 pt-5">
<li class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">check_circle</span>
<span class="">Konsol PlayStation 5 Disc Edition</span>
</li>
<li class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">check_circle</span>
<span class="">Display 55" OLED 4K 120Hz Ultra Smooth</span>
</li>
<li class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">check_circle</span>
<span class="">2x DualSense Wireless Haptic Feedback</span>
</li>
<li class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[16px] text-[#38bdf8]">check_circle</span>
<span class="">Game library terupdate (FC 25, Tekken 8, Spider-Man 2)</span>
</li>
</ul>
</div>
<div class="pt-6 mt-6 border-t border-[#2a378d]/80">
<a class="block w-full text-center text-xs font-semibold text-white bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:from-[#ff7a36] hover:to-[#ff8d4d] py-2.5 rounded-full transition-all shadow-glow-orange-sm hover:shadow-glow-orange-md" data-path="reservasi" href="#">
                Pilih PS5
              </a>
</div>
</div>
</div>
<!-- Mention Paket Mabar -->
<div class="mt-6 max-w-3xl mx-auto rounded-2xl border border-[#38bdf8]/30 bg-[#181f5c]/80 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs shadow-glow-cyan-sm">
<div class="flex items-center gap-3">
<span class="w-2.5 h-2.5 rounded-full bg-[#ff7a36] animate-pulse"></span>
<span class="text-slate-200"><strong class="text-white font-semibold">Paket Mabar Squad (3 Jam PS5):</strong> Hanya Rp 75.000 sudah termasuk 2 complimentary energy drinks.</span>
</div>
<a class="text-[#ff7a36] hover:text-[#ffa066] font-semibold inline-flex items-center gap-1 shrink-0 transition-colors" data-path="reservasi" href="#">
<span class="">Ambil Paket Mabar</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
</a>
</div>
</div>
</section>
<!-- Location & Arena Information -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20" id="lokasi">
<div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-14 items-start">
<!-- Col 1: Location & Hours -->
<div class="space-y-6">
<div>
<span class="text-[11px] font-mono uppercase tracking-wider text-[#38bdf8] font-semibold">Arena &amp; Kunjungan</span>
<h2 class="text-2xl font-bold font-headline text-white mt-1">Lokasi &amp; Jam Operasional</h2>
<p class="text-xs sm:text-sm text-[#cbd5e1] mt-2">
              Berada di pusat area Senopati, mudah diakses dengan area parkir khusus pelanggan.
            </p>
</div>
<div class="space-y-3.5 text-xs">
<div class="p-4 rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 hover:border-[#38bdf8]/40 transition-colors">
<div class="text-[11px] text-[#7bd0ff] font-mono uppercase mb-1 flex items-center gap-1">
<span class="material-symbols-outlined text-[13px]">pin_drop</span>
                Alamat Lengkap
              </div>
<div class="text-white font-semibold text-sm">Jl. Boulevard Gaming District No. 88, Senopati</div>
<div class="text-[#94a3b8] mt-0.5">Kebayoran Baru, Jakarta Selatan 12190</div>
</div>
<div class="p-4 rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 hover:border-[#38bdf8]/40 transition-colors">
<div class="text-[11px] text-[#7bd0ff] font-mono uppercase mb-1 flex items-center gap-1">
<span class="material-symbols-outlined text-[13px]">schedule</span>
                Jam Buka Setiap Hari
              </div>
<div class="text-white font-semibold text-sm">10:00 — 02:00 WIB</div>
<div class="text-[#94a3b8] mt-0.5">Sesi malam berlaku mulai pukul 20:00 WIB</div>
</div>
</div>
</div>
<!-- Col 2: Amenities in Tidy List -->
<div class="space-y-6">
<div>
<span class="text-[11px] font-mono uppercase tracking-wider text-[#38bdf8] font-semibold">Fasilitas Standar</span>
<h2 class="text-2xl font-bold font-headline text-white mt-1">Standar Kenyamanan Arena</h2>
<p class="text-xs sm:text-sm text-[#cbd5e1] mt-2">
              Didesain khusus untuk sesi bermain kasual maupun kompetitif yang tenang dan nyaman.
            </p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
<div class="p-4 rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 flex items-start gap-3 hover:border-[#38bdf8]/40 transition-colors">
<span class="material-symbols-outlined text-[20px] text-[#38bdf8] shrink-0">ac_unit</span>
<div>
<span class="text-white font-medium block">Ruangan Ber-AC Penuh</span>
<span class="text-[11px] text-[#94a3b8]">Bebas asap rokok &amp; sirkulasi udara bersih</span>
</div>
</div>
<div class="p-4 rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 flex items-start gap-3 hover:border-[#38bdf8]/40 transition-colors">
<span class="material-symbols-outlined text-[20px] text-[#38bdf8] shrink-0">wifi</span>
<div>
<span class="text-white font-medium block">Fiber Optic Low Latency</span>
<span class="text-[11px] text-[#94a3b8]">Koneksi stabil untuk online matchmaking</span>
</div>
</div>
<div class="p-4 rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 flex items-start gap-3 hover:border-[#38bdf8]/40 transition-colors">
<span class="material-symbols-outlined text-[20px] text-[#38bdf8] shrink-0">chair</span>
<div>
<span class="text-white font-medium block">Sofa Ergonomis Privat</span>
<span class="text-[11px] text-[#94a3b8]">Kenyamanan duduk untuk sesi panjang</span>
</div>
</div>
<div class="p-4 rounded-2xl border border-[#2a378d] bg-[#181f5c]/70 flex items-start gap-3 hover:border-[#38bdf8]/40 transition-colors">
<span class="material-symbols-outlined text-[20px] text-[#38bdf8] shrink-0">local_cafe</span>
<div>
<span class="text-white font-medium block">Snack &amp; Beverages</span>
<span class="text-[11px] text-[#94a3b8]">Kopi dan minuman dingin siap saji</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Bottom Simple Callout -->
<section class="border-t border-[#2a378d]/80 bg-gradient-to-b from-[#121745] to-[#10143d] py-16">
<div class="max-w-2xl mx-auto px-4 text-center space-y-4">
<h2 class="text-2xl font-bold font-headline text-white">Siap Bermain Hari Ini?</h2>
<p class="text-xs sm:text-sm text-[#cbd5e1] leading-relaxed">
          Kunci unit PlayStation favoritmu sekarang. Datang tepat waktu tanpa khawatir kehabisan station.
        </p>
<div class="pt-2">
<a class="inline-flex items-center gap-2 text-xs font-semibold bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:from-[#ff7a36] hover:to-[#ff8d4d] text-white px-7 py-3 rounded-full transition-all shadow-glow-orange-md hover:shadow-glow-orange-lg" data-path="reservasi" href="#">
<span class="">Mulai Reservasi Sekarang</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
</section>
</main>
<!-- Clean Minimalist Footer -->
<footer class="border-t border-[#2a378d]/80 bg-[#0c0f32] text-xs text-[#94a3b8]">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 pb-8 border-b border-[#2a378d]/80">
<div class="flex items-center gap-3">
<img src="{{ asset('images/QARVEXA-logo.png') }}" alt="QARVEXA Logo" class="h-8 w-auto object-contain rounded-md">
<span class="font-headline font-semibold text-sm tracking-wider text-white uppercase">QARVEXA</span>
<span class="text-[#94a3b8] text-[11px] ml-2">Sistem Rental PlayStation Modern</span>
</div>
<div class="flex flex-wrap items-center gap-6 text-xs text-[#94a3b8]">
<a class="hover:text-[#38bdf8] transition-colors" data-path="home" href="#">Beranda</a>
<a class="hover:text-[#38bdf8] transition-colors" data-path="reservasi" href="#">Reservasi</a>
<a class="hover:text-[#38bdf8] transition-colors" href="#unit-tarif">Unit &amp; Tarif</a>
<a class="hover:text-[#38bdf8] transition-colors" href="#lokasi">Lokasi</a>
</div>
</div>
<div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px]">
<p class="">© 2025 QARVEXA. Seluruh hak cipta dilindungi.</p>
<div class="flex items-center gap-4 text-[#94a3b8]">
<span class="">Senopati, Jakarta Selatan</span>
<span class="">•</span>
<span class="">10:00 - 02:00 WIB</span>
</div>
</div>
</div>
</footer>


</body></html>