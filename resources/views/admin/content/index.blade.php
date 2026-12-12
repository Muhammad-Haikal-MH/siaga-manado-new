@extends('admin.layouts.admin')

@section('title', ($type === 'news' ? 'Kelola Berita' : 'Kelola Mitigasi') . ' — SiagaManado')

@section('content')
@php
    $prefix = $type === 'news' ? 'admin.berita' : 'admin.mitigasi';
    $label = $type === 'news' ? 'Berita' : 'Mitigasi';
@endphp
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Kelola {{ $label }}</h1>
            <p class="text-xs text-slate-400 mt-1">Konten terbit tampil pada website warga, diurutkan dari publikasi terbaru.</p>
        </div>
        <a href="{{ route($prefix . '.create') }}" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white hover:bg-blue-500">+ Tambah {{ $label }}</a>
    </div>

    @if(session('success')) <div class="rounded-xl border border-emerald-700 bg-emerald-950 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div> @endif

    <form method="GET" class="flex gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari judul {{ strtolower($label) }}" class="w-full max-w-md rounded-xl border border-slate-700 bg-[#101728] px-4 py-2 text-sm text-white">
        <button class="rounded-xl bg-slate-700 px-4 py-2 text-sm font-bold text-white">Cari</button>
    </form>

    <div class="space-y-3">
        @forelse($items as $item)
            <article class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#1b253e] bg-[#101728] p-5">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $item->status === 'published' ? 'bg-emerald-900 text-emerald-200' : 'bg-amber-900 text-amber-200' }}">{{ ucfirst($item->status) }}</span>
                        <span class="text-xs text-slate-400">{{ $item->published_at?->format('d M Y, H:i') ?? 'Belum terbit' }}</span>
                    </div>
                    <h2 class="mt-2 text-base font-bold text-white">{{ $item->title }}</h2>
                    <p class="mt-1 text-xs text-slate-400">{{ $item->summary }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route($prefix . '.edit', $item->id) }}" class="rounded-lg bg-blue-700 px-3 py-2 text-xs font-bold text-white">Edit</a>
                    @if($item->status === 'draft')
                        <form method="POST" action="{{ route($prefix . '.publish', $item->id) }}">@csrf<button class="rounded-lg bg-emerald-700 px-3 py-2 text-xs font-bold text-white">Publish</button></form>
                    @endif
                    <form method="POST" action="{{ route($prefix . '.delete', $item->id) }}" onsubmit="return confirm('Hapus konten ini?')">@csrf @method('DELETE')<button class="rounded-lg bg-rose-700 px-3 py-2 text-xs font-bold text-white">Hapus</button></form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-[#1b253e] bg-[#101728] p-10 text-center text-sm text-slate-400">Belum ada konten.</div>
        @endforelse
    </div>
</div>
@endsection
