@extends('layouts.petugas')

@section('title', 'Penugasan Petugas Lapangan — SiagaManado')

@section('content')
<div class="max-w-5xl space-y-6">

    <!-- Page Title -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Penugasan Petugas Lapangan
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-1">
            Daftar perintah tugas lapangan dan status penanganan kejadian bencana di wilayah Kota Manado.
        </p>
    </div>

    <!-- 3 Summary Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <!-- Card 1: PENUGASAN AKTIF -->
        <div class="rounded-[22px] bg-white border border-slate-200/90 p-5 flex items-center justify-between shadow-sm">
            <div>
                <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500">
                    PENUGASAN AKTIF
                </p>
                <div class="mt-2 flex items-baseline gap-1.5">
                    <span class="text-3xl font-extrabold text-[#163672]">2</span>
                    <span class="text-xs font-semibold text-slate-600">Tugas</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5">
                    1 Prioritas Tinggi Lapangan
                </p>
            </div>
            <div class="w-11 h-11 rounded-full bg-blue-50 border border-blue-100 text-[#163672] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>

        <!-- Card 2: MENUNGGU KONFIRMASI -->
        <div class="rounded-[22px] bg-white border border-slate-200/90 p-5 flex items-center justify-between shadow-sm">
            <div>
                <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500">
                    MENUNGGU KONFIRMASI
                </p>
                <div class="mt-2 flex items-baseline gap-1.5">
                    <span class="text-3xl font-extrabold text-rose-600">1</span>
                    <span class="text-xs font-semibold text-slate-600">Tugas</span>
                </div>
                <p class="text-[11px] text-rose-600 font-semibold mt-1.5">
                    Butuh verifikasi segera
                </p>
            </div>
            <div class="w-11 h-11 rounded-full bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
        </div>

        <!-- Card 3: PENUGASAN SELESAI -->
        <div class="rounded-[22px] bg-white border border-slate-200/90 p-5 flex items-center justify-between shadow-sm">
            <div>
                <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500">
                    PENUGASAN SELESAI
                </p>
                <div class="mt-2 flex items-baseline gap-1.5">
                    <span class="text-3xl font-extrabold text-slate-900">18</span>
                    <span class="text-xs font-semibold text-slate-600">Tugas</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5">
                    Bulan Operasional Oktober
                </p>
            </div>
            <div class="w-11 h-11 rounded-full bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Assignments List Cards -->
    <div class="space-y-5">
        @foreach($assignments as $idx => $item)
            <div class="rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm space-y-4 hover:border-[#163672]/30 transition">
                <!-- Card Top Metadata Bar -->
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-[#163672] text-[11px] font-mono font-bold">
                            {{ $item['dispatchCode'] }}
                        </span>

                        @if($item['priorityLevel'] === 'high')
                            <span class="px-3 py-1 rounded-full bg-rose-600 text-white text-[11px] font-extrabold">
                                ✱ {{ $item['priority'] }}
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-[11px] font-bold">
                                {{ $item['priority'] }}
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-1.5 text-xs font-medium text-slate-500">
                        <span>⏱</span>
                        <span>{{ $item['timeAgo'] }}</span>
                    </div>
                </div>

                <!-- Main Body: Thumbnail + Info -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                    <div class="md:col-span-3 relative rounded-xl overflow-hidden h-32 bg-slate-100 border border-slate-200">
                        <img
                            src="{{ $item['imageUrl'] }}"
                            alt="{{ $item['title'] }}"
                            class="w-full h-full object-cover"
                        />
                        @if($idx === 0)
                            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded bg-slate-950/80 text-[10px] font-bold text-white">
                                Foto Laporan
                            </span>
                        @endif
                    </div>

                    <div class="md:col-span-9 space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="text-[#163672] text-base">
                                {{ $item['disasterType'] === 'Banjir' ? '🌊' : '⛰️' }}
                            </span>
                            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">
                                {{ $item['title'] }}
                            </h2>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                            <span>📍 {{ $item['locationFull'] }}</span>
                            @if(!empty($item['zoneTag']))
                                <span class="px-2.5 py-0.5 rounded-md bg-rose-50 border border-rose-200 text-rose-700 text-[10.5px] font-bold">
                                    {{ $item['zoneTag'] }}
                                </span>
                            @endif
                        </div>

                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            {{ $item['summaryList'] }}
                        </p>
                    </div>
                </div>

                @if($item['priorityLevel'] === 'high')
                    <!-- Partner Lapangan Bar -->
                    <div class="rounded-xl bg-[#f8fbff] border border-slate-200/80 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-50 border border-blue-100 text-[#163672] flex items-center justify-center text-xs">
                                👥
                            </div>
                            <div>
                                <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                    PARTNER LAPANGAN
                                </p>
                                <p class="text-xs text-slate-700">
                                    <strong class="font-bold text-slate-900">{{ $item['partnerName'] }}</strong>
                                    <span class="text-slate-500">{{ $item['partnerRole'] }}</span>
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-bold">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span>{{ $item['status'] }}</span>
                        </span>
                    </div>

                    <!-- Bottom Buttons for Priority Card -->
                    <div class="pt-1 flex flex-wrap items-center justify-end gap-3">
                        <a
                            href="https://www.google.com/maps?q={{ $item['latitude'] }},{{ $item['longitude'] }}"
                            target="_blank"
                            rel="noreferrer"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-slate-50 text-slate-700 hover:text-[#163672] text-xs font-bold border border-slate-200 transition shadow-2xs"
                        >
                            <span>🧭 Panduan Rute GPS</span>
                        </a>

                        <a
                            href="{{ route('petugas.assignments.show', $item['id']) }}"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#163672] hover:bg-[#0e2a66] text-white text-xs font-extrabold transition shadow-sm"
                        >
                            <span>Lihat Detail Penugasan →</span>
                        </a>
                    </div>
                @else
                    <!-- Bottom Bar for Medium Cards -->
                    <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-[#163672] text-[11px] font-bold">
                            <span class="w-2 h-2 rounded-full bg-[#163672]"></span>
                            <span>{{ $item['status'] }}</span>
                        </span>

                        <a
                            href="{{ route('petugas.assignments.show', $item['id']) }}"
                            class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-white hover:bg-slate-50 text-slate-700 hover:text-[#163672] text-xs font-bold border border-slate-200 transition shadow-2xs"
                        >
                            <span>Lihat Detail ›</span>
                        </a>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

</div>
@endsection
