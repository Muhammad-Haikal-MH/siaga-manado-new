@extends('admin.layouts.admin')

@section('title', ($item ? 'Edit' : 'Tambah') . ' Konten — SiagaManado')

@section('content')
@php
    $prefix = $type === 'news' ? 'admin.berita' : 'admin.mitigasi';
    $label = $type === 'news' ? 'Berita' : 'Mitigasi';
@endphp
<div class="max-w-3xl space-y-6">
    <a href="{{ route($prefix . '.index') }}" class="text-sm text-blue-300">← Kembali ke {{ $label }}</a>
    <h1 class="text-2xl font-extrabold text-white">{{ $item ? 'Edit' : 'Tambah' }} {{ $label }}</h1>
    <p class="text-sm text-slate-400">Simpan sebagai draft atau terbitkan agar dapat dibaca warga.</p>

    @if($errors->any())
        <div class="rounded-xl border border-rose-700 bg-rose-950 p-4 text-sm text-rose-200">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $item ? route($prefix . '.update', $item->id) : route($prefix . '.store') }}" class="space-y-5 rounded-2xl border border-[#1b253e] bg-[#101728] p-6">
        @csrf
        <div>
            <label for="title" class="mb-1 block text-xs font-bold text-slate-300">Judul {{ $label }}</label>
            <input id="title" name="title" required maxlength="200" value="{{ old('title', $item?->title) }}" class="w-full rounded-xl border border-slate-700 bg-[#0c1222] px-4 py-3 text-sm text-white">
        </div>
        <div>
            <label for="category" class="mb-1 block text-xs font-bold text-slate-300">{{ $type === 'news' ? 'Kategori' : 'Jenis bencana' }}</label>
            <input id="category" name="category" maxlength="100" value="{{ old('category', $item?->category) }}" class="w-full rounded-xl border border-slate-700 bg-[#0c1222] px-4 py-3 text-sm text-white">
        </div>
        <div>
            <label for="summary" class="mb-1 block text-xs font-bold text-slate-300">Ringkasan</label>
            <textarea id="summary" name="summary" required rows="3" maxlength="1000" class="w-full rounded-xl border border-slate-700 bg-[#0c1222] px-4 py-3 text-sm text-white">{{ old('summary', $item?->summary) }}</textarea>
        </div>
        <div>
            <label for="body" class="mb-1 block text-xs font-bold text-slate-300">Isi {{ $label }}</label>
            <textarea id="body" name="body" required rows="12" class="w-full rounded-xl border border-slate-700 bg-[#0c1222] px-4 py-3 text-sm text-white">{{ old('body', $item?->body) }}</textarea>
        </div>
        <div>
            <label for="image_url" class="mb-1 block text-xs font-bold text-slate-300">URL gambar (opsional)</label>
            <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $item?->image_url) }}" class="w-full rounded-xl border border-slate-700 bg-[#0c1222] px-4 py-3 text-sm text-white">
        </div>
        <div>
            <label for="status" class="mb-1 block text-xs font-bold text-slate-300">Status</label>
            <select id="status" name="status" class="w-full rounded-xl border border-slate-700 bg-[#0c1222] px-4 py-3 text-sm text-white">
                <option value="draft" @selected(old('status', $item?->status ?? 'draft') === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $item?->status) === 'published')>Terbitkan</option>
            </select>
        </div>
        <button class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white hover:bg-blue-500">Simpan {{ $label }}</button>
    </form>
</div>
@endsection
