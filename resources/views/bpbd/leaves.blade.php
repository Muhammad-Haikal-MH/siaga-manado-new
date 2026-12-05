@extends('layouts.bpbd')

@section('title', 'Pengajuan Izin Petugas — Admin BPBD Panel')

@section('content')
<div class="space-y-5 pb-6">

    <!-- Page Header -->
    <div>
        <div class="text-[11px] font-bold uppercase tracking-wider">
            <span class="text-[#7aa6ff]">PUSDALOPS BPBD KOTA MANADO</span>
            <span class="text-slate-300"> • Divisi Kepegawaian & Penugasan</span>
        </div>
        <h1 class="text-[28px] font-extrabold tracking-tight text-white mt-1 leading-tight">Pengajuan Izin Petugas</h1>
        <p class="text-[13px] text-slate-400 mt-1 max-w-2xl leading-relaxed">
            Pemeriksaan dan persetujuan pengajuan perizinan tugas, sakit, dan cuti personil operasional BPBD.
        </p>
    </div>

    <!-- 4 Stat Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Pengajuan -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-300">TOTAL PENGAJUAN</div>
                <div class="text-[28px] font-extrabold text-white leading-none mt-2">48</div>
                <div class="text-xs text-slate-400 mt-2 leading-snug">Bulan berjalan<br>(Mei 2026)</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#1e293d] text-[#93b8ff] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <circle cx="9" cy="12" r="2"/>
                    <path stroke-linecap="round" d="M15 10h2M15 14h2"/>
                </svg>
            </div>
        </div>

        <!-- Card 2: Menunggu Review -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-[#fca5a5]">MENUNGGU REVIEW</div>
                <div class="text-[28px] font-extrabold text-[#fca5a5] leading-none mt-2">7</div>
                <div class="text-xs text-slate-400 mt-2 leading-snug">Memerlukan<br>disposisi</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#2a1d28] text-[#fca5a5] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                    <circle cx="16" cy="16" r="3"/>
                </svg>
            </div>
        </div>

        <!-- Card 3: Disetujui -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-300">DISETUJUI</div>
                <div class="text-[28px] font-extrabold text-white leading-none mt-2">38</div>
                <div class="text-xs font-semibold text-[#93b8ff] mt-2 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <circle cx="12" cy="12" r="10"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                    </svg>
                    <span>Terbit surat izin</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#1e293d] text-[#93b8ff] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="12" cy="12" r="10"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                </svg>
            </div>
        </div>

        <!-- Card 4: Ditolak -->
        <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5 flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-300">DITOLAK</div>
                <div class="text-[28px] font-extrabold text-white leading-none mt-2">3</div>
                <div class="text-xs font-medium text-[#fca5a5] mt-2 flex items-start gap-1 leading-snug">
                    <span class="mt-0.5">⊗</span>
                    <span>Syarat/kuota tidak<br>sesuai</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#2a1d28] text-[#fca5a5] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                    <path stroke-linecap="round" d="m10 10 4 4m0-4-4 4"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Main 2-Column Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- Left Column: Filter Bar + Table -->
        <div class="lg:col-span-8 space-y-3.5">

            <!-- Filter Bar -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-full px-4 py-2 flex items-center justify-end gap-2" id="leave-filter-tabs">
                <button type="button" onclick="filterLeaves('semua', this)"
                        class="leave-tab px-4 py-1.5 rounded-full text-xs font-bold bg-[#a6c4ff] text-[#0f172a] transition">
                    Semua (48)
                </button>
                <button type="button" onclick="filterLeaves('menunggu', this)"
                        class="leave-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-[#1b253b] hover:bg-[#24324f] text-slate-200 transition">
                    Menunggu (7)
                </button>
                <button type="button" onclick="filterLeaves('disetujui', this)"
                        class="leave-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-[#1b253b] hover:bg-[#24324f] text-slate-200 transition">
                    Disetujui
                </button>
                <button type="button" onclick="filterLeaves('ditolak', this)"
                        class="leave-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-[#1b253b] hover:bg-[#24324f] text-slate-200 transition">
                    Ditolak
                </button>
            </div>

            <!-- Leaves Table -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#182236] border-b border-white/[0.06] text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-3.5 pl-6 pr-4">PERSONIL / REGU</th>
                                <th class="py-3.5 px-4">JENIS IZIN</th>
                                <th class="py-3.5 px-4">RENTANG<br>WAKTU</th>
                                <th class="py-3.5 pl-4 pr-6">LAMPIRAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.05] text-xs" id="leaves-tbody">
                            @foreach($leaves as $index => $leave)
                                <tr onclick='selectLeaveDetail(@json($leave), this)'
                                    data-status="{{ $leave['status'] }}"
                                    class="leave-row cursor-pointer transition {{ $index === 0 ? 'bg-[#1c273d]/90' : 'hover:bg-white/[0.03]' }}">
                                    <!-- PERSONIL / REGU -->
                                    <td class="py-4 pl-6 pr-4">
                                        <div class="flex items-center gap-3.5">
                                            @if($leave['avatarUrl'])
                                                <img src="{{ $leave['avatarUrl'] }}" alt="{{ $leave['name'] }}"
                                                     class="w-10 h-10 rounded-full object-cover shrink-0 border border-white/10">
                                            @else
                                                <div class="w-10 h-10 rounded-full bg-[#24324d] text-[#93c5fd] text-xs font-extrabold flex items-center justify-center shrink-0">
                                                    {{ $leave['initials'] }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="text-[13.5px] font-bold text-white leading-snug">{{ $leave['name'] }}</div>
                                                <div class="text-[11px] text-slate-400 mt-0.5 leading-snug">{{ $leave['unitShort'] }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- JENIS IZIN -->
                                    <td class="py-4 px-4">
                                        <span class="inline-block px-3 py-1 rounded-full bg-[#25324a] text-slate-200 text-[10.5px] font-bold leading-tight max-w-[110px]">
                                            {{ $leave['typeBadge'] }}
                                        </span>
                                    </td>

                                    <!-- RENTANG WAKTU -->
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-white text-xs leading-snug max-w-[75px]">{{ $leave['dateRange'] }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5 leading-snug">{{ $leave['durationDays'] }}</div>
                                    </td>

                                    <!-- LAMPIRAN -->
                                    <td class="py-4 pl-4 pr-6">
                                        <span class="inline-flex items-center gap-1.5 text-[11.5px] font-semibold {{ $index === 3 ? 'text-slate-400' : 'text-[#93b8ff]' }}">
                                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
                                            </svg>
                                            <span>{{ $leave['attachmentName'] }}</span>
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer -->
                <div class="px-6 py-4 bg-[#182236]/60 border-t border-white/[0.05] flex items-center justify-between text-xs">
                    <div class="text-slate-400">
                        Menampilkan 4 dari 48 perizinan personil
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" class="px-3 py-1 rounded-full bg-[#1c263b] text-slate-300 text-[11px] font-semibold">Sebelumnya</button>
                        <button type="button" class="w-6 h-6 rounded-full bg-[#a6c4ff] text-[#0f172a] text-[11px] font-extrabold flex items-center justify-center">1</button>
                        <button type="button" class="w-6 h-6 rounded-full bg-[#1c263b] text-slate-300 text-[11px] font-semibold flex items-center justify-center">2</button>
                        <button type="button" class="px-3 py-1 rounded-full bg-[#1c263b] text-slate-300 text-[11px] font-semibold">Berikutnya</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Detail Pengajuan Izin -->
        <div class="lg:col-span-4 bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5">
            <!-- Panel Header -->
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 text-[10.5px] font-bold uppercase tracking-wider text-[#93b8ff]">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <circle cx="9" cy="10" r="2"/>
                        <path stroke-linecap="round" d="M15 8h2M15 12h2M7 16h10"/>
                    </svg>
                    <span class="leading-tight">DETAIL PENGAJUAN<br>IZIN</span>
                </div>
                <span id="detail-leave-status-badge" class="px-3 py-1 rounded-full bg-[#25324a] text-slate-200 text-[10.5px] font-semibold leading-tight">
                    {{ $selectedLeave['statusLabel'] ?? 'Menunggu Review' }}
                </span>
            </div>

            <!-- Personil Profile Card -->
            <div class="mt-4 bg-[#192338] border border-white/[0.05] rounded-2xl p-4 flex items-center gap-3.5">
                <img id="detail-leave-avatar"
                     src="{{ $selectedLeave['avatarUrl'] ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=240&q=80' }}"
                     alt="{{ $selectedLeave['name'] }}"
                     class="w-14 h-14 rounded-full object-cover shrink-0 border border-white/10">
                <div class="min-w-0">
                    <h3 id="detail-leave-name" class="text-[16px] font-extrabold text-white leading-snug">{{ $selectedLeave['name'] }}</h3>
                    <div id="detail-leave-nip" class="text-[11px] font-bold text-[#7aa6ff] mt-0.5">NIP: {{ $selectedLeave['nip'] }}</div>
                    <div id="detail-leave-unit" class="text-[11.5px] text-slate-400 mt-0.5 leading-snug">{{ $selectedLeave['unitFull'] }}</div>
                </div>
            </div>

            <!-- 2 Mini Info Cards -->
            <div class="grid grid-cols-2 gap-3 mt-3">
                <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3.5">
                    <div class="text-[10.5px] font-semibold text-slate-400">Jenis Izin</div>
                    <div id="detail-leave-type" class="text-xs font-extrabold text-white mt-1">{{ $selectedLeave['typeShort'] }}</div>
                </div>
                <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3.5">
                    <div class="text-[10.5px] font-semibold text-slate-400">Durasi</div>
                    <div id="detail-leave-duration" class="text-xs font-extrabold text-white mt-1 leading-snug">{{ $selectedLeave['durationFull'] }}</div>
                </div>
            </div>

            <!-- Alasan Pengajuan -->
            <div class="mt-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">ALASAN PENGAJUAN</div>
                <div id="detail-leave-reason" class="mt-2 bg-[#192338] border border-white/[0.05] rounded-2xl p-4 text-xs text-slate-300 leading-relaxed">
                    {{ $selectedLeave['reason'] }}
                </div>
            </div>

            <!-- Lampiran Dokumen -->
            <div class="mt-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">LAMPIRAN DOKUMEN</div>
                <div class="mt-2 bg-[#192338] border border-white/[0.05] rounded-2xl px-4 py-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-[#151d2e] text-[#93b8ff] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div id="detail-leave-file" class="text-xs font-bold text-white truncate">{{ $selectedLeave['attachmentShort'] }}</div>
                            <div id="detail-leave-filemeta" class="text-[11px] text-slate-400 mt-0.5">{{ $selectedLeave['attachmentSize'] }} • {{ $selectedLeave['attachmentVerified'] }}</div>
                        </div>
                    </div>

                    <button type="button" onclick="alert('Mengunduh dokumen lampiran perizinan...')"
                            class="text-slate-300 hover:text-white p-1.5 transition" title="Unduh Lampiran">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-5 grid grid-cols-12 gap-2.5">
                <form id="leave-reject-form" action="{{ route('bpbd.leaves.status', $selectedLeave['id']) }}" method="POST" class="col-span-5">
                    @csrf
                    <input type="hidden" name="decision" value="ditolak">
                    <button type="submit" class="w-full py-3 rounded-full bg-[#b91c1c] hover:bg-red-700 text-white text-xs font-extrabold inline-flex items-center justify-center gap-1.5 transition">
                        <span>✕</span>
                        <span>Tolak</span>
                    </button>
                </form>

                <form id="leave-approve-form" action="{{ route('bpbd.leaves.status', $selectedLeave['id']) }}" method="POST" class="col-span-7">
                    @csrf
                    <input type="hidden" name="decision" value="disetujui">
                    <button type="submit" class="w-full py-3 rounded-full bg-[#a6c4ff] hover:bg-[#8eb4ff] text-[#0f172a] text-xs font-extrabold inline-flex items-center justify-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                            <circle cx="12" cy="12" r="10"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>Setujui Izin</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function selectLeaveDetail(leave, rowEl) {
        document.querySelectorAll('.leave-row').forEach(r => {
            r.classList.remove('bg-[#1c273d]/90');
            r.classList.add('hover:bg-white/[0.03]');
        });
        rowEl.classList.add('bg-[#1c273d]/90');

        document.getElementById('detail-leave-status-badge').textContent = leave.statusLabel;
        document.getElementById('detail-leave-name').textContent = leave.name;
        document.getElementById('detail-leave-nip').textContent = 'NIP: ' + leave.nip;
        document.getElementById('detail-leave-unit').textContent = leave.unitFull;
        document.getElementById('detail-leave-type').textContent = leave.typeShort;
        document.getElementById('detail-leave-duration').textContent = leave.durationFull;
        document.getElementById('detail-leave-reason').textContent = leave.reason;
        document.getElementById('detail-leave-file').textContent = leave.attachmentShort;
        document.getElementById('detail-leave-filemeta').textContent = leave.attachmentSize + ' • ' + leave.attachmentVerified;
        if (leave.avatarUrl) {
            document.getElementById('detail-leave-avatar').src = leave.avatarUrl;
        }
        document.getElementById('leave-reject-form').action = '/bpbd/izin/' + leave.id + '/status';
        document.getElementById('leave-approve-form').action = '/bpbd/izin/' + leave.id + '/status';
    }

    function filterLeaves(status, btn) {
        document.querySelectorAll('#leave-filter-tabs .leave-tab').forEach(el => {
            el.className = 'leave-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-[#1b253b] hover:bg-[#24324f] text-slate-200 transition';
        });
        btn.className = 'leave-tab px-4 py-1.5 rounded-full text-xs font-bold bg-[#a6c4ff] text-[#0f172a] transition';

        document.querySelectorAll('.leave-row').forEach(row => {
            if (status === 'semua' || row.dataset.status === status) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }
</script>
@endpush
