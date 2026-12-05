@extends('layouts.bpbd')

@section('title', 'Dashboard Pusdalops SiagaManado — Admin BPBD Panel')

@section('content')
<div class="space-y-5 pb-6">

    <!-- Hero Banner Card -->
    <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl px-7 py-6">
        <div class="text-xs font-medium text-slate-400">Rabu, 20 Mei 2026 • 09:42 WITA</div>
        <h1 class="text-[24px] font-extrabold tracking-tight text-white mt-1.5">Dashboard Pusdalops SiagaManado</h1>
        <p class="text-[13px] text-slate-400 mt-1 max-w-2xl leading-relaxed">
            Pusat komando tanggap darurat dan pemantauan penanganan bencana Kota Manado.
            Prioritaskan disposisi insiden berkategori kritis.
        </p>
    </div>

    <!-- 3 Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Card 1: Laporan Menunggu -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-300">LAPORAN MENUNGGU</span>
                    <div class="w-8 h-8 rounded-full bg-[#991b1b] text-rose-100 flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="12" r="4"/>
                            <path stroke-linecap="round" d="M12 3v2"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-[32px] font-extrabold text-white leading-none">14</span>
                    <span class="text-xs font-medium text-slate-400">insiden</span>
                </div>
                <div class="mt-2.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#3b1c24] text-[#fca5a5] text-[11px] font-semibold">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                            <line x1="12" y1="9" x2="12" y2="13"/>
                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                        3 butuh plotting cepat
                    </span>
                </div>
            </div>
            <a href="{{ route('bpbd.reports') }}" class="mt-5 pt-3 border-t border-white/[0.05] flex items-center justify-between text-xs font-semibold text-[#93b8ff] hover:text-white transition">
                <span>Lihat Laporan</span>
                <span>→</span>
            </a>
        </div>

        <!-- Card 2: Personil Siaga -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-300">PERSONIL SIAGA</span>
                    <div class="w-8 h-8 rounded-full bg-[#3b82f6] text-white flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-[32px] font-extrabold text-white leading-none">16</span>
                    <span class="text-xs font-medium text-slate-400">/ 30 personil</span>
                </div>
                <div class="mt-2.5 text-[11.5px] text-slate-400">
                    10 di lapangan • 4 izin/diklat
                </div>
            </div>
            <a href="{{ route('bpbd.officers') }}" class="mt-5 pt-3 border-t border-white/[0.05] flex items-center justify-between text-xs font-semibold text-[#93b8ff] hover:text-white transition">
                <span>Kelola Personil</span>
                <span>→</span>
            </a>
        </div>

        <!-- Card 3: Pengajuan Izin -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-300">PENGAJUAN IZIN</span>
                    <div class="w-8 h-8 rounded-full bg-[#253147] text-slate-300 flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-[32px] font-extrabold text-white leading-none">7</span>
                    <span class="text-xs font-medium text-slate-400">menunggu</span>
                </div>
                <div class="mt-2.5 text-[11.5px] text-slate-400">
                    Butuh disposisi pimpinan hari ini
                </div>
            </div>
            <a href="{{ route('bpbd.leaves') }}" class="mt-5 pt-3 border-t border-white/[0.05] flex items-center justify-between text-xs font-semibold text-[#93b8ff] hover:text-white transition">
                <span>Proses Izin</span>
                <span>→</span>
            </a>
        </div>
    </div>

    <!-- Main Lower Grid (Left 8 cols, Right 4 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- Left Column -->
        <div class="lg:col-span-8 space-y-5">
            <!-- Laporan Kritis Menunggu Plotting -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-[16px] font-bold text-white">Laporan Kritis Menunggu Plotting</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Disposisikan regu Reaksi Cepat (TRC) atau sesuaikan status validasi lapangan.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#1e293d] text-[11px] font-semibold text-slate-300 shrink-0">
                        Auto-refresh: 15s
                    </span>
                </div>

                <!-- 3 Report Items -->
                <div class="mt-5 space-y-3">
                    <!-- Item 1: LP-8842 -->
                    <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3.5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-16 h-16 rounded-xl overflow-hidden relative shrink-0 bg-slate-800">
                                <img src="https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=300&q=80" alt="Banjir Bandang" class="w-full h-full object-cover">
                                <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-[#dc2626] text-[9px] font-extrabold uppercase text-white leading-none">TINGGI</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs font-bold text-[#93b8ff]">LP-8842</span>
                                    <span class="text-[11px] text-slate-400">• 18 menit lalu</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#eab308] text-[#0f172a] text-[10px] font-extrabold">Menunggu Plotting</span>
                                </div>
                                <h3 class="text-[15px] font-bold text-white mt-1 truncate">Banjir Bandang & Luapan Sungai</h3>
                                <p class="text-xs text-slate-400 mt-0.5 truncate max-w-md">Jl. Jakarta, Kel. Bailang, Lingkungan 3, Kec. Tumin...</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('bpbd.plotting', ['laporan' => 'LP-8842']) }}"
                               class="px-4 py-2 rounded-full bg-[#a6c4ff] hover:bg-[#8eb4ff] text-[#0f172a] text-xs font-bold inline-flex items-center gap-1.5 transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>
                                <span>Plotkan Petugas</span>
                            </a>
                            <a href="{{ route('bpbd.reports', ['q' => 'LP-8842']) }}"
                               class="w-8 h-8 rounded-full bg-[#222d44] hover:bg-[#2c3a57] text-slate-300 flex items-center justify-center transition"
                               title="Lihat Detail Laporan">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Item 2: LP-8839 -->
                    <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3.5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-16 h-16 rounded-xl overflow-hidden relative shrink-0 bg-slate-800">
                                <img src="https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=300&q=80" alt="Tanah Longsor" class="w-full h-full object-cover">
                                <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-slate-600/95 text-[9px] font-extrabold uppercase text-white leading-none">SEDANG</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs font-bold text-[#93b8ff]">LP-8839</span>
                                    <span class="text-[11px] text-slate-400">• 1 jam lalu</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#bfdbfe] text-[#0f172a] text-[10px] font-extrabold">Diverifikasi</span>
                                </div>
                                <h3 class="text-[15px] font-bold text-white mt-1 truncate">Tanah Longsor Akses Jalan</h3>
                                <p class="text-xs text-slate-400 mt-0.5 truncate max-w-md">Jl. Raya Sea, Kec. Malalayang (Material tanah me...</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('bpbd.plotting', ['laporan' => 'LP-8839']) }}"
                               class="px-4 py-2 rounded-full bg-[#a6c4ff] hover:bg-[#8eb4ff] text-[#0f172a] text-xs font-bold inline-flex items-center gap-1.5 transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>
                                <span>Plotkan Petugas</span>
                            </a>
                            <a href="{{ route('bpbd.reports', ['q' => 'LP-8839']) }}"
                               class="w-8 h-8 rounded-full bg-[#222d44] hover:bg-[#2c3a57] text-slate-300 flex items-center justify-center transition"
                               title="Lihat Detail Laporan">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Item 3: LP-8834 -->
                    <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3.5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-16 h-16 rounded-xl overflow-hidden relative shrink-0 bg-slate-800">
                                <img src="https://images.unsplash.com/photo-1527482797697-8795b05a13fe?auto=format&fit=crop&w=300&q=80" alt="Pohon Tumbang" class="w-full h-full object-cover">
                                <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-slate-600/95 text-[9px] font-extrabold uppercase text-white leading-none">SEDANG</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs font-bold text-[#93b8ff]">LP-8834</span>
                                    <span class="text-[11px] text-slate-400">• 2 jam lalu</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#1e3152] text-[#93c5fd] text-[10px] font-bold">Ditangani TRC Alfa</span>
                                </div>
                                <h3 class="text-[15px] font-bold text-white mt-1 truncate">Pohon Tumbang & Kabel Listrik</h3>
                                <p class="text-xs text-slate-400 mt-0.5 truncate max-w-md">Jl. Balai Kota, Tikala (Pembersihan dahan bersama re...</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('bpbd.reports') }}"
                               class="px-4 py-2 rounded-full bg-[#253147] hover:bg-[#31405c] text-slate-200 text-xs font-semibold inline-flex items-center gap-1.5 transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h6"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 2 2 4-4"/>
                                </svg>
                                <span>Ubah Status</span>
                            </a>
                            <a href="{{ route('bpbd.reports', ['q' => 'LP-8834']) }}"
                               class="w-8 h-8 rounded-full bg-[#222d44] hover:bg-[#2c3a57] text-slate-300 flex items-center justify-center transition"
                               title="Lihat Detail Laporan">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="mt-4 pt-3 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Menampilkan 3 laporan mendesak teratas</span>
                    <a href="{{ route('bpbd.reports') }}" class="font-semibold text-[#93b8ff] hover:text-white inline-flex items-center gap-1 transition">
                        <span>Lihat Semua 48 Laporan Bencana</span>
                        <span>›</span>
                    </a>
                </div>
            </div>

            <!-- Peta Sebaran Bencana Aktif Banner -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl px-6 py-5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-full bg-[#1c273d] text-[#93b8ff] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/>
                            <line x1="8" y1="2" x2="8" y2="18"/>
                            <line x1="16" y1="6" x2="16" y2="22"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-[15px] font-bold text-white">Peta Sebaran Bencana Aktif</h3>
                        <p class="text-xs text-slate-400 mt-0.5 max-w-md leading-relaxed">
                            Konsentrasi laporan tertinggi berada di wilayah DAS Tondano, Malalayang & Bailang.
                        </p>
                    </div>
                </div>

                <button type="button" onclick="openGisModal()"
                        class="px-4 py-2.5 rounded-full bg-[#1c273d] hover:bg-[#253451] border border-white/[0.08] text-xs font-semibold text-slate-200 inline-flex items-center gap-2 shrink-0 transition">
                    <svg class="w-4 h-4 text-[#93b8ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
                    </svg>
                    <span>Buka Geoportal GIS</span>
                </button>
            </div>
        </div>

        <!-- Right Column: Pengajuan Izin -->
        <div class="lg:col-span-4 bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <h2 class="text-[15px] font-bold text-white">Pengajuan Izin</h2>
                    <span class="w-5 h-5 rounded-full bg-[#dc2626] text-white text-[11px] font-bold inline-flex items-center justify-center">7</span>
                </div>
                <span class="text-[11px] font-medium text-slate-400">Butuh Disposisi</span>
            </div>

            <div class="mt-4 space-y-3">
                <!-- Leave Item 1 -->
                <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="text-sm font-bold text-white">Karel Sumilat</div>
                            <div class="text-[11.5px] text-slate-400 mt-0.5">Komandan Regu TRC Alfa</div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#24324d] text-[#93c5fd] text-[10px] font-semibold">Dinas Luar</span>
                    </div>
                    <div class="mt-2.5 flex items-center gap-1.5 text-[11.5px] text-slate-300 font-medium">
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        <span>Diklat SAR Nasional (20 - 22 Mei)</span>
                    </div>
                    <div class="mt-3.5 flex items-center justify-end gap-2">
                        <form action="{{ route('bpbd.leaves.status', 'IZ-2026-0518') }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="ditolak">
                            <button type="submit" class="px-3.5 py-1 rounded-full bg-[#b91c1c] hover:bg-red-700 text-white text-[11px] font-bold inline-flex items-center gap-1 transition">
                                <span>✕</span>
                                <span>Tolak</span>
                            </button>
                        </form>
                        <form action="{{ route('bpbd.leaves.status', 'IZ-2026-0518') }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="disetujui">
                            <button type="submit" class="px-3.5 py-1 rounded-full bg-[#a6c4ff] hover:bg-[#8eb4ff] text-[#0f172a] text-[11px] font-bold inline-flex items-center gap-1 transition">
                                <span>✓</span>
                                <span>Setujui</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Leave Item 2 -->
                <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="text-sm font-bold text-white">Grace Mandagi</div>
                            <div class="text-[11.5px] text-slate-400 mt-0.5">Analis GIS & Pemetaan</div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#3b212a] text-[#fda4af] text-[10px] font-semibold">Izin Sakit</span>
                    </div>
                    <div class="mt-2.5 flex items-center gap-1.5 text-[11.5px] text-slate-300 font-medium">
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        <span>Surat Dokter Terlampir (19 - 21 Mei)</span>
                    </div>
                    <div class="mt-3.5 flex items-center justify-end gap-2">
                        <form action="{{ route('bpbd.leaves.status', 'IZ-2026-0519') }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="ditolak">
                            <button type="submit" class="px-3.5 py-1 rounded-full bg-[#b91c1c] hover:bg-red-700 text-white text-[11px] font-bold inline-flex items-center gap-1 transition">
                                <span>✕</span>
                                <span>Tolak</span>
                            </button>
                        </form>
                        <form action="{{ route('bpbd.leaves.status', 'IZ-2026-0519') }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="disetujui">
                            <button type="submit" class="px-3.5 py-1 rounded-full bg-[#a6c4ff] hover:bg-[#8eb4ff] text-[#0f172a] text-[11px] font-bold inline-flex items-center gap-1 transition">
                                <span>✓</span>
                                <span>Setujui</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <a href="{{ route('bpbd.leaves') }}" class="mt-4 pt-3 border-t border-white/[0.05] flex items-center justify-between text-xs font-semibold text-[#93b8ff] hover:text-white transition">
                <span>Buka Menu Pengajuan Izin</span>
                <span>→</span>
            </a>
        </div>

    </div>
</div>
@endsection

@push('modals')
<!-- Geoportal GIS Modal -->
<div id="gis-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#151d2e] border border-white/10 rounded-2xl max-w-4xl w-full overflow-hidden shadow-2xl">
        <div class="px-6 py-4 border-b border-white/[0.07] flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-white">Geoportal GIS Sebaran Bencana Aktif — Kota Manado</h3>
                <p class="text-xs text-slate-400">Pemantauan titik koordinat laporan kritis DAS Tondano, Malalayang, dan Bailang</p>
            </div>
            <button type="button" onclick="closeGisModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 flex items-center justify-center">✕</button>
        </div>
        <div class="p-5">
            <div id="bpbd-gis-map" class="w-full h-[380px] rounded-xl border border-white/10"></div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
    let gisMap = null;
    function openGisModal() {
        const modal = document.getElementById('gis-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            if (!gisMap) {
                gisMap = L.map('bpbd-gis-map').setView([1.4931, 124.8413], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(gisMap);
                L.marker([1.5032, 124.8461]).addTo(gisMap).bindPopup('<b>LP-8842: Banjir Bandang</b><br>Jl. Jakarta, Kel. Bailang');
                L.marker([1.4512, 124.8190]).addTo(gisMap).bindPopup('<b>LP-8839: Tanah Longsor</b><br>Jl. Raya Sea, Malalayang');
                L.marker([1.4848, 124.8542]).addTo(gisMap).bindPopup('<b>LP-8834: Pohon Tumbang</b><br>Jl. Balai Kota, Tikala');
            } else {
                gisMap.invalidateSize();
            }
        }, 120);
    }
    function closeGisModal() {
        const modal = document.getElementById('gis-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
