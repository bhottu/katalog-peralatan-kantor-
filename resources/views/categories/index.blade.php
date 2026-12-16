@extends('layouts.app')
@section('title', 'Kategori - Katalog Peralatan')
@section('page_title', 'Kategori Peralatan')
@php($isAdmin = auth()->user()->role === 'admin')
@section('page_actions')
    @if ($isAdmin)
        <button type="button" class="ops-btn ops-btn-primary ops-btn-sm" @click="$dispatch('open-category')"><x-ui.icon name="plus" class="w-3.5 h-3.5" /> Tambah Kategori</button>
    @endif
@endsection

@section('content')
<x-ui.panel title="Daftar Kategori" :padded="false" :headerIcon="true">
    <div class="overflow-x-auto">
        <table class="ops-table">
            <thead><tr><th class="w-14">No</th><th>Nama Kategori</th><th class="text-right">Jumlah Peralatan</th><th>Dibuat</th></tr></thead>
            <tbody>
                @forelse ($categories as $c)
                    <tr>
                        <td class="text-[#777777] tabular-nums">{{ $loop->iteration }}</td>
                        <td class="font-medium">{{ $c->name }}</td>
                        <td class="text-right tabular-nums">{{ $c->equipment_count }}</td>
                        <td class="text-[#A3A3A3] whitespace-nowrap">{{ $c->created_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-[#777777] py-8">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-ui.panel>

@if ($isAdmin)
<div x-data="{ open: {{ $errors->has('name') ? 'true' : 'false' }} }"
     @open-category.window="open = true; $nextTick(() => $refs.name.focus())"
     @keydown.escape.window="open = false">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70" @click.self="open = false">
        <form method="POST" action="{{ route('categories.store') }}" novalidate class="ops-panel bg-[#1F1F1F] w-full max-w-md shadow-xl">
            @csrf
            <div class="ops-panel-header"><h2 class="ops-panel-title">Tambah Kategori</h2>
                <button type="button" @click="open = false" aria-label="Tutup" class="text-[#777777] hover:text-[#E8E8E8]"><x-ui.icon name="x" class="w-4 h-4" /></button></div>
            <div class="p-4">
                <label class="ops-label" for="category_name">Nama Kategori <span class="text-[#E85B64]">*</span></label>
                <input id="category_name" name="name" x-ref="name" maxlength="255" value="{{ old('name') }}"
                       class="ops-input w-full @error('name') is-invalid @enderror">
                @error('name')<div class="ops-error">{{ $message }}</div>@enderror
            </div>
            <div class="px-4 pb-4 flex justify-end gap-2">
                <button type="button" @click="open = false" class="ops-btn ops-btn-secondary ops-btn-sm">Batal</button>
                <button class="ops-btn ops-btn-primary ops-btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
