@extends('layouts.app')
@section('title', 'Dashboard - Katalog Peralatan')
@section('page_title', 'Ringkasan Katalog Peralatan')
@section('page_actions')
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('equipment.create') }}" class="ops-btn ops-btn-primary ops-btn-sm"><x-ui.icon name="plus" class="w-3.5 h-3.5" /> Tambah Peralatan</a>
    @endif
@endsection

@section('content')
@php
    $kpis = [
        ['Total Peralatan', $total, 'package', '#0089E8'],
        ['Aktif', $active, 'check-circle', '#69D6D0'],
        ['Nonaktif', $inactive, 'x-circle', '#E85B64'],
        ['Kategori', $categoryCount, 'layers', '#A98BEA'],
    ];
@endphp
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
    @foreach ($kpis as [$label, $value, $icon, $color])
        <div class="ops-panel p-4 flex items-center justify-between gap-3">
            <div>
                <div class="ops-kpi-value">{{ $value }}</div>
                <div class="ops-kpi-label mt-1.5">{{ $label }}</div>
            </div>
            <span class="w-9 h-9 rounded-[2px] flex items-center justify-center" style="background: {{ $color }}22; color: {{ $color }}">
                <x-ui.icon :name="$icon" class="w-4.5 h-4.5" />
            </span>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
    <x-ui.panel title="Peralatan per Kategori" :headerIcon="true" class="xl:col-span-1">
        @php $max = max(1, $perCategory->max('equipment_count')); @endphp
        <div class="space-y-3">
            @forelse ($perCategory as $c)
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-[#E8E8E8]">{{ $c->name }}</span>
                        <span class="text-[#A3A3A3] tabular-nums">{{ $c->equipment_count }}</span>
                    </div>
                    <div class="h-1.5 bg-[#171717] rounded-[1px]">
                        <div class="h-1.5 bg-[#0089E8] rounded-[1px]" style="width: {{ round($c->equipment_count / $max * 100) }}%"></div>
                    </div>
                </div>
            @empty
                <div class="text-xs text-[#777777] text-center py-4">Belum ada kategori.</div>
            @endforelse
        </div>
    </x-ui.panel>

    <x-ui.panel title="Peralatan Terbaru" :padded="false" :headerIcon="true" class="xl:col-span-2">
        <x-slot:actions>
            <a href="{{ route('equipment.index') }}" class="text-xs text-[#0089E8] hover:underline">Lihat semua</a>
        </x-slot:actions>
        <div class="overflow-x-auto">
            <table class="ops-table">
                <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recent as $e)
                        <tr>
                            <td class="font-medium font-mono text-[12px]">{{ $e->code }}</td>
                            <td>{{ $e->name }}</td>
                            <td class="text-[#A3A3A3]">{{ $e->category->name }}</td>
                            <td><x-ui.badge :variant="$e->is_active ? 'success' : 'neutral'">{{ $e->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-[#777777] py-6">Belum ada data peralatan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.panel>
</div>
@endsection
