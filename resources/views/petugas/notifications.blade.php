@extends('layouts.petugas')

@section('title', 'Notifikasi & Peringatan Tugas — SiagaManado')

@section('content')
<div class="max-w-6xl space-y-6">

    <!-- Page Title & Subtitle -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Notifikasi & Peringatan Tugas
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-1.5 max-w-xl leading-relaxed">
            Pemberitahuan resmi penugasan bencana, perubahan status laporan operasional, dan persetujuan izin lapangan TRC Manado.
        </p>

        <!-- Top Status Pills: PRIORITAS 1 Banjir Tuminting & Kanal 04 TRC Siaga -->
        <div class="mt-4 flex flex-wrap items-center gap-3">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-semibold text-slate-700 shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                <strong class="text-rose-600 font-extrabold">PRIORITAS 1</strong>
                <span>Banjir Tuminting</span>
            </span>

            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-semibold text-slate-700 shadow-2xs">
                <span class="text-[#163672]">📻</span>
                <span>{{ $officer['radioChannel'] ?? 'Kanal 04 TRC Siaga' }}</span>
            </span>
        </div>
    </div>

    <!-- Filter Tabs Bar -->
    <div class="rounded-2xl bg-white border border-slate-200/90 px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 shadow-2xs">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('petugas.notifications', ['tab' => 'semua']) }}"
                class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ $activeTab === 'semua' ? 'bg-[#163672] text-white shadow-xs' : 'text-slate-600 hover:text-[#163672] hover:bg-blue-50/70' }}"
            >
                Semua ({{ $counts['semua'] ?? 4 }})
            </a>

            <a
                href="{{ route('petugas.notifications', ['tab' => 'belum_dibaca']) }}"
                class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ $activeTab === 'belum_dibaca' ? 'bg-[#163672] text-white shadow-xs' : 'text-slate-600 hover:text-[#163672] hover:bg-blue-50/70' }}"
            >
                • Belum Dibaca (<span id="tabUnreadCount">{{ $counts['belum_dibaca'] ?? 2 }}</span>)
            </a>

            <a
                href="{{ route('petugas.notifications', ['tab' => 'penugasan_baru']) }}"
                class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ $activeTab === 'penugasan_baru' ? 'bg-[#163672] text-white shadow-xs' : 'text-slate-600 hover:text-[#163672] hover:bg-blue-50/70' }}"
            >
                Penugasan Baru ({{ $counts['penugasan_baru'] ?? 2 }})
            </a>

            <a
                href="{{ route('petugas.notifications', ['tab' => 'izin']) }}"
                class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ $activeTab === 'izin' ? 'bg-[#163672] text-white shadow-xs' : 'text-slate-600 hover:text-[#163672] hover:bg-blue-50/70' }}"
            >
                Izin ({{ $counts['izin'] ?? 1 }})
            </a>
        </div>

        <form action="{{ route('petugas.notifications.readAll') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-50 hover:bg-blue-50 text-[#163672] text-[11px] font-bold border border-slate-200 transition cursor-pointer"
            >
                <span>✓✓ Tandai Semua Sudah Dibaca</span>
            </button>
        </form>
    </div>

    <!-- Split Layout: Left Notification Feed (7 Cols) + Right Detail Inspection Drawer (5 Cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- LEFT: Notification Feed List -->
        <div class="lg:col-span-7 space-y-4">
            @forelse($notifications as $item)
                @php
                    $isSelected = $selectedNotification && $selectedNotification['id'] === $item['id'];
                    $selectUrl = route('petugas.notifications', ['tab' => $activeTab, 'pilih' => $item['id']]);
                @endphp
                <div
                    data-notif-card="{{ $item['id'] }}"
                    onclick="if (!event.target.closest('button, a')) { window.location.href = '{{ $selectUrl }}'; }"
                    class="block cursor-pointer rounded-[22px] p-5 border transition {{ $isSelected ? 'bg-[#f8fbff] border-[#163672]/50 ring-1 ring-[#163672]/15 shadow-md' : 'bg-white hover:bg-[#f8fbff] border-slate-200/90 shadow-2xs' }}"
                >
                    <div class="flex items-start gap-4">
                        <!-- Left Icon Circle -->
                        @if($item['badgeType'] === 'urgent')
                            <div class="relative w-11 h-11 rounded-full bg-rose-600 text-white flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                                <span class="text-base">🚨</span>
                                @if($item['isUnread'])
                                    <span data-unread-dot="{{ $item['id'] }}" class="w-2.5 h-2.5 rounded-full bg-[#163672] ring-2 ring-white absolute -top-0.5 -right-0.5"></span>
                                @endif
                            </div>
                        @elseif($item['badgeType'] === 'admin')
                            <div class="relative w-11 h-11 rounded-full bg-blue-50 border border-blue-100 text-[#163672] flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-base">📅</span>
                                @if($item['isUnread'])
                                    <span data-unread-dot="{{ $item['id'] }}" class="w-2.5 h-2.5 rounded-full bg-[#163672] ring-2 ring-white absolute -top-0.5 -right-0.5"></span>
                                @endif
                            </div>
                        @elseif($item['badgeType'] === 'done')
                            <div class="relative w-11 h-11 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-base">🛡️</span>
                                @if($item['isUnread'])
                                    <span data-unread-dot="{{ $item['id'] }}" class="w-2.5 h-2.5 rounded-full bg-[#163672] ring-2 ring-white absolute -top-0.5 -right-0.5"></span>
                                @endif
                            </div>
                        @else
                            <div class="relative w-11 h-11 rounded-full bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-base">ℹ️</span>
                                @if($item['isUnread'])
                                    <span data-unread-dot="{{ $item['id'] }}" class="w-2.5 h-2.5 rounded-full bg-[#163672] ring-2 ring-white absolute -top-0.5 -right-0.5"></span>
                                @endif
                            </div>
                        @endif

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($item['badgeType'] === 'urgent')
                                        <span class="px-2.5 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-extrabold uppercase tracking-wider">
                                            {{ $item['badgeText'] }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 border border-blue-100 text-[#163672] text-[10px] font-extrabold uppercase tracking-wider">
                                            {{ $item['badgeText'] }}
                                        </span>
                                    @endif

                                    @if(!empty($item['code']))
                                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-[#163672] text-[10.5px] font-mono font-bold">
                                            {{ $item['code'] }}
                                        </span>
                                    @endif
                                </div>

                                @if($item['isUnread'] && $item['badgeType'] === 'urgent')
                                    <span data-unread-top="{{ $item['id'] }}" class="text-[11px] font-bold text-[#163672]">• Baru</span>
                                @else
                                    <span class="text-[11px] text-slate-500">{{ $item['timeText'] }}</span>
                                @endif
                            </div>

                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">
                                {{ $item['title'] }}
                            </h2>

                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed line-clamp-2">
                                {{ $item['summary'] }}
                            </p>

                            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11.5px]">
                                @if($item['badgeType'] === 'urgent')
                                    <span class="text-slate-500">⏱ {{ $item['timeText'] }}</span>
                                @elseif($item['isUnread'])
                                    <span data-unread-status="{{ $item['id'] }}" class="font-bold text-[#163672]">• Belum Dibaca</span>
                                @else
                                    <span data-unread-status="{{ $item['id'] }}" class="text-slate-500">✓✓ Sudah Dibaca</span>
                                @endif

                                @if($item['category'] === 'penugasan_baru')
                                    <button
                                        type="button"
                                        onclick="event.stopPropagation(); openAssignmentDetailModal('{{ $item['id'] }}')"
                                        class="cursor-pointer font-bold text-[#163672] hover:text-[#0e2a66] hover:underline inline-flex items-center gap-1 transition"
                                    >
                                        <span>{{ $item['actionLabel'] }}</span>
                                        <span>›</span>
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        onclick="event.stopPropagation(); openDocumentModal('{{ $item['id'] }}')"
                                        class="cursor-pointer font-bold text-[#163672] hover:text-[#0e2a66] hover:underline inline-flex items-center gap-1 transition"
                                    >
                                        <span>{{ $item['actionLabel'] }}</span>
                                        <span>›</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-[22px] bg-white border border-slate-200 p-10 text-center shadow-2xs">
                    <p class="text-sm font-bold text-slate-700">Tidak ada notifikasi pada kategori ini.</p>
                </div>
            @endforelse
        </div>

        <!-- RIGHT: Detail Pemberitahuan Drawer -->
        <div class="lg:col-span-5">
            @if($selectedNotification && !empty($selectedNotification['detail']))
                @php
                    $det = $selectedNotification['detail'];
                @endphp
                <div class="rounded-[24px] bg-white border border-[#163672]/25 p-6 shadow-md space-y-4 sticky top-6">
                    <!-- Top Drawer Header -->
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-[10px] font-extrabold">
                                ⚡ {{ $det['priorityBadge'] }}
                            </span>
                            <span class="text-[11px] font-mono font-bold text-[#163672]">
                                {{ $det['code'] }}
                            </span>
                        </div>
                    </div>

                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug">
                        {{ $det['headerTitle'] }}
                    </h3>

                    <!-- Image Box with Overlay Footer -->
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200 h-44 bg-slate-100">
                        <img
                            src="{{ $det['imageUrl'] }}"
                            alt="{{ $det['disasterType'] }}"
                            class="w-full h-full object-cover"
                        />
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent p-3 flex items-end justify-between gap-2 text-[10.5px]">
                            <span class="font-bold text-white">
                                📍 {{ $det['imageLocation'] }}
                            </span>
                            <span class="font-extrabold text-rose-300 text-right">
                                {{ $det['imageWaterLevel'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Info Rows -->
                    <div class="space-y-2.5 text-xs">
                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-500 font-medium">Jenis Bencana</span>
                            <strong class="text-slate-900 font-bold text-right">{{ $det['disasterType'] }}</strong>
                        </div>

                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-500 font-medium">Lokasi Lapangan</span>
                            <div class="text-right">
                                <p class="text-slate-900 font-bold">{{ $det['locationDistrict'] }}</p>
                                <p class="text-[10.5px] text-slate-500">{{ $det['locationSub'] }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3">
                                <p class="text-[10px] text-slate-500 font-medium">Waktu Penugasan</p>
                                <p class="text-[11px] font-bold text-slate-900 mt-0.5">{{ $det['assignedTime'] }}</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3">
                                <p class="text-[10px] text-slate-500 font-medium">Diterbitkan Oleh</p>
                                <p class="text-[11px] font-bold text-slate-900 mt-0.5">🛡️ {{ $det['issuedBy'] }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- INSTRUKSI KHUSUS & LOGISTIK -->
                    <div class="rounded-2xl bg-[#f8fbff] border border-blue-100 p-4 space-y-2.5">
                        <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-[#163672]">
                            ☑ INSTRUKSI KHUSUS &amp; LOGISTIK
                        </p>
                        <p class="text-xs text-slate-700 leading-relaxed">
                            {{ $det['instruction'] }}
                        </p>
                        <div class="pt-1 flex flex-wrap items-center gap-3 text-[11px] font-bold text-slate-700">
                            <span>👥 {{ $det['unitTag'] }}</span>
                            <span>•</span>
                            <span>🛟 {{ $det['equipmentTag'] }}</span>
                        </div>
                    </div>

                    <!-- Drawer Buttons: Lihat Penugasan / Lihat Berkas & Kembali -->
                    <div class="pt-1 grid grid-cols-2 gap-3">
                        @if(!empty($selectedNotification['assignmentId']))
                            <a
                                href="{{ route('petugas.assignments.show', $selectedNotification['assignmentId']) }}"
                                class="py-2.5 px-4 rounded-full bg-[#163672] hover:bg-[#0e2a66] text-white text-xs font-extrabold flex items-center justify-center gap-1.5 transition shadow-sm"
                            >
                                <span>✓ Lihat Penugasan</span>
                            </a>
                        @else
                            <button
                                type="button"
                                onclick="openDocumentModal('{{ $selectedNotification['id'] }}')"
                                class="py-2.5 px-4 rounded-full bg-[#163672] hover:bg-[#0e2a66] text-white text-xs font-extrabold flex items-center justify-center gap-1.5 transition shadow-sm cursor-pointer"
                            >
                                <span>📄 {{ $selectedNotification['actionLabel'] ?? 'Lihat Berkas' }}</span>
                            </button>
                        @endif

                        <a
                            href="{{ route('petugas.dashboard') }}"
                            class="py-2.5 px-4 rounded-full bg-white hover:bg-slate-50 text-slate-700 hover:text-[#163672] text-xs font-bold flex items-center justify-center gap-1.5 border border-slate-200 transition"
                        >
                            <span>← Kembali</span>
                        </a>
                    </div>

                    <!-- SOP Footer Note -->
                    <div class="rounded-xl bg-blue-50/70 border border-blue-100 p-3 text-[10.5px] text-slate-600 leading-relaxed">
                        ℹ️ Sesuai protokol SOP BPBD: Notifikasi ini otomatis ditandai terbaca saat Anda membuka detail penugasan. Jika tidak dibuka, status tetap <strong class="text-rose-600">Belum dibaca</strong>.
                    </div>
                </div>
            @endif
        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- POPUP 1: MODAL DETAIL PENUGASAN (Trigger: Buka Detail / Arsip Penugasan) -->
<!-- ========================================================================= -->
<div
    id="assignmentDetailModal"
    class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs p-4 sm:p-6 flex items-center justify-center"
    onclick="if (event.target === this) closeAssignmentDetailModal()"
    role="dialog"
    aria-modal="true"
    aria-labelledby="asgModalTitle"
>
    <div class="bg-white border border-slate-200 rounded-[26px] w-full max-w-3xl max-h-[90vh] overflow-y-auto shadow-2xl p-6 sm:p-8 space-y-6 text-slate-900">

        <!-- Header Row -->
        <div class="flex items-start justify-between gap-4">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span id="asgModalPriorityBadge" class="px-3 py-1 rounded-full bg-rose-600 text-white text-[10.5px] font-extrabold uppercase tracking-wider">
                        ! PRIORITAS TINGGI
                    </span>
                    <span id="asgModalCode" class="text-xs font-mono font-bold text-[#163672] bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-full">
                        #DISP-2024-092
                    </span>
                </div>

                <h2 id="asgModalTitle" class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Detail Penugasan
                </h2>

                <p class="text-xs sm:text-sm text-slate-600 flex items-center gap-1.5">
                    <span>📍</span>
                    <span id="asgModalLocation">Lokasi Lapangan</span>
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <span id="asgModalStatusBadge" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                    Menunggu Verifikasi
                </span>
                <button
                    type="button"
                    onclick="closeAssignmentDetailModal()"
                    class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-600 hover:text-slate-900 flex items-center justify-center text-sm font-bold transition cursor-pointer"
                    aria-label="Tutup popup detail penugasan"
                >
                    ✕
                </button>
            </div>
        </div>

        <!-- 3-Column Metadata Box -->
        <div id="asgModalMetaGrid" class="rounded-2xl bg-[#f8fbff] border border-slate-200/80 p-5 grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <p id="asgMeta1Label" class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">PELAPOR</p>
                <p id="asgMeta1Value" class="text-sm font-extrabold text-slate-900">-</p>
                <p id="asgMeta1Sub" class="text-xs text-slate-600 mt-0.5">-</p>
            </div>

            <div>
                <p id="asgMeta2Label" class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">WAKTU KEJADIAN</p>
                <p id="asgMeta2Value" class="text-sm font-extrabold text-slate-900">-</p>
                <p id="asgMeta2Sub" class="text-xs text-slate-600 mt-0.5">-</p>
            </div>

            <div>
                <p id="asgMeta3Label" class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">WAKTU LAPORAN</p>
                <p id="asgMeta3Value" class="text-sm font-extrabold text-slate-900">-</p>
                <p id="asgMeta3Sub" class="text-xs text-slate-600 mt-0.5">-</p>
            </div>
        </div>

        <!-- DESKRIPSI KEJADIAN -->
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">
                DESKRIPSI KEJADIAN
            </p>
            <div id="asgModalDescription" class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 sm:p-5 text-xs sm:text-sm text-slate-700 leading-relaxed">
                -
            </div>
        </div>

        <!-- DOKUMENTASI BUKTI LAPANGAN -->
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">
                DOKUMENTASI BUKTI LAPANGAN
            </p>
            <div class="relative rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                <img
                    id="asgModalImage"
                    src=""
                    alt="Dokumentasi Lapangan"
                    class="w-full h-56 sm:h-64 object-cover"
                />

                <!-- Overlay Box -->
                <div id="asgModalOverlayBox" class="absolute top-3 left-3 rounded-xl bg-slate-950/75 backdrop-blur-md border border-white/15 p-3 text-[11px] text-slate-200 space-y-1 max-w-xs">
                    <div class="grid grid-cols-12 gap-2">
                        <span class="col-span-4 text-slate-300">Lokasi:</span>
                        <span id="asgOverlayLoc" class="col-span-8 font-semibold text-white">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <span class="col-span-4 text-slate-300">Status:</span>
                        <span id="asgOverlayStatus" class="col-span-8 font-semibold text-white">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <span class="col-span-4 text-slate-300">Prioritas:</span>
                        <span id="asgOverlayPriority" class="col-span-8 font-semibold text-white">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <span class="col-span-5 text-slate-300">Info / Korban:</span>
                        <span id="asgOverlayVictims" class="col-span-7 font-semibold text-white">-</span>
                    </div>
                </div>

                <!-- Bottom Bar on Image -->
                <div class="bg-slate-950/85 px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span id="asgModalFooterLeft" class="font-bold text-white">🧭 -</span>
                    <span id="asgModalFooterRight" class="text-slate-300 font-semibold">-</span>
                </div>
            </div>
        </div>

        <!-- INSTRUKSI TUGAS RINGKAS -->
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2.5">
                INSTRUKSI TUGAS RINGKAS
            </p>
            <div id="asgModalInstructionsList" class="space-y-2.5"></div>
        </div>

        <!-- Footer Actions -->
        <div class="pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    onclick="closeAssignmentDetailModal()"
                    class="px-5 py-2.5 rounded-full bg-white hover:bg-slate-50 text-slate-700 hover:text-[#163672] text-xs font-bold border border-slate-200 transition cursor-pointer"
                >
                    Tutup
                </button>
                <a
                    id="asgModalFullLink"
                    href="#"
                    class="px-5 py-2.5 rounded-full bg-blue-50 hover:bg-blue-100 text-[#163672] text-xs font-bold border border-blue-200 transition"
                >
                    Buka Halaman Penuh ↗
                </a>
            </div>

            <div>
                <form id="asgModalAcceptForm" action="" method="POST" class="hidden">
                    @csrf
                    <input type="hidden" name="from_notifications" value="1">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    <input type="hidden" name="pilih" id="asgModalAcceptPilih" value="">
                    <button
                        type="submit"
                        class="px-10 py-2.5 rounded-full bg-[#163672] hover:bg-[#0e2a66] text-white text-xs sm:text-sm font-extrabold shadow-md transition cursor-pointer"
                    >
                        ✓ Diterima
                    </button>
                </form>

                <span id="asgModalAcceptedBadge" class="hidden px-7 py-2.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-extrabold">
                    ✓ Penugasan Telah Diterima
                </span>

                <span id="asgModalDoneBadge" class="hidden px-7 py-2.5 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-xs font-extrabold">
                    ✓ Operasi Telah Selesai
                </span>
            </div>
        </div>

    </div>
</div>

<!-- ========================================================================= -->
<!-- POPUP 2: MODAL LIHAT BERKAS (Trigger: Lihat Berkas / Dokumen SOP)        -->
<!-- ========================================================================= -->
<div
    id="documentPreviewModal"
    class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs p-4 sm:p-6 flex items-center justify-center"
    onclick="if (event.target === this) closeDocumentModal()"
    role="dialog"
    aria-modal="true"
    aria-labelledby="docModalTitle"
>
    <div class="bg-white border border-slate-200 rounded-[26px] w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl p-6 sm:p-8 space-y-5 text-slate-900">

        <!-- Header -->
        <div class="flex items-start justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span id="docModalTypeBadge" class="px-2.5 py-0.5 rounded-full bg-blue-50 border border-blue-200 text-[#163672] text-[10px] font-extrabold uppercase tracking-wider">
                        SURAT KETERANGAN IZIN
                    </span>
                    <span id="docModalCode" class="text-[11px] font-mono font-bold text-slate-600">
                        #IZIN-2024-019
                    </span>
                    <span id="docModalStatusBadge" class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold">
                        ✓ Disetujui &amp; Terverifikasi
                    </span>
                </div>

                <h2 id="docModalTitle" class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                    Pratinjau Berkas
                </h2>

                <p id="docModalNumber" class="text-xs font-mono text-slate-500">
                    No. -
                </p>
            </div>

            <button
                type="button"
                onclick="closeDocumentModal()"
                class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-600 hover:text-slate-900 flex items-center justify-center text-sm font-bold transition cursor-pointer shrink-0"
                aria-label="Tutup popup lihat berkas"
            >
                ✕
            </button>
        </div>

        <!-- Formal Printable Document Sheet -->
        <div id="documentPrintableSheet" class="bg-white text-slate-900 rounded-2xl p-6 sm:p-8 shadow-xs border border-slate-200 space-y-5">
            <!-- Kop Surat Resmi BPBD Kota Manado -->
            <div class="border-b-2 border-slate-900 pb-4 text-center space-y-1">
                <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.2em] text-slate-600">
                    PEMERINTAH KOTA MANADO
                </p>
                <h3 class="text-sm sm:text-base font-extrabold uppercase tracking-wide text-slate-950">
                    BADAN PENANGGULANGAN BENCANA DAERAH (BPBD)
                </h3>
                <p class="text-[10.5px] text-slate-500">
                    Pusdalops PB &amp; Posko Komando Tikala • Kota Manado, Sulawesi Utara
                </p>
            </div>

            <!-- Judul & Nomor Dokumen -->
            <div class="text-center space-y-1">
                <h4 id="sheetDocTitle" class="text-sm font-extrabold uppercase underline decoration-slate-400 underline-offset-4 text-slate-900">
                    SURAT KETERANGAN IZIN
                </h4>
                <p id="sheetDocNumber" class="text-xs font-mono text-slate-600">
                    No. -
                </p>
            </div>

            <!-- Metadata Berkas Table -->
            <div id="docModalFields" class="rounded-xl bg-slate-50 border border-slate-200 divide-y divide-slate-200 text-xs">
                <!-- Populated by JS -->
            </div>

            <!-- Blok Pengesahan Digital -->
            <div class="pt-3 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800">
                    <span class="text-sm">🛡️</span>
                    <div class="text-[10px] leading-tight">
                        <p class="font-extrabold uppercase tracking-wider">TERVERIFIKASI DIGITAL • BPBD MANADO</p>
                        <p id="sheetApprovedAt" class="text-emerald-700 font-medium">-</p>
                    </div>
                </div>

                <div class="text-left sm:text-right text-xs">
                    <p class="text-[11px] text-slate-500">Manado, <span id="sheetIssuedDate">-</span></p>
                    <p id="sheetSignerTitle" class="text-[11px] font-semibold text-slate-700 mt-0.5">-</p>
                    <p id="sheetApprovedBy" class="text-xs font-extrabold text-slate-950 mt-4 underline decoration-slate-300 underline-offset-4">-</p>
                </div>
            </div>

            <!-- Catatan Kaki Keabsahan -->
            <div class="pt-3 border-t border-slate-200">
                <p id="docModalNotes" class="text-[10.5px] text-slate-500 italic leading-relaxed">
                    -
                </p>
            </div>
        </div>

        <!-- Attachment File Info Bar -->
        <div class="rounded-2xl bg-slate-50 border border-slate-200/80 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-center text-xs font-extrabold shrink-0">
                    PDF
                </div>
                <div class="min-w-0">
                    <p id="docModalFileName" class="text-xs font-bold text-slate-900 truncate">berkas.pdf</p>
                    <p id="docModalFileSize" class="text-[10.5px] text-slate-500">248 KB • Dokumen Elektronik Resmi</p>
                </div>
            </div>

            <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10.5px] font-bold">
                ✓ Terverifikasi
            </span>
        </div>

        <!-- Footer Actions -->
        <div class="pt-2 flex flex-wrap items-center justify-end gap-3">
            <button
                type="button"
                onclick="printDocumentPreview()"
                class="px-6 py-2.5 rounded-full bg-[#163672] hover:bg-[#0e2a66] text-white text-xs font-extrabold shadow-sm transition cursor-pointer inline-flex items-center gap-1.5"
            >
                <span>🖨 Cetak / Simpan PDF</span>
            </button>
            <button
                type="button"
                onclick="closeDocumentModal()"
                class="px-6 py-2.5 rounded-full bg-white hover:bg-slate-50 text-slate-700 hover:text-[#163672] text-xs font-bold border border-slate-200 transition cursor-pointer"
            >
                Tutup
            </button>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const PETUGAS_NOTIFICATIONS = @json($allNotifications);
    const PETUGAS_ASSIGNMENTS = @json($assignmentsById);
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function findNotificationById(notifId) {
        return PETUGAS_NOTIFICATIONS.find(n => n.id === notifId) || null;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    function updateUnreadVisuals(notifId, unreadCount) {
        const notif = findNotificationById(notifId);
        if (notif) {
            notif.isUnread = false;
        }

        const dotEl = document.querySelector(`[data-unread-dot="${notifId}"]`);
        if (dotEl) dotEl.remove();

        const topEl = document.querySelector(`[data-unread-top="${notifId}"]`);
        if (topEl && notif) {
            topEl.className = 'text-[11px] text-slate-500';
            topEl.textContent = notif.timeText || '';
        }

        const statusEl = document.querySelector(`[data-unread-status="${notifId}"]`);
        if (statusEl) {
            statusEl.className = 'text-slate-500';
            statusEl.textContent = '✓✓ Sudah Dibaca';
        }

        const tabCountEl = document.getElementById('tabUnreadCount');
        if (tabCountEl && typeof unreadCount === 'number') {
            tabCountEl.textContent = unreadCount;
        }

        const sidebarBadge = document.getElementById('sidebarUnreadBadge');
        if (sidebarBadge && typeof unreadCount === 'number') {
            if (unreadCount <= 0) {
                sidebarBadge.remove();
            } else {
                sidebarBadge.textContent = unreadCount;
            }
        }
    }

    function markNotifAsRead(notifId) {
        const notif = findNotificationById(notifId);
        if (!notif || !notif.isUnread) return;

        fetch(`/petugas/notifikasi/${encodeURIComponent(notifId)}/baca`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.ok ? res.json() : null)
        .then(data => {
            if (data && data.success) {
                updateUnreadVisuals(notifId, data.unreadCount);
            }
        })
        .catch(() => {});
    }

    function openAssignmentDetailModal(notifId) {
        const notif = findNotificationById(notifId);
        if (!notif) return;

        const det = notif.detail || {};
        const assignment = notif.assignmentId ? PETUGAS_ASSIGNMENTS[notif.assignmentId] : null;
        const isArchive = notif.badgeType === 'done';
        const useAssignmentData = assignment && (!isArchive || ('#' + assignment.id.toLowerCase()) === (notif.code || '').toLowerCase());

        const priorityBadgeEl = document.getElementById('asgModalPriorityBadge');
        const statusBadgeEl = document.getElementById('asgModalStatusBadge');

        if (isArchive) {
            priorityBadgeEl.className = 'px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-[10.5px] font-extrabold uppercase tracking-wider';
            priorityBadgeEl.textContent = det.priorityBadge || 'OPERASI SELESAI';
            statusBadgeEl.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold';
            statusBadgeEl.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500"></span><span>Operasi Selesai</span>';
        } else if (useAssignmentData && assignment.priorityLevel === 'high') {
            priorityBadgeEl.className = 'px-3 py-1 rounded-full bg-rose-600 text-white text-[10.5px] font-extrabold uppercase tracking-wider';
            priorityBadgeEl.textContent = '! PRIORITAS TINGGI';
        } else {
            priorityBadgeEl.className = 'px-3 py-1 rounded-full bg-[#163672] text-white text-[10.5px] font-extrabold uppercase tracking-wider';
            priorityBadgeEl.textContent = det.priorityBadge || 'PRIORITAS SEDANG';
        }

        if (!isArchive && useAssignmentData) {
            if (assignment.statusKey === 'menunggu_verifikasi') {
                statusBadgeEl.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold';
                statusBadgeEl.innerHTML = `<span class="w-2 h-2 rounded-full bg-rose-500"></span><span>${escapeHtml(assignment.statusBadgeDetail || 'Menunggu Verifikasi')}</span>`;
            } else {
                statusBadgeEl.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold';
                statusBadgeEl.innerHTML = `<span class="w-2 h-2 rounded-full bg-emerald-500"></span><span>${escapeHtml(assignment.statusBadgeDetail || 'Sedang Ditangani')}</span>`;
            }
        }

        document.getElementById('asgModalCode').textContent = (useAssignmentData ? assignment.dispatchCode : null) || det.code || notif.code || '-';
        document.getElementById('asgModalTitle').textContent = (useAssignmentData ? assignment.title : null) || det.disasterType || notif.title;
        document.getElementById('asgModalLocation').textContent = (useAssignmentData ? assignment.locationDetailHeader : null) || `${det.locationDistrict || ''}${det.locationSub ? ', ' + det.locationSub : ''}`;

        // Metadata 3 columns
        if (useAssignmentData) {
            document.getElementById('asgMeta1Label').textContent = 'PELAPOR';
            document.getElementById('asgMeta1Value').textContent = assignment.reporterName || '-';
            document.getElementById('asgMeta1Sub').textContent = assignment.reporterPhone || '-';

            document.getElementById('asgMeta2Label').textContent = 'WAKTU KEJADIAN';
            document.getElementById('asgMeta2Value').textContent = assignment.incidentDate || '-';
            document.getElementById('asgMeta2Sub').textContent = assignment.incidentTime || '-';

            document.getElementById('asgMeta3Label').textContent = 'WAKTU LAPORAN';
            document.getElementById('asgMeta3Value').textContent = assignment.reportDate || '-';
            document.getElementById('asgMeta3Sub').textContent = assignment.reportTime || '-';
        } else {
            document.getElementById('asgMeta1Label').textContent = 'DITERBITKAN OLEH';
            document.getElementById('asgMeta1Value').textContent = det.issuedBy || 'BPBD Manado';
            document.getElementById('asgMeta1Sub').textContent = det.unitTag || 'Tim Reaksi Cepat';

            document.getElementById('asgMeta2Label').textContent = 'WAKTU PENUGASAN';
            document.getElementById('asgMeta2Value').textContent = det.assignedTime || notif.timeText || '-';
            document.getElementById('asgMeta2Sub').textContent = det.priorityBadge || '-';

            document.getElementById('asgMeta3Label').textContent = 'UNIT & LOGISTIK';
            document.getElementById('asgMeta3Value').textContent = det.unitTag || '-';
            document.getElementById('asgMeta3Sub').textContent = det.equipmentTag || '-';
        }

        // Deskripsi
        document.getElementById('asgModalDescription').textContent = (useAssignmentData ? assignment.descriptionDetail : null) || notif.summary || det.instruction || '-';

        // Foto & Overlay
        document.getElementById('asgModalImage').src = (useAssignmentData ? assignment.imageUrl : null) || det.imageUrl || '';
        document.getElementById('asgOverlayLoc').textContent = (useAssignmentData ? assignment.fieldLocationOverlay : null) || det.imageLocation || '-';
        document.getElementById('asgOverlayStatus').textContent = (useAssignmentData ? assignment.fieldStatusOverlay : null) || det.priorityBadge || '-';
        document.getElementById('asgOverlayPriority').textContent = (useAssignmentData ? assignment.fieldPriorityOverlay : null) || det.priorityBadge || '-';
        document.getElementById('asgOverlayVictims').textContent = (useAssignmentData ? assignment.fieldVictimsOverlay : null) || det.imageWaterLevel || '-';
        document.getElementById('asgModalFooterLeft').textContent = '🧭 ' + ((useAssignmentData ? assignment.fieldFooterAddress : null) || det.imageLocation || '-');
        document.getElementById('asgModalFooterRight').textContent = (useAssignmentData ? assignment.fieldVerifiedBy : null) || det.issuedBy || 'Terverifikasi Pusdalops';

        // Instruksi List
        const instList = document.getElementById('asgModalInstructionsList');
        const instructions = (useAssignmentData && Array.isArray(assignment.instructions) && assignment.instructions.length > 0)
            ? assignment.instructions
            : (det.instruction ? [det.instruction] : []);

        instList.innerHTML = instructions.map((text, idx) => `
            <div class="rounded-xl bg-[#f8fbff] border border-slate-200/80 px-4 py-3 flex items-center gap-3.5">
                <span class="w-6 h-6 rounded-full bg-[#163672] text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                    ${idx + 1}
                </span>
                <p class="text-xs sm:text-sm text-slate-700 font-medium">${escapeHtml(text)}</p>
            </div>
        `).join('');

        // Footer buttons: full page link & accept form
        const fullLink = document.getElementById('asgModalFullLink');
        const acceptForm = document.getElementById('asgModalAcceptForm');
        const acceptedBadge = document.getElementById('asgModalAcceptedBadge');
        const doneBadge = document.getElementById('asgModalDoneBadge');

        acceptForm.classList.add('hidden');
        acceptedBadge.classList.add('hidden');
        doneBadge.classList.add('hidden');

        if (notif.assignmentId && assignment) {
            fullLink.href = `/petugas/penugasan/${encodeURIComponent(assignment.id)}`;
            fullLink.classList.remove('hidden');

            if (isArchive) {
                doneBadge.classList.remove('hidden');
            } else if (assignment.statusKey === 'menunggu_verifikasi') {
                acceptForm.action = `/petugas/penugasan/${encodeURIComponent(assignment.id)}/terima`;
                document.getElementById('asgModalAcceptPilih').value = notif.id;
                acceptForm.classList.remove('hidden');
            } else {
                acceptedBadge.classList.remove('hidden');
            }
        } else {
            fullLink.classList.add('hidden');
            if (isArchive) {
                doneBadge.classList.remove('hidden');
            }
        }

        document.getElementById('assignmentDetailModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        markNotifAsRead(notifId);
    }

    function closeAssignmentDetailModal() {
        document.getElementById('assignmentDetailModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function openDocumentModal(notifId) {
        const notif = findNotificationById(notifId);
        if (!notif) return;

        const doc = notif.document || {};
        const det = notif.detail || {};

        document.getElementById('docModalTypeBadge').textContent = doc.docType || notif.badgeText || 'DOKUMEN RESMI';
        document.getElementById('docModalCode').textContent = doc.docCode || det.code || '-';
        document.getElementById('docModalStatusBadge').textContent = '✓ ' + (doc.statusLabel || det.imageWaterLevel || 'Terverifikasi');
        document.getElementById('docModalTitle').textContent = doc.docTitle || notif.title || 'Pratinjau Berkas';
        document.getElementById('docModalNumber').textContent = doc.docNumber || ('Kode: ' + (doc.docCode || det.code || '-'));

        document.getElementById('sheetDocTitle').textContent = doc.docType || 'DOKUMEN RESMI BPBD';
        document.getElementById('sheetDocNumber').textContent = doc.docNumber || '';
        document.getElementById('sheetApprovedAt').textContent = doc.approvedAt || det.assignedTime || '-';
        document.getElementById('sheetIssuedDate').textContent = doc.issuedDate || '-';
        document.getElementById('sheetSignerTitle').textContent = doc.signerTitle || 'Posko Induk BPBD Kota Manado';
        document.getElementById('sheetApprovedBy').textContent = doc.approvedBy || det.issuedBy || 'Admin BPBD Manado';
        document.getElementById('docModalNotes').textContent = doc.notes || det.instruction || '';

        const fieldsContainer = document.getElementById('docModalFields');
        const fields = Array.isArray(doc.fields) && doc.fields.length > 0
            ? doc.fields
            : [
                { label: 'Judul', value: notif.title },
                { label: 'Diterbitkan Oleh', value: det.issuedBy || 'BPBD Manado' },
                { label: 'Waktu', value: det.assignedTime || notif.timeText },
                { label: 'Keterangan', value: det.instruction || notif.summary },
            ];

        fieldsContainer.innerHTML = fields.map(f => `
            <div class="px-4 py-2.5 grid grid-cols-1 sm:grid-cols-12 gap-1 sm:gap-3">
                <span class="sm:col-span-4 font-semibold text-slate-500">${escapeHtml(f.label)}</span>
                <span class="sm:col-span-8 font-bold text-slate-900">${escapeHtml(f.value)}</span>
            </div>
        `).join('');

        document.getElementById('docModalFileName').textContent = doc.fileName || 'Dokumen_BPBD_Manado.pdf';
        document.getElementById('docModalFileSize').textContent = `${doc.fileSize || '256 KB'} • Dokumen Elektronik Resmi`;

        document.getElementById('documentPreviewModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        markNotifAsRead(notifId);
    }

    function closeDocumentModal() {
        document.getElementById('documentPreviewModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function printDocumentPreview() {
        const sheet = document.getElementById('documentPrintableSheet');
        if (!sheet) return;

        const title = document.getElementById('docModalTitle')?.textContent || 'Berkas BPBD SiagaManado';
        const printWin = window.open('', '_blank', 'width=850,height=900');
        if (!printWin) {
            window.print();
            return;
        }

        printWin.document.write(`
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <title>${escapeHtml(title)}</title>
                <script src="https://cdn.tailwindcss.com"><\/script>
            </head>
            <body class="bg-white p-8 font-sans text-slate-900">
                <div class="max-w-2xl mx-auto">
                    ${sheet.outerHTML}
                </div>
                <script>
                    window.onload = function() { setTimeout(function() { window.print(); }, 400); };
                <\/script>
            </body>
            </html>
        `);
        printWin.document.close();
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAssignmentDetailModal();
            closeDocumentModal();
        }
    });
</script>
@endpush
