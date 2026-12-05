@extends('layouts.bpbd')

@section('title', 'Kelola Akun Petugas — Admin BPBD Panel')

@section('content')
<div class="space-y-5 pb-6">

    <!-- Page Header -->
    <div>
        <div class="text-[11px] font-bold uppercase tracking-wider">
            <span class="text-slate-300">PUSDALOPS BPBD / </span>
            <span class="text-[#7aa6ff]">MANAJEMEN PERSONIL</span>
        </div>
        <h1 class="text-[28px] font-extrabold tracking-tight text-white mt-1 leading-tight">Kelola Akun Petugas</h1>
        <p class="text-[13px] text-slate-400 mt-1">
            Manajemen data personil, hak akses, dan regu operasional BPBD Manado
        </p>
    </div>

    <!-- 4 Stat Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Personil -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-300">Total Personil</span>
                <div class="w-9 h-9 rounded-full bg-[#1e293d] text-[#93b8ff] flex items-center justify-center">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <circle cx="12" cy="10" r="2.5"/>
                        <path stroke-linecap="round" d="M8 16c1-1.5 2.5-2 4-2s3 .5 4 2"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-[32px] font-extrabold text-white leading-none">30</span>
                <span class="text-[11px] font-bold text-[#7aa6ff]">Terdaftar</span>
            </div>
            <div class="mt-4 h-1 w-full rounded-full bg-[#243046] overflow-hidden">
                <div class="h-full w-full bg-[#8eb4ff] rounded-full"></div>
            </div>
        </div>

        <!-- Card 2: Personil Siaga -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-300">Personil Siaga</span>
                <div class="w-9 h-9 rounded-full bg-[#1e293d] text-slate-300 flex items-center justify-center">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-[32px] font-extrabold text-white leading-none">16</span>
                <span class="text-[11px] font-bold text-slate-300">Standby Mako</span>
            </div>
            <div class="mt-4 h-1 w-full rounded-full bg-[#243046] overflow-hidden">
                <div class="h-full w-[54%] bg-slate-300 rounded-full"></div>
            </div>
        </div>

        <!-- Card 3: Sedang Bertugas -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-300">Sedang Bertugas</span>
                <div class="w-9 h-9 rounded-full bg-[#2a1d28] text-[#fca5a5] flex items-center justify-center">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" d="M12 3v18M4.2 7.5l15.6 9M19.8 7.5l-15.6 9"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-[32px] font-extrabold text-[#fca5a5] leading-none">10</span>
                <span class="text-[11px] font-bold text-slate-300">Di Lapangan</span>
            </div>
            <div class="mt-4 h-1 w-full rounded-full bg-[#243046] overflow-hidden">
                <div class="h-full w-[34%] bg-[#fca5a5] rounded-full"></div>
            </div>
        </div>

        <!-- Card 4: Non-Aktif / Izin -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-300">Non-Aktif / Izin</span>
                <div class="w-9 h-9 rounded-full bg-[#1e293d] text-slate-300 flex items-center justify-center">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18M10 14l4 4m0-4-4 4"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-[32px] font-extrabold text-white leading-none">4</span>
                <span class="text-[11px] font-bold text-slate-300">Cuti/Komersial</span>
            </div>
            <div class="mt-4 h-1 w-full rounded-full bg-[#243046] overflow-hidden">
                <div class="h-full w-[15%] bg-slate-300 rounded-full"></div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-6">

        <!-- Top Toolbar -->
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <!-- Search Input -->
            <div class="relative w-full lg:w-96">
                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" oninput="searchOfficersTable(this.value)"
                       placeholder="Cari petugas berdasarkan nama atau NIP..."
                       class="w-full pl-11 pr-4 py-2.5 rounded-full bg-[#0c111d] border border-white/[0.06] text-xs text-slate-200 placeholder:text-slate-500 focus:outline-none focus:border-[#a6c4ff]/50">
            </div>

            <!-- Filter Tabs & Regu Pill -->
            <div class="flex flex-col items-end gap-2">
                <div class="bg-[#0e1525] border border-white/[0.05] rounded-full p-1 flex flex-wrap items-center gap-1" id="officer-filter-tabs">
                    <button type="button" onclick="filterOfficers('semua', this)"
                            class="officer-tab px-3.5 py-1 rounded-full text-[11px] font-bold bg-[#a6c4ff] text-[#0f172a] transition">
                        Semua (30)
                    </button>
                    <button type="button" onclick="filterOfficers('siaga', this)"
                            class="officer-tab px-3.5 py-1 rounded-full text-[11px] font-semibold text-slate-300 hover:text-white transition">
                        Siaga (16)
                    </button>
                    <button type="button" onclick="filterOfficers('bertugas', this)"
                            class="officer-tab px-3.5 py-1 rounded-full text-[11px] font-semibold text-slate-300 hover:text-white transition">
                        Bertugas (10)
                    </button>
                    <button type="button" onclick="filterOfficers('cuti', this)"
                            class="officer-tab px-3.5 py-1 rounded-full text-[11px] font-semibold text-slate-300 hover:text-white transition">
                        Cuti / Izin (4)
                    </button>
                </div>

                <div class="px-3.5 py-1 rounded-full bg-[#0e1525] border border-white/[0.05] text-[10.5px] text-slate-400">
                    Regu: <span class="font-bold text-white ml-1">Semua Unit</span>
                </div>
            </div>
        </div>

        <!-- Officers Table -->
        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#111827]/70 border-y border-white/[0.06] text-[10.5px] font-bold uppercase tracking-wider text-slate-300">
                        <th class="py-3.5 pl-4 pr-4">PERSONIL</th>
                        <th class="py-3.5 px-4">NIP / ID<br>PETUGAS</th>
                        <th class="py-3.5 px-4">REGU /<br>SATUAN</th>
                        <th class="py-3.5 px-4">KONTAK<br>(WHATSAPP)</th>
                        <th class="py-3.5 px-4">STATUS<br>OPERASIONAL</th>
                        <th class="py-3.5 pl-4 pr-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.05] text-xs" id="officers-tbody">
                    @foreach($officers as $officer)
                        <tr class="officer-row hover:bg-white/[0.02] transition"
                            data-status="{{ $officer['status'] }}"
                            data-search="{{ strtolower($officer['name'] . ' ' . $officer['nip'] . ' ' . $officer['unit'] . ' ' . $officer['role']) }}">
                            <!-- PERSONIL -->
                            <td class="py-4 pl-4 pr-4">
                                <a href="{{ route('bpbd.officers.show', $officer['slug']) }}" class="flex items-center gap-3.5 group">
                                    <div class="w-10 h-10 rounded-full bg-[#24324d] text-[#93c5fd] text-xs font-extrabold flex items-center justify-center shrink-0 group-hover:bg-[#31456a] transition">
                                        {{ $officer['initials'] }}
                                    </div>
                                    <div>
                                        <div class="text-[14px] font-bold text-white group-hover:text-[#a6c4ff] transition">{{ $officer['name'] }}</div>
                                        <div class="text-[11.5px] text-slate-400 mt-0.5">{{ $officer['role'] }}</div>
                                    </div>
                                </a>
                            </td>

                            <!-- NIP / ID PETUGAS -->
                            <td class="py-4 px-4 font-mono text-[11px] text-slate-300 leading-snug">
                                @foreach($officer['nipLines'] as $line)
                                    <div>{{ $line }}</div>
                                @endforeach
                            </td>

                            <!-- REGU / SATUAN -->
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#1b253b] text-slate-200 text-[10.5px] font-bold leading-tight max-w-[120px]">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $officer['unitDotColor'] }} shrink-0"></span>
                                    <span>{{ $officer['unit'] }}</span>
                                </span>
                            </td>

                            <!-- KONTAK (WHATSAPP) -->
                            <td class="py-4 px-4">
                                @php
                                    $phoneParts = explode('-', $officer['phone']);
                                    $phoneLine1 = ($phoneParts[0] ?? '') . '-' . ($phoneParts[1] ?? '') . '-';
                                    $phoneLine2 = $phoneParts[2] ?? '';
                                @endphp
                                <div class="inline-flex items-center gap-2 text-slate-300 text-xs">
                                    <svg class="w-3.5 h-3.5 text-[#7aa6ff] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                    <div class="leading-tight">
                                        <div>{{ $phoneLine1 }}</div>
                                        <div>{{ $phoneLine2 }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- STATUS OPERASIONAL -->
                            <td class="py-4 px-4">
                                @if($officer['status'] === 'siaga')
                                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#bfdbfe] text-[#1e3a8a] text-[11px] font-extrabold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#1d4ed8]"></span>
                                        <span>Siaga</span>
                                    </span>
                                @elseif($officer['status'] === 'bertugas')
                                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#fef08a] text-[#713f12] text-[11px] font-extrabold leading-tight">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#854d0e] shrink-0"></span>
                                        <span class="text-left">Sedang<br>Bertugas</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#fecdd3] text-[#881337] text-[11px] font-extrabold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#be123c]"></span>
                                        <span>Cuti Sakit</span>
                                    </span>
                                @endif
                            </td>

                            <!-- AKSI -->
                            <td class="py-4 pl-4 pr-4 text-right">
                                <a href="{{ route('bpbd.officers.show', $officer['slug']) }}"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg hover:bg-white/[0.06] text-[#93b8ff] hover:text-white transition"
                                   title="Lihat & Kelola Detail Akun {{ $officer['name'] }}">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Table Footer -->
        <div class="mt-4 pt-4 border-t border-white/[0.05] flex items-center justify-between text-xs">
            <div class="text-slate-400">
                Menampilkan <span class="font-bold text-white">5</span> dari <span class="font-bold text-white">30</span> petugas terdaftar
            </div>
            <div class="flex items-center gap-1.5">
                <button type="button" class="px-3.5 py-1.5 rounded-full bg-[#192338] text-slate-400 text-[11px] font-semibold">Sebelumnya</button>
                <button type="button" class="w-7 h-7 rounded-full bg-[#a6c4ff] text-[#0f172a] text-[11px] font-extrabold flex items-center justify-center">1</button>
                <button type="button" class="w-7 h-7 rounded-full bg-[#192338] text-slate-300 text-[11px] font-semibold flex items-center justify-center">2</button>
                <button type="button" class="w-7 h-7 rounded-full bg-[#192338] text-slate-300 text-[11px] font-semibold flex items-center justify-center">3</button>
                <button type="button" class="px-3.5 py-1.5 rounded-full bg-[#192338] text-slate-200 text-[11px] font-semibold">Selanjutnya</button>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function filterOfficers(status, btn) {
        document.querySelectorAll('#officer-filter-tabs .officer-tab').forEach(el => {
            el.className = 'officer-tab px-3.5 py-1 rounded-full text-[11px] font-semibold text-slate-300 hover:text-white transition';
        });
        btn.className = 'officer-tab px-3.5 py-1 rounded-full text-[11px] font-bold bg-[#a6c4ff] text-[#0f172a] transition';

        document.querySelectorAll('.officer-row').forEach(row => {
            if (status === 'semua' || row.dataset.status === status) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }

    function searchOfficersTable(query) {
        const q = query.toLowerCase().trim();
        document.querySelectorAll('.officer-row').forEach(row => {
            if (!q || row.dataset.search.includes(q)) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }
</script>
@endpush
