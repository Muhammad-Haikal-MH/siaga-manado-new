@extends('layouts.bpbd')

@section('title', 'Plotting Petugas & Penugasan Cepat — Admin BPBD Panel')

@section('content')
<div class="space-y-5 pb-6">

    <!-- Top Title & Status Row -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <a href="{{ route('bpbd.dashboard') }}"
               class="w-10 h-10 rounded-full bg-[#151d2e] hover:bg-[#1e293d] border border-white/[0.07] text-slate-300 flex items-center justify-center transition shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
            </a>
            <div>
                <div class="text-[10.5px] font-bold uppercase tracking-wider">
                    <span class="text-[#7aa6ff]">DISPOSISI LAPANGAN</span>
                    <span class="text-slate-400"> • {{ $report['incidentCode'] ?? 'INC-2026-0520-04' }}</span>
                </div>
                <h1 class="text-[22px] font-extrabold tracking-tight text-white leading-tight mt-0.5">
                    Plotting Petugas & Penugasan Cepat
                </h1>
            </div>
        </div>

        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#4c1d24] border border-rose-800/40 text-xs font-semibold text-[#fca5a5] self-start sm:self-auto">
            <span class="w-2 h-2 rounded-full bg-[#f87171]"></span>
            <span>Status: {{ $report['status'] === 'ditangani' ? 'Ditangani Regu TRC' : 'Menunggu Disposisi' }}</span>
        </div>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- Left Column: Incident Detail -->
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-6">

                <!-- Incident Header -->
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-[#3b1c24] text-[#fca5a5] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <path stroke-linecap="round" d="M2 19c2 1.5 4 1.5 6 0s4-1.5 6 0 4 1.5 6 0"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#7f1d1d] text-rose-200 text-[10px] font-extrabold uppercase tracking-wide">
                                    {{ $report['severityLabel'] ?? 'DARURAT TINGGI' }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#222d44] text-slate-200 text-[10px] font-semibold">
                                    {{ $report['subCategory'] ?? 'Banjir Luapan' }}
                                </span>
                            </div>
                            <h2 class="text-[20px] font-extrabold text-white leading-snug mt-2 max-w-md">
                                {{ $report['locationHeadline'] ?? 'Jl. Jakarta, Tuminting Lingkungan III' }}
                            </h2>
                            <div class="mt-1.5 flex items-center gap-1.5 text-xs text-slate-400">
                                <svg class="w-3.5 h-3.5 text-[#93b8ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                <span>{{ $report['incidentTimestamp'] ?? '20 Mei 2026, 09:42 WITA (18 menit lalu)' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="text-right shrink-0">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">KETINGGIAN AIR</div>
                        <div class="text-[21px] font-extrabold text-[#fca5a5] leading-tight mt-0.5">
                            90 - 120<br>cm
                        </div>
                    </div>
                </div>

                <!-- 3 Info Boxes -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-5">
                    <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3.5">
                        <div class="text-[10.5px] font-semibold text-slate-400">Pelapor</div>
                        <div class="text-xs font-extrabold text-white mt-1">{{ $report['plottingReporterName'] ?? 'Raka Mahendra' }}</div>
                    </div>

                    <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3.5">
                        <div class="text-[10.5px] font-semibold text-slate-400">Kontak Seluler</div>
                        <div class="text-xs font-extrabold text-[#93b8ff] mt-1">{{ $report['phone'] ?? '0812-4421-9989' }}</div>
                        <div class="text-[10.5px] text-slate-400 mt-0.5">Terverifikasi OTP</div>
                    </div>

                    <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3.5">
                        <div class="text-[10.5px] font-semibold text-slate-400">Koordinat GPS</div>
                        <div class="text-xs font-extrabold text-white mt-1">{{ $report['coordinates'] ?? '1.5032° N, 124.8461° E' }}</div>
                        <div class="text-[10.5px] font-semibold text-[#93b8ff] mt-0.5 flex items-center gap-1">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                            </svg>
                            <span>Geotag Valid</span>
                        </div>
                    </div>
                </div>

                <!-- Uraian Situasi & Dampak Lapangan -->
                <div class="mt-4 bg-[#192338] border border-white/[0.05] rounded-2xl p-4">
                    <div class="text-[10.5px] font-bold uppercase tracking-wider text-slate-300">
                        URAIAN SITUASI & DAMPAK LAPANGAN
                    </div>
                    <p class="text-[13px] text-slate-300 leading-relaxed mt-2">
                        {{ $report['description'] }}
                    </p>
                </div>

                <!-- Lampiran Bukti Lapangan & Peta Lokasi -->
                <div class="mt-5">
                    <div class="flex items-center justify-between">
                        <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-300">
                            LAMPIRAN BUKTI LAPANGAN & PETA LOKASI
                        </span>
                        <span class="text-xs font-semibold text-[#93b8ff]">2 Foto Diunggah Warga</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-3">
                        <!-- Photo 1 -->
                        <div class="h-36 rounded-2xl overflow-hidden relative group bg-slate-800">
                            <img src="https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=600&q=80"
                                 alt="Jl. Jakarta Titik A"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-2.5 left-2.5 right-2.5 flex items-center gap-1.5 text-[11px] font-bold text-white">
                                <svg class="w-3.5 h-3.5 text-slate-200 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                    <circle cx="12" cy="13" r="4"/>
                                </svg>
                                <span class="truncate">Jl. Jakarta Titik A</span>
                            </div>
                        </div>

                        <!-- Photo 2 -->
                        <div class="h-36 rounded-2xl overflow-hidden relative group bg-slate-800">
                            <img src="https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=600&q=80"
                                 alt="Lorong Masuk RT 03"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-2.5 left-2.5 right-2.5 flex items-center gap-1.5 text-[11px] font-bold text-white">
                                <svg class="w-3.5 h-3.5 text-slate-200 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                    <circle cx="12" cy="13" r="4"/>
                                </svg>
                                <span class="truncate">Lorong Masuk RT 03</span>
                            </div>
                        </div>

                        <!-- Map Rute Card -->
                        <div class="h-36 rounded-2xl bg-[#273248] border border-white/[0.05] p-2.5 flex flex-col justify-end relative overflow-hidden">
                            <div class="bg-[#0e1525] rounded-xl px-3 py-2 flex items-center justify-between gap-2 border border-white/[0.06]">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <svg class="w-3.5 h-3.5 text-[#fca5a5] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z"/>
                                        <circle cx="12" cy="10" r="2.5"/>
                                    </svg>
                                    <span class="text-[10.5px] font-bold text-white leading-tight">Tuminting Lk.<br>3</span>
                                </div>
                                <button type="button" onclick="alert('Membuka navigasi rute tercepat Posko Tikala → Jl. Jakarta Tuminting Lk. 3 (Estimasi 8 menit).')"
                                        class="text-[10.5px] font-extrabold text-[#93b8ff] hover:text-white text-right leading-tight">
                                    Peta<br>Rute
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Validation Bottom Banner -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl px-5 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-9 rounded-full bg-[#1e293d] text-[#93b8ff] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white">Laporan Sudah Divalidasi oleh Pusdalops</div>
                        <div class="text-[11.5px] text-slate-400 mt-0.5">
                            Langkah berikutnya: Penugasan langsung personel regu penyelamatan.
                        </div>
                    </div>
                </div>

                <button type="button" onclick="window.print()"
                        class="px-4 py-2.5 rounded-2xl bg-[#192338] hover:bg-[#23304c] border border-white/[0.07] text-xs font-bold text-white inline-flex items-center gap-2 shrink-0 transition">
                    <svg class="w-4 h-4 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect x="6" y="14" width="12" height="8"/>
                    </svg>
                    <span class="text-left leading-tight">Cetak Lembar<br>Tugas</span>
                </button>
            </div>
        </div>

        <!-- Right Column: Panel Form Penugasan -->
        <div class="lg:col-span-5 bg-[#151d2e] border border-white/[0.06] rounded-2xl p-6">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-[#7aa6ff]">PANEL FORM PENUGASAN</div>
                    <h2 class="text-[19px] font-extrabold text-white mt-0.5">Plotting Petugas</h2>
                </div>
                <div class="w-9 h-9 rounded-full bg-[#1c273d] text-[#93b8ff] flex items-center justify-center">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <circle cx="12" cy="10" r="2.5"/>
                        <path stroke-linecap="round" d="M8 16c1-1.5 2.5-2 4-2s3 .5 4 2"/>
                    </svg>
                </div>
            </div>

            <form action="{{ route('bpbd.plotting.store') }}" method="POST" class="mt-5">
                @csrf
                <input type="hidden" name="report_id" value="{{ $report['id'] ?? 'LP-8842' }}">

                <!-- Subheader -->
                <div class="flex items-center justify-between text-[11px] font-bold">
                    <span class="uppercase tracking-wider text-slate-300">PILIH PERSONEL REGU ALFA</span>
                    <span class="text-[#93b8ff]" id="selected-personnel-count">3 Petugas Terpilih</span>
                </div>

                <!-- Search Input -->
                <div class="relative mt-2.5">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" oninput="filterPlottingPersonnel(this.value)"
                           placeholder="Cari nama atau NIP petugas..."
                           class="w-full pl-9 pr-4 py-2.5 rounded-full bg-[#0c111d] border border-white/[0.06] text-xs text-slate-200 placeholder:text-slate-500 focus:outline-none focus:border-[#a6c4ff]/50">
                </div>

                <!-- Personnel Checklist -->
                <div class="mt-3 space-y-2" id="personnel-list">
                    @foreach($personnel as $p)
                        <label class="personnel-item flex items-center justify-between gap-3 p-3 rounded-2xl border border-white/[0.05] transition {{ $p['available'] ? 'bg-[#192338] hover:bg-[#1f2b44] cursor-pointer' : 'bg-[#141c2c]/70 opacity-65 cursor-not-allowed' }}"
                               data-name="{{ strtolower($p['name'] . ' ' . $p['subtext']) }}">
                            <div class="flex items-center gap-3 min-w-0">
                                <input type="checkbox"
                                       name="officer_ids[]"
                                       value="{{ $p['id'] }}"
                                       {{ $p['selected'] ? 'checked' : '' }}
                                       {{ !$p['available'] ? 'disabled' : '' }}
                                       onchange="updateSelectedCount()"
                                       class="w-4 h-4 rounded border-slate-600 accent-[#a6c4ff] shrink-0">

                                <div class="w-9 h-9 rounded-full {{ $p['avatarBg'] }} text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                                    {{ $p['initials'] }}
                                </div>

                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-xs font-bold text-white leading-snug">{{ $p['name'] }}</span>
                                        @if($p['roleBadge'])
                                            <span class="px-2 py-0.5 rounded-full bg-[#243454] text-[#93c5fd] text-[9.5px] font-bold">
                                                {{ $p['roleBadge'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-400 truncate mt-0.5">{{ $p['subtext'] }}</div>
                                </div>
                            </div>

                            <div class="shrink-0">
                                @if($p['availability'] === 'Tersedia')
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#1e3152] text-[#93c5fd] text-[10px] font-bold">
                                        Tersedia
                                    </span>
                                @elseif($p['availability'] === 'Izin')
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#331c24] text-[#fca5a5] text-[10px] font-bold">
                                        Izin
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#3b1c24] text-[#fca5a5] text-[10px] font-bold">
                                        Sedang Tugas
                                    </span>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>

                <!-- Special Instruction Textarea -->
                <div class="mt-5">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-300 mb-2">
                        INSTRUKSI KHUSUS UNTUK TIM TERPILIH (OPSIONAL)
                    </label>
                    <textarea name="instruction" rows="3"
                              placeholder="Contoh: Utamakan evakuasi lansia di RT 03 dan bawa perahu kedua ke lorong samping masjid..."
                              class="w-full rounded-2xl bg-[#0c111d] border border-white/[0.06] p-3.5 text-xs text-slate-200 placeholder:text-slate-500 focus:outline-none focus:border-[#a6c4ff]/60 leading-relaxed"></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="mt-4 w-full py-3.5 rounded-full bg-[#a6c4ff] hover:bg-[#8eb4ff] text-[#0f172a] text-xs font-extrabold inline-flex items-center justify-center gap-2 shadow-lg shadow-blue-950/40 transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 11l3 3L22 4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                    <span>Plotkan Petugas Sekarang</span>
                </button>

                <!-- Log Penugasan Link -->
                <div class="mt-3.5 text-center">
                    <button type="button" onclick="openPlottingLogsModal()"
                            class="inline-flex items-center gap-1.5 text-[11.5px] font-semibold text-slate-400 hover:text-white transition">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v5h5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l4 2"/>
                        </svg>
                        <span>Lihat Log Penugasan Sebelumnya</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection

@push('modals')
<!-- Modal Log Penugasan Sebelumnya -->
<div id="plotting-logs-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#151d2e] border border-white/10 rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl">
        <div class="px-6 py-4 border-b border-white/[0.07] flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-white">Log Penugasan Sebelumnya</h3>
                <p class="text-xs text-slate-400">Riwayat disposisi tim TRC Pusdalops BPBD Manado</p>
            </div>
            <button type="button" onclick="closePlottingLogsModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 flex items-center justify-center">✕</button>
        </div>
        <div class="p-6 space-y-3 max-h-96 overflow-y-auto">
            @foreach($plottingLogs as $log)
                <div class="bg-[#192338] border border-white/[0.05] rounded-xl p-3.5 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-[#93b8ff]">{{ $log['id'] }} • {{ $log['reportId'] }}</span>
                        <span class="text-[11px] text-slate-400">{{ $log['time'] }}</span>
                    </div>
                    <div class="font-bold text-white">{{ $log['location'] }} ({{ $log['team'] }})</div>
                    <div class="text-slate-300">{{ $log['instruction'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
    function updateSelectedCount() {
        const checked = document.querySelectorAll('#personnel-list input[type="checkbox"]:checked').length;
        document.getElementById('selected-personnel-count').textContent = checked + ' Petugas Terpilih';
    }

    function filterPlottingPersonnel(query) {
        const q = query.toLowerCase().trim();
        document.querySelectorAll('.personnel-item').forEach(item => {
            if (!q || item.dataset.name.includes(q)) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
    }

    function openPlottingLogsModal() {
        const modal = document.getElementById('plotting-logs-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePlottingLogsModal() {
        const modal = document.getElementById('plotting-logs-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
