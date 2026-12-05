@extends('layouts.bpbd')

@section('title', 'Laporan Bencana — Admin BPBD Panel')

@section('topbar_left')
<div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#151d2e] border border-white/[0.07] text-xs font-semibold text-slate-200">
    <svg class="w-3.5 h-3.5 text-[#93b8ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="4" y="2" width="16" height="20" rx="2"/>
        <path stroke-linecap="round" d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>
    </svg>
    <span>Pusdalops Manado</span>
</div>
@endsection

@section('sidebar_status')
<div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl px-4 py-3 flex items-center justify-between">
    <div>
        <div class="text-[10.5px] font-semibold text-slate-400">Status Sistem</div>
        <div class="flex items-center gap-1.5 mt-0.5">
            <span class="w-2 h-2 rounded-full bg-[#60a5fa]"></span>
            <span class="text-xs font-bold text-[#93c5fd]">Siaga Operasi</span>
        </div>
    </div>
    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5M19.1 4.9C23 8.8 23 15.2 19.1 19.1"/>
        <circle cx="12" cy="12" r="2"/>
    </svg>
</div>
@endsection

@section('content')
<div class="space-y-5 pb-6">

    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider">
                <span class="text-slate-400">SISTEM INFORMASI PUSDALOPS / </span>
                <span class="text-[#7aa6ff]">VERIFIKASI & PENANGANAN</span>
            </div>
            <h1 class="text-[30px] font-extrabold tracking-tight text-white mt-1 leading-tight">Laporan Bencana</h1>
            <p class="text-[13px] text-slate-400 mt-1 max-w-xl leading-relaxed">
                Kelola dan perbarui status penanganan laporan bencana masuk dari masyarakat Kota Manado secara real-time.
            </p>
        </div>

        <!-- Right Alert Summary Card -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl px-5 py-3.5 flex items-center gap-4 self-start lg:self-auto shrink-0">
            <div>
                <div class="text-[11px] font-semibold text-slate-300">Total Menunggu Verifikasi</div>
                <div class="text-[18px] font-extrabold text-[#f87171] leading-tight mt-0.5">14 Laporan Kritis</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#4c1d24] text-[#fca5a5] flex items-center justify-center">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Filter Pills & Search Toolbar -->
    <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-3 flex flex-wrap items-center justify-between gap-3">
        <!-- Status Filter Buttons -->
        <div class="flex flex-wrap items-center gap-2" id="report-filter-tabs">
            <button type="button" onclick="filterReportRows('semua', this)"
                    class="filter-pill px-4 py-2 rounded-2xl text-xs font-bold leading-tight transition bg-[#a6c4ff] text-[#0f172a]">
                <div>Semua</div>
                <div class="text-[11px]">(48)</div>
            </button>

            <button type="button" onclick="filterReportRows('menunggu', this)"
                    class="filter-pill px-4 py-2 rounded-2xl text-xs font-semibold leading-tight transition bg-[#1b253b] hover:bg-[#23304c] text-slate-200">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#eab308]"></span>
                    <span>Menunggu</span>
                </div>
                <div class="text-[11px] text-slate-400">(14)</div>
            </button>

            <button type="button" onclick="filterReportRows('diverifikasi', this)"
                    class="filter-pill px-4 py-2 rounded-2xl text-xs font-semibold leading-tight transition bg-[#1b253b] hover:bg-[#23304c] text-slate-200">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#93c5fd]"></span>
                    <span>Diverifikasi</span>
                </div>
                <div class="text-[11px] text-slate-400">(9)</div>
            </button>

            <button type="button" onclick="filterReportRows('ditangani', this)"
                    class="filter-pill px-4 py-2 rounded-2xl text-xs font-semibold leading-tight transition bg-[#1b253b] hover:bg-[#23304c] text-slate-200">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#3b82f6]"></span>
                    <span>Ditangani</span>
                </div>
                <div class="text-[11px] text-slate-400">(12)</div>
            </button>

            <button type="button" onclick="filterReportRows('selesai', this)"
                    class="filter-pill px-4 py-2 rounded-2xl text-xs font-semibold leading-tight transition bg-[#1b253b] hover:bg-[#23304c] text-slate-200">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    <span>Selesai</span>
                </div>
                <div class="text-[11px] text-slate-400">(10)</div>
            </button>

            <button type="button" onclick="filterReportRows('ditolak', this)"
                    class="filter-pill px-4 py-2 rounded-2xl text-xs font-semibold leading-tight transition bg-[#1b253b] hover:bg-[#23304c] text-slate-200">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#f87171]"></span>
                    <span>Ditolak</span>
                </div>
                <div class="text-[11px] text-slate-400">(3)</div>
            </button>
        </div>

        <!-- Search Input & Export -->
        <div class="flex items-center gap-2.5 ml-auto">
            <div class="relative">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="report-search-input" oninput="searchReportRows(this.value)"
                       value="{{ $search }}"
                       placeholder="Cari ID, pelapor, atau jalan..."
                       class="w-64 lg:w-72 pl-9 pr-4 py-2.5 rounded-full bg-[#0c111d] border border-white/[0.06] text-xs text-slate-200 placeholder:text-slate-500 focus:outline-none focus:border-[#a6c4ff]/50">
            </div>
            <button type="button" onclick="alert('Data laporan bencana berhasil diekspor (CSV/PDF).')"
                    class="w-9 h-9 rounded-full bg-[#1b253b] hover:bg-[#253350] text-slate-300 flex items-center justify-center transition"
                    title="Unduh Rekap Laporan">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Reports Table Card -->
    <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#182236] border-b border-white/[0.06] text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 pl-6 pr-4">ID / PELAPOR</th>
                        <th class="py-3.5 px-4">JENIS BENCANA</th>
                        <th class="py-3.5 px-4">LOKASI KEJADIAN</th>
                        <th class="py-3.5 px-4">STATUS SAAT INI</th>
                        <th class="py-3.5 px-4">WAKTU MASUK</th>
                        <th class="py-3.5 pl-4 pr-6 text-right">AKSI TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.05] text-xs" id="reports-tbody">
                    @foreach($allReports as $index => $r)
                        <tr class="report-row hover:bg-white/[0.02] transition"
                            data-status="{{ $r['status'] }}"
                            data-search="{{ strtolower($r['id'] . ' ' . $r['reporterName'] . ' ' . $r['locationShort'] . ' ' . $r['category']) }}">
                            <!-- ID / PELAPOR -->
                            <td class="py-4 pl-6 pr-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden relative shrink-0 bg-slate-800">
                                        <img src="{{ $r['thumbnail'] }}" alt="{{ $r['category'] }}" class="w-full h-full object-cover">
                                        @if($r['isUrgent'])
                                            <span class="absolute bottom-0.5 right-0.5 w-4 h-4 rounded-full bg-[#dc2626] text-white text-[10px] font-extrabold flex items-center justify-center shadow">!</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-[14px] font-extrabold text-white">{{ $r['id'] }}</div>
                                        <div class="text-[11.5px] text-slate-400 leading-snug mt-0.5 max-w-[110px]">{{ $r['reporterName'] }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- JENIS BENCANA -->
                            <td class="py-4 px-4">
                                <div class="inline-flex items-center gap-2 font-bold text-white text-xs">
                                    @if(str_contains($r['category'], 'Banjir'))
                                        <svg class="w-4 h-4 text-[#93c5fd] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                            <path stroke-linecap="round" d="M2 19c2 1.5 4 1.5 6 0s4-1.5 6 0 4 1.5 6 0"/>
                                        </svg>
                                    @elseif(str_contains($r['category'], 'Longsor'))
                                        <svg class="w-4 h-4 text-[#fca5a5] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m8 3 4 8 5-5 5 15H2L8 3z"/>
                                        </svg>
                                    @elseif(str_contains($r['category'], 'Pohon'))
                                        <svg class="w-4 h-4 text-[#93c5fd] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2"/>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-[#93c5fd] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" d="M2 15c2 1.5 4 1.5 6 0s4-1.5 6 0 4 1.5 6 0M2 19c2 1.5 4 1.5 6 0s4-1.5 6 0 4 1.5 6 0"/>
                                        </svg>
                                    @endif
                                    <span class="max-w-[115px] leading-snug">{{ $r['category'] }}</span>
                                </div>
                            </td>

                            <!-- LOKASI KEJADIAN -->
                            <td class="py-4 px-4">
                                <div class="font-bold text-white text-xs leading-snug max-w-[170px]">{{ $r['locationShort'] }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5 max-w-[180px] leading-snug">{{ $r['locationDetail'] }}</div>
                            </td>

                            <!-- STATUS SAAT INI -->
                            <td class="py-4 px-4">
                                @if($r['status'] === 'menunggu')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#facc15] text-[#0f172a] text-[11px] font-extrabold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#713f12]"></span>
                                        <span>Menunggu</span>
                                    </span>
                                @elseif($r['status'] === 'diverifikasi')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#bfdbfe] text-[#1e3a8a] text-[11px] font-extrabold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#1d4ed8]"></span>
                                        <span>Diverifikasi</span>
                                    </span>
                                @elseif($r['status'] === 'ditangani')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#1e3152] text-[#93c5fd] text-[11px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#60a5fa]"></span>
                                        <span>Ditangani</span>
                                    </span>
                                @elseif($r['status'] === 'selesai')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#243046] text-slate-300 text-[11px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        <span>Selesai</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#3b1c24] text-[#fca5a5] text-[11px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#f87171]"></span>
                                        <span>Ditolak</span>
                                    </span>
                                @endif
                            </td>

                            <!-- WAKTU MASUK -->
                            <td class="py-4 px-4">
                                <div class="text-slate-300 text-[11.5px] leading-snug max-w-[100px]">{{ $r['timeEntered'] }}</div>
                                <div class="text-[11px] mt-0.5 {{ $r['isUrgent'] ? 'text-[#f87171] font-bold' : 'text-slate-400' }}">
                                    {{ $r['relativeTime'] }}
                                </div>
                            </td>

                            <!-- AKSI TINDAKAN -->
                            <td class="py-4 pl-4 pr-6 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button type="button"
                                            onclick='openStatusModal(@json($r))'
                                            class="px-3.5 py-1.5 rounded-full bg-[#1e293d] hover:bg-[#283650] border border-white/[0.06] text-slate-200 text-xs font-semibold inline-flex items-center gap-1.5 transition">
                                        <svg class="w-3.5 h-3.5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <span>Detail</span>
                                    </button>

                                    @if($r['id'] === 'LP-8812')
                                        <button type="button"
                                                onclick='openStatusModal(@json($r))'
                                                class="px-3.5 py-1.5 rounded-full bg-[#1e293d] hover:bg-[#283650] border border-white/[0.06] text-slate-200 text-xs font-semibold inline-flex items-center gap-1.5 transition">
                                            <svg class="w-3.5 h-3.5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 2v6h-6"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 0 1 15-6.7L21 8M3 22v-6h6"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 0 1-15 6.7L3 16"/>
                                            </svg>
                                            <span class="text-left leading-tight">Ubah<br>Status</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Table Footer -->
        <div class="px-6 py-4 bg-[#182236]/60 border-t border-white/[0.05] flex items-center justify-between text-xs">
            <div class="text-slate-400">
                Menampilkan <span class="font-bold text-white">1 - 4</span> dari <span class="font-bold text-white">48</span> laporan terdaftar
            </div>
            <div class="flex items-center gap-1.5">
                <button type="button" class="w-8 h-8 rounded-full bg-[#1c263b] text-slate-400 hover:text-white flex items-center justify-center">‹</button>
                <button type="button" class="w-8 h-8 rounded-full bg-[#a6c4ff] text-[#0f172a] font-extrabold flex items-center justify-center">1</button>
                <button type="button" class="w-8 h-8 rounded-full bg-[#1c263b] text-slate-300 hover:text-white font-semibold flex items-center justify-center">2</button>
                <button type="button" class="w-8 h-8 rounded-full bg-[#1c263b] text-slate-300 hover:text-white font-semibold flex items-center justify-center">3</button>
                <button type="button" class="w-8 h-8 rounded-full bg-[#1c263b] text-slate-400 hover:text-white flex items-center justify-center">›</button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('modals')
<!-- Modal Detail & Ubah Status Laporan -->
<div id="status-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#151d2e] border border-white/10 rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl">
        <div class="px-6 py-4 border-b border-white/[0.07] flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold text-[#93b8ff]" id="modal-report-id">LP-8842</div>
                <h3 class="text-base font-extrabold text-white" id="modal-report-title">Detail & Ubah Status Laporan</h3>
            </div>
            <button type="button" onclick="closeStatusModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 flex items-center justify-center">✕</button>
        </div>

        <form id="modal-status-form" method="POST" action="">
            @csrf
            <div class="p-6 space-y-4 text-xs">
                <div class="bg-[#192338] rounded-xl p-3.5 border border-white/[0.05] space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Pelapor:</span>
                        <span class="font-bold text-white" id="modal-report-reporter">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Lokasi:</span>
                        <span class="font-semibold text-slate-200 text-right" id="modal-report-location">-</span>
                    </div>
                    <div class="pt-1.5 border-t border-white/[0.05] text-slate-300 leading-relaxed" id="modal-report-desc"></div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-2">Perbarui Status Penanganan</label>
                    <select name="status" id="modal-report-status"
                            class="w-full rounded-xl bg-[#0c111d] border border-white/10 px-3.5 py-2.5 text-xs font-semibold text-white focus:outline-none focus:border-[#a6c4ff]">
                        <option value="menunggu">Menunggu Verifikasi</option>
                        <option value="diverifikasi">Diverifikasi Pusdalops</option>
                        <option value="ditangani">Ditangani Regu TRC</option>
                        <option value="selesai">Selesai Ditangani</option>
                        <option value="ditolak">Ditolak / Laporan Tidak Valid</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-2">Catatan Operator Pusdalops (Opsional)</label>
                    <textarea name="note" rows="2" placeholder="Tambahkan catatan verifikasi atau alasan perubahan status..."
                              class="w-full rounded-xl bg-[#0c111d] border border-white/10 px-3.5 py-2.5 text-xs text-white placeholder:text-slate-500 focus:outline-none focus:border-[#a6c4ff]"></textarea>
                </div>
            </div>

            <div class="px-6 py-4 bg-[#182236] border-t border-white/[0.06] flex items-center justify-between">
                <a id="modal-plotting-link" href="{{ route('bpbd.plotting') }}"
                   class="text-xs font-bold text-[#93b8ff] hover:text-white inline-flex items-center gap-1">
                    <span>Plotkan Petugas ke Lokasi</span>
                    <span>→</span>
                </a>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeStatusModal()" class="px-4 py-2 rounded-full bg-white/5 hover:bg-white/10 text-xs font-semibold text-slate-300">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-full bg-[#a6c4ff] hover:bg-[#8eb4ff] text-[#0f172a] text-xs font-extrabold">Simpan Status</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    function filterReportRows(status, btn) {
        document.querySelectorAll('#report-filter-tabs .filter-pill').forEach(el => {
            el.className = 'filter-pill px-4 py-2 rounded-2xl text-xs font-semibold leading-tight transition bg-[#1b253b] hover:bg-[#23304c] text-slate-200';
        });
        btn.className = 'filter-pill px-4 py-2 rounded-2xl text-xs font-bold leading-tight transition bg-[#a6c4ff] text-[#0f172a]';

        document.querySelectorAll('.report-row').forEach(row => {
            if (status === 'semua' || row.dataset.status === status) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }

    function searchReportRows(query) {
        const q = query.toLowerCase().trim();
        document.querySelectorAll('.report-row').forEach(row => {
            if (!q || row.dataset.search.includes(q)) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }

    function openStatusModal(report) {
        document.getElementById('modal-report-id').textContent = report.id + ' • ' + report.incidentCode;
        document.getElementById('modal-report-title').textContent = report.title;
        document.getElementById('modal-report-reporter').textContent = report.reporterName + ' (' + report.phone + ')';
        document.getElementById('modal-report-location').textContent = report.locationShort + ', ' + report.locationDetail;
        document.getElementById('modal-report-desc').textContent = report.description;
        document.getElementById('modal-report-status').value = report.status;
        document.getElementById('modal-status-form').action = '/bpbd/laporan/' + report.id + '/status';
        document.getElementById('modal-plotting-link').href = '/bpbd/plotting?laporan=' + report.id;

        const modal = document.getElementById('status-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeStatusModal() {
        const modal = document.getElementById('status-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
