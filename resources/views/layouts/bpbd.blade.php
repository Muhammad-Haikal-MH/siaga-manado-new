<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiagaManado — Admin BPBD Panel')</title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet.js CSS & JS untuk Geoportal & Peta Lokasi -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        bpbd: {
                            bg: '#0c111d',
                            sidebar: '#0f1624',
                            card: '#151d2e',
                            cardInner: '#1a2337',
                            accent: '#a6c4ff',
                            accentHover: '#8eb2ff',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #0c111d;
            color: #f1f5f9;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0f1624;
        }
        ::-webkit-scrollbar-thumb {
            background: #26334d;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #3b4f75;
        }
    </style>
</head>
<body class="min-h-screen bg-[#0c111d] text-slate-100 antialiased selection:bg-[#a6c4ff] selection:text-[#0f172a] flex">

    <!-- Sidebar Kiri -->
    <aside class="w-[248px] shrink-0 bg-[#0f1624] border-r border-white/[0.06] flex flex-col justify-between min-h-screen sticky top-0 h-screen select-none">
        <div>
            <!-- Brand Header -->
            <div class="px-6 pt-7 pb-6 border-b border-white/[0.06]">
                <a href="{{ route('bpbd.dashboard') }}" class="flex items-center gap-3.5 group">
                    <div class="w-10 h-10 rounded-full bg-[#2f6fed] flex items-center justify-center text-white shadow-md shadow-blue-600/20 group-hover:bg-blue-500 transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[17px] font-extrabold tracking-tight text-white leading-tight">SiagaManado</span>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400 mt-0.5">ADMIN BPBD PANEL</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Menu -->
            <nav class="px-3.5 py-5 space-y-1.5">
                @php
                    $isDashboard = request()->routeIs('bpbd.dashboard');
                    $isReports = request()->routeIs('bpbd.reports*');
                    $isPlotting = request()->routeIs('bpbd.plotting*');
                    $isLeaves = request()->routeIs('bpbd.leaves*');
                    $isOfficers = request()->routeIs('bpbd.officers*');
                @endphp

                <!-- Dashboard -->
                <a href="{{ route('bpbd.dashboard') }}"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-full text-[14px] transition-all {{ $isDashboard ? 'text-white font-semibold bg-white/[0.04]' : 'text-slate-300 hover:text-white hover:bg-white/[0.04] font-medium' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isDashboard ? 'text-slate-200' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <!-- Laporan -->
                <a href="{{ route('bpbd.reports') }}"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-full text-[14px] transition-all {{ $isReports ? 'bg-[#a6c4ff] text-[#0f172a] font-bold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/[0.04] font-medium' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isReports ? 'text-[#0f172a]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <circle cx="12" cy="12" r="4"/>
                        <path stroke-linecap="round" d="M12 3v2M12 19v2M3 12h2M19 12h2"/>
                    </svg>
                    <span>Laporan</span>
                </a>

                <!-- Plotting Petugas -->
                <a href="{{ route('bpbd.plotting') }}"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-full text-[14px] transition-all {{ $isPlotting ? 'bg-[#a6c4ff] text-[#0f172a] font-bold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/[0.04] font-medium' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isPlotting ? 'text-[#0f172a]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                    <span>Plotting Petugas</span>
                </a>

                <!-- Pengajuan Izin -->
                <a href="{{ route('bpbd.leaves') }}"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-full text-[14px] transition-all {{ $isLeaves ? 'bg-[#a6c4ff] text-[#0f172a] font-bold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/[0.04] font-medium' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isLeaves ? 'text-[#0f172a]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9.5 15 2 2 3.5-3.5"/>
                    </svg>
                    <span>Pengajuan Izin</span>
                </a>

                <!-- Akun Petugas -->
                <a href="{{ route('bpbd.officers') }}"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-full text-[14px] transition-all {{ $isOfficers ? 'bg-[#a6c4ff] text-[#0f172a] font-bold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/[0.04] font-medium' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isOfficers ? 'text-[#0f172a]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <circle cx="19" cy="11" r="2.5"/>
                        <path stroke-linecap="round" d="M19 8v.5M19 13.5v.5M16.5 11H17M21 11h.5"/>
                    </svg>
                    <span>Akun Petugas</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Bottom -->
        <div class="px-4 pb-6 space-y-3">
            @hasSection('sidebar_status')
                @yield('sidebar_status')
            @endif

            <a href="{{ route('home') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.04] transition"
               title="Kembali ke Portal Masyarakat / Keluar">
                <svg class="w-[18px] h-[18px] text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    <!-- Area Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header Bar -->
        <header class="px-8 pt-4 pb-2 flex items-center justify-between">
            <div>
                @yield('topbar_left')
            </div>

            <div class="flex items-center gap-4">
                <!-- Notification Pill -->
                <a href="{{ route('bpbd.reports', ['status' => 'menunggu']) }}"
                   class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#151d2e] hover:bg-[#1c263b] border border-white/[0.07] text-xs font-medium text-slate-200 transition">
                    <svg class="w-3.5 h-3.5 text-rose-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span>{{ $operator['newReportsCount'] ?? 3 }} Laporan Baru</span>
                </a>

                <div class="h-6 w-px bg-white/10"></div>

                <!-- Operator Info -->
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <div class="text-[13px] font-bold text-white leading-tight">{{ $operator['name'] ?? 'Operator BPBD' }}</div>
                        <div class="text-[11px] text-slate-400 leading-tight mt-0.5">{{ $operator['shift'] ?? 'Piket 1 - Siaga' }}</div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-[#a6c4ff] text-[#0f172a] flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Toast Notification -->
        @if(session('bpbd_toast'))
            <div id="bpbd-flash-toast" class="mx-8 mt-2 px-4 py-3 rounded-xl bg-emerald-950/90 border border-emerald-700/60 text-emerald-200 text-xs font-medium flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <circle cx="12" cy="12" r="10"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                    </svg>
                    <span>{{ session('bpbd_toast') }}</span>
                </div>
                <button type="button" onclick="document.getElementById('bpbd-flash-toast').remove()" class="text-emerald-300 hover:text-white">✕</button>
            </div>
        @endif

        <!-- Main Content Slot -->
        <main class="flex-1 px-8 py-4">
            @yield('content')
        </main>
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>
