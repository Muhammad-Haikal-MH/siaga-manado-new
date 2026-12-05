@extends('layouts.bpbd')

@section('title', 'Detail Akun Petugas — ' . ($officer['name'] ?? 'Karel Sumilat'))

@section('topbar_left')
<div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#151d2e] border border-white/[0.07] text-xs font-semibold text-slate-200">
    <svg class="w-3.5 h-3.5 text-[#93b8ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="4" y="2" width="16" height="20" rx="2"/>
        <path stroke-linecap="round" d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>
    </svg>
    <span>Pusdalops Manado</span>
</div>
@endsection

@section('content')
<div class="space-y-5 pb-6">

    <!-- Breadcrumb & Back Link -->
    <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex items-center gap-2 text-slate-300 font-medium">
            <a href="{{ route('bpbd.dashboard') }}" class="hover:text-white">Pusdalops BPBD</a>
            <span class="text-slate-500">/</span>
            <a href="{{ route('bpbd.officers') }}" class="hover:text-white">Manajemen Personil</a>
            <span class="text-slate-500">/</span>
            <span>Detail Akun Petugas</span>
            <span class="text-slate-500">/</span>
            <span class="text-[#7aa6ff] font-bold">{{ $officer['name'] }}</span>
        </div>

        <a href="{{ route('bpbd.officers') }}"
           class="inline-flex items-center gap-2 text-xs font-semibold text-slate-300 hover:text-white transition">
            <span>←</span>
            <span>Kembali ke Kelola Akun</span>
        </a>
    </div>

    <!-- Hero Header Card -->
    <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-[22px] font-extrabold tracking-tight text-white">Detail Akun Petugas</h1>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#1e293d] text-slate-200 text-[11px] font-bold">
                    <span class="w-2 h-2 rounded-full bg-[#93c5fd]"></span>
                    <span>Siaga Operasional</span>
                </span>
            </div>
            <p class="text-[13px] text-slate-400 mt-2 max-w-xl leading-relaxed">
                ID Operator: <span class="font-mono font-bold text-[#7aa6ff]">{{ $officer['operatorId'] }}</span> • Terdaftar di Sistem Terpadu SiagaManado v2.4
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col items-start lg:items-end gap-2.5">
            <div class="flex items-center gap-2.5">
                <button type="button" onclick="confirm('Nonaktifkan atau hapus akun personil ini dari akses sistem Pusdalops?')"
                        class="px-4 py-2 rounded-full bg-[#241e2c] hover:bg-[#362230] border border-rose-500/20 text-[#fca5a5] text-xs font-bold inline-flex items-center gap-1.5 transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                    <span>Hapus Akun</span>
                </button>

                <button type="button" onclick="alert('Tautan reset kata sandi kedinasan telah dikirim ke email & WhatsApp petugas.')"
                        class="px-4 py-2 rounded-full bg-[#1e293d] hover:bg-[#293752] border border-white/[0.06] text-slate-200 text-xs font-bold inline-flex items-center gap-1.5 transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v5h5"/>
                    </svg>
                    <span>Reset Sandi</span>
                </button>
            </div>

            <button type="button" onclick="openEditOfficerModal()"
                    class="px-5 py-2.5 rounded-full bg-[#5299ff] hover:bg-[#3b82f6] text-[#0f172a] text-xs font-extrabold inline-flex items-center gap-2 transition shadow-md shadow-blue-950/50">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
                </svg>
                <span>Edit Data Petugas</span>
            </button>
        </div>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- Left Column (5 cols) -->
        <div class="lg:col-span-5 space-y-5">

            <!-- Profile Info Card -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-6">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-full bg-[#24324d] text-[#93c5fd] text-base font-extrabold flex items-center justify-center relative shrink-0">
                        <span>{{ $officer['initials'] }}</span>
                        <span class="w-3.5 h-3.5 rounded-full bg-[#93c5fd] border-2 border-[#151d2e] absolute bottom-0 right-0"></span>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <h2 class="text-[17px] font-extrabold text-white">{{ $officer['fullNameWithTitle'] }}</h2>
                            <svg class="w-4 h-4 text-[#7aa6ff] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                        <div class="font-mono text-[11px] text-slate-400 mt-0.5">NIP. {{ $officer['detailNip'] }}</div>
                        <div class="text-xs font-semibold text-slate-300 mt-1.5 leading-snug">{{ $officer['detailRole'] }}</div>
                    </div>
                </div>

                <!-- Contact & Account Status Box -->
                <div class="mt-5 bg-[#192338] border border-white/[0.05] rounded-2xl p-4 space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-slate-400">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <span>WhatsApp / Seluler</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-white">{{ $officer['phone'] }}</span>
                            <a href="https://wa.me/6281244569901" target="_blank"
                               class="px-2 py-0.5 rounded bg-[#243454] text-[#93c5fd] text-[10px] font-bold hover:bg-[#2f456e]">
                                Chat WA
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-slate-400 shrink-0">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span class="leading-tight">Email<br>Kedinasan</span>
                        </div>
                        <span class="font-medium text-slate-200 truncate max-w-[185px]">{{ $officer['email'] }}</span>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-slate-400">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="7" width="20" height="10" rx="5"/>
                                <circle cx="17" cy="12" r="3"/>
                            </svg>
                            <span>Status Akun</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded bg-[#1e3152] text-[#93c5fd] text-[10px] font-extrabold uppercase">
                            {{ $officer['accountStatus'] }}
                        </span>
                    </div>
                </div>

                <!-- 2 Bottom Mini Cards -->
                <div class="grid grid-cols-2 gap-3 mt-4">
                    <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3">
                        <div class="text-[10px] font-semibold text-slate-400">Terdaftar Sejak</div>
                        <div class="text-xs font-bold text-white mt-0.5">{{ $officer['registeredSince'] }}</div>
                    </div>
                    <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3">
                        <div class="text-[10px] font-semibold text-slate-400">Terakhir Login</div>
                        <div class="text-xs font-bold text-white mt-0.5">{{ $officer['lastLogin'] }}</div>
                    </div>
                </div>
            </div>

            <!-- Kualifikasi Taktis & Kepegawaian Card -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-6 space-y-4">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#7aa6ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="6"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                    </svg>
                    <h3 class="text-[15px] font-bold text-white">Kualifikasi Taktis & Kepegawaian</h3>
                </div>

                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">JABATAN OPERASIONAL</div>
                    <div class="text-[13.5px] font-bold text-white mt-1">{{ $officer['operationalPosition'] }}</div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">PANGKAT / GOLONGAN</div>
                        <div class="text-[13px] font-bold text-white mt-1">{{ $officer['rank'] }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">UNIT KERJA</div>
                        <div class="text-[13px] font-bold text-white mt-1">{{ $officer['workUnit'] }}</div>
                    </div>
                </div>

                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">WILAYAH PIKET UTAMA</div>
                    <div class="mt-1 flex items-start gap-2 text-[13px] font-bold text-white leading-snug">
                        <svg class="w-4 h-4 text-[#fca5a5] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                        <span>{{ $officer['mainStation'] }}</span>
                    </div>
                </div>

                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">SERTIFIKASI TANGGAP DARURAT</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($officer['certifications'] as $cert)
                            <span class="px-3 py-1 rounded-full bg-[#1b253b] border border-white/[0.05] text-slate-200 text-[11px] font-bold">
                                {{ $cert }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- KTA Digital Terintegrasi Card -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl px-5 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#1b253b] text-[#93b8ff] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <circle cx="12" cy="10" r="2.5"/>
                            <path stroke-linecap="round" d="M8 16c1-1.5 2.5-2 4-2s3 .5 4 2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white">KTA Digital Terintegrasi</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">Barcode Presensi & Akses HT Pusdalops</div>
                    </div>
                </div>

                <button type="button" onclick="alert('Menampilkan Kartu Tanda Anggota (KTA) Digital & QR Presensi ' + @json($officer['fullNameWithTitle']))"
                        class="text-[#93b8ff] hover:text-white p-1.5 transition" title="Tampilkan QR KTA Digital">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                        <path stroke-linecap="round" d="M14 14h3v3h-3zM18 18h3v3h-3zM14 19h2M19 14v2"/>
                    </svg>
                </button>
            </div>

        </div>

        <!-- Right Column (7 cols) -->
        <div class="lg:col-span-7 space-y-5">

            <!-- 3 Stat Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Total Penugasan -->
                <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-300">TOTAL PENUGASAN</span>
                        <svg class="w-4 h-4 text-[#93b8ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <div class="text-[28px] font-extrabold text-white leading-none mt-3">{{ $officer['totalAssignments'] }}</div>
                    <div class="text-xs text-slate-400 mt-2">Insiden terselesaikan</div>
                </div>

                <!-- Tugas Aktif -->
                <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-300">TUGAS AKTIF</span>
                        <span class="w-2.5 h-2.5 rounded-full bg-[#fca5a5]"></span>
                    </div>
                    <div class="text-[26px] font-extrabold text-[#93c5fd] leading-none mt-3">{{ $officer['activeLocationCount'] }}</div>
                    <div class="text-xs text-slate-300 mt-2">{{ $officer['activeLocationName'] }}</div>
                </div>

                <!-- Hak Izin / Cuti -->
                <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-300">HAK IZIN/CUTI</span>
                        <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>
                    <div class="text-[26px] font-extrabold text-white leading-none mt-3">{{ $officer['leaveBalance'] }}</div>
                    <div class="text-xs text-slate-400 mt-2">Sisa saldo tahun 2026</div>
                </div>
            </div>

            <!-- Riwayat Penugasan Terbaru -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-6">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#93b8ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="12" r="4"/>
                            <path stroke-linecap="round" d="M12 3v2"/>
                        </svg>
                        <h3 class="text-[15px] font-bold text-white">Riwayat Penugasan Terbaru</h3>
                    </div>
                    <a href="{{ route('bpbd.reports') }}" class="text-[11px] font-bold text-[#7aa6ff] hover:text-white transition">
                        Lihat Semua Riwayat Penugasan →
                    </a>
                </div>

                <div class="mt-4 space-y-3">
                    @foreach($officer['recentAssignments'] as $assign)
                        <div class="bg-[#192338] border border-white/[0.05] rounded-2xl p-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5 min-w-0">
                                @if($assign['isOngoing'])
                                    <div class="w-10 h-10 rounded-full bg-[#f87171] text-[#0f172a] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                            <path stroke-linecap="round" d="M2 19c2 1.5 4 1.5 6 0s4-1.5 6 0 4 1.5 6 0"/>
                                        </svg>
                                    </div>
                                @elseif($assign['iconType'] === 'tree')
                                    <div class="w-10 h-10 rounded-full bg-[#222d44] text-[#93c5fd] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m12 3-7 9h4l-3 7h12l-3-7h4L12 3z"/>
                                        </svg>
                                    </div>
                                @else
                                    <div class="w-10 h-10 rounded-full bg-[#222d44] text-[#93c5fd] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m8 3 4 8 5-5 5 15H2L8 3z"/>
                                        </svg>
                                    </div>
                                @endif

                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-mono text-[11px] font-bold {{ $assign['isOngoing'] ? 'text-[#7aa6ff]' : 'text-slate-400' }}">
                                            {{ $assign['id'] }}
                                        </span>
                                        <span class="text-xs font-bold text-white">{{ $assign['title'] }}</span>
                                    </div>
                                    <div class="text-[11.5px] text-slate-400 mt-0.5 truncate">{{ $assign['subtitle'] }}</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 shrink-0">
                                @if($assign['isOngoing'])
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#4c1d24] text-[#fca5a5] text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#fca5a5]"></span>
                                        <span>Sedang Berjalan</span>
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-[#24324d] text-slate-300 text-[10px] font-bold">
                                        Selesai
                                    </span>
                                @endif

                                <a href="{{ route('bpbd.reports') }}"
                                   class="w-7 h-7 rounded-full bg-[#222d44] hover:bg-[#2d3b59] text-slate-300 flex items-center justify-center">
                                    ›
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pengajuan Izin Personil Terakhir -->
            <div class="bg-[#151d2e] border border-white/[0.06] rounded-2xl p-6">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#93b8ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9.5 15 2 2 3.5-3.5"/>
                        </svg>
                        <h3 class="text-[15px] font-bold text-white">Pengajuan Izin Personil Terakhir</h3>
                    </div>
                    <span class="font-mono text-[11px] font-semibold text-slate-400">ID: {{ $officer['latestLeave']['id'] }}</span>
                </div>

                <div class="mt-4 bg-[#192338] border border-white/[0.05] rounded-2xl p-4">
                    <div class="flex items-start justify-between gap-3 flex-wrap">
                        <div>
                            <div class="text-[14px] font-bold text-white">{{ $officer['latestLeave']['title'] }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ $officer['latestLeave']['period'] }}</div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#24324d] text-slate-200 text-[10.5px] font-bold">
                            <svg class="w-3.5 h-3.5 text-[#93b8ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                            </svg>
                            <span>{{ $officer['latestLeave']['statusLabel'] }}</span>
                        </span>
                    </div>

                    <div class="mt-3.5 bg-[#151d2e] border border-white/[0.05] rounded-xl px-4 py-2.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4 text-[#93b8ff] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                            </svg>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-white truncate">{{ $officer['latestLeave']['fileName'] }}</div>
                                <div class="font-mono text-[10.5px] text-slate-400">{{ $officer['latestLeave']['fileMeta'] }}</div>
                            </div>
                        </div>

                        <button type="button" onclick="alert('Mengunduh berkas ' + @json($officer['latestLeave']['fileName']))"
                                class="px-3.5 py-1.5 rounded-full bg-[#24324d] hover:bg-[#304263] text-slate-200 text-[11px] font-bold inline-flex items-center gap-1.5 shrink-0 transition">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            <span>Unduh</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@push('modals')
<!-- Modal Edit Data Petugas -->
<div id="edit-officer-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#151d2e] border border-white/10 rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
        <div class="px-6 py-4 border-b border-white/[0.07] flex items-center justify-between">
            <h3 class="text-base font-extrabold text-white">Edit Data Petugas</h3>
            <button type="button" onclick="closeEditOfficerModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 flex items-center justify-center">✕</button>
        </div>
        <form action="{{ route('bpbd.officers.update', $officer['slug']) }}" method="POST">
            @csrf
            <div class="p-6 space-y-4 text-xs">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-1.5">Nama Lengkap & Gelar</label>
                    <input type="text" name="fullNameWithTitle" value="{{ $officer['fullNameWithTitle'] }}" required
                           class="w-full rounded-xl bg-[#0c111d] border border-white/10 px-3.5 py-2.5 text-white focus:outline-none focus:border-[#a6c4ff]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-1.5">Nomor WhatsApp / Seluler</label>
                    <input type="text" name="phone" value="{{ $officer['phone'] }}" required
                           class="w-full rounded-xl bg-[#0c111d] border border-white/10 px-3.5 py-2.5 text-white focus:outline-none focus:border-[#a6c4ff]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-1.5">Regu / Satuan</label>
                    <input type="text" name="unit" value="{{ $officer['unit'] }}" required
                           class="w-full rounded-xl bg-[#0c111d] border border-white/10 px-3.5 py-2.5 text-white focus:outline-none focus:border-[#a6c4ff]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-1.5">Status Operasional</label>
                    <select name="status" class="w-full rounded-xl bg-[#0c111d] border border-white/10 px-3.5 py-2.5 text-white focus:outline-none focus:border-[#a6c4ff]">
                        <option value="siaga" {{ $officer['status'] === 'siaga' ? 'selected' : '' }}>Siaga (Standby Mako)</option>
                        <option value="bertugas" {{ $officer['status'] === 'bertugas' ? 'selected' : '' }}>Sedang Bertugas di Lapangan</option>
                        <option value="cuti" {{ $officer['status'] === 'cuti' ? 'selected' : '' }}>Cuti / Izin Sakit</option>
                    </select>
                </div>
            </div>
            <div class="px-6 py-4 bg-[#182236] border-t border-white/[0.06] flex items-center justify-end gap-2">
                <button type="button" onclick="closeEditOfficerModal()" class="px-4 py-2 rounded-full bg-white/5 hover:bg-white/10 text-xs font-semibold text-slate-300">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-full bg-[#a6c4ff] hover:bg-[#8eb4ff] text-[#0f172a] text-xs font-extrabold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    function openEditOfficerModal() {
        const modal = document.getElementById('edit-officer-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeEditOfficerModal() {
        const modal = document.getElementById('edit-officer-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
