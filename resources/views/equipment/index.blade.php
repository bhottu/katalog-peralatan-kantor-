@extends('layouts.app')
@section('title', 'Daftar Peralatan - Katalog Peralatan')
@section('page_title', 'Daftar Peralatan Kantor')
@php($isAdmin = auth()->user()->role === 'admin')
@section('page_actions')
    <button type="button" id="reload" class="ops-btn ops-btn-secondary ops-btn-sm" title="Muat ulang data"><x-ui.icon name="refresh-cw" class="w-3.5 h-3.5" /> Muat ulang</button>
    @if ($isAdmin)
        <a href="{{ route('equipment.create') }}" class="ops-btn ops-btn-primary ops-btn-sm"><x-ui.icon name="plus" class="w-3.5 h-3.5" /> Tambah Peralatan</a>
    @endif
@endsection

@section('content')
<x-ui.panel title="Data Peralatan" :padded="false" :headerIcon="true">
    <div class="overflow-x-auto">
        <table class="ops-table">
            <thead>
                <tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Status</th>@if ($isAdmin)<th class="text-right">Aksi</th>@endif</tr>
            </thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
    <div id="state" class="text-center text-[#777777] text-[13px] py-10"></div>
</x-ui.panel>

@if ($isAdmin)
<div x-data="{ open: false, name: '', url: '' }"
     @confirm-delete.window="name = $event.detail.name; url = $event.detail.url; open = true"
     @keydown.escape.window="open = false">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70" @click.self="open = false">
        <form method="POST" :action="url" class="ops-panel bg-[#1F1F1F] w-full max-w-md shadow-xl">
            @csrf @method('DELETE')
            <div class="ops-panel-header"><h2 class="ops-panel-title">Konfirmasi Hapus</h2>
                <button type="button" @click="open = false" class="text-[#777777] hover:text-[#E8E8E8]"><x-ui.icon name="x" class="w-4 h-4" /></button></div>
            <div class="p-4 text-[13px] text-[#D4D4D4]">Yakin ingin menghapus <strong class="text-white" x-text="name"></strong>? Tindakan ini tidak dapat dibatalkan.</div>
            <div class="px-4 pb-4 flex justify-end gap-2">
                <button type="button" @click="open = false" class="ops-btn ops-btn-secondary ops-btn-sm">Batal</button>
                <button class="ops-btn ops-btn-danger ops-btn-sm">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
const isAdmin = @json($isAdmin);
const rows = document.getElementById('rows');
const state = document.getElementById('state');
const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

function showError(msg) {
    state.innerHTML = `<div class="text-[#E85B64] mb-3">${esc(msg)}</div>
        <button class="ops-btn ops-btn-secondary ops-btn-sm" onclick="load()">Coba lagi</button>`;
}

async function load() {
    setBtnLoading(document.getElementById('reload'), true, 'Memuat...');
    rows.innerHTML = '';
    state.classList.remove('hidden');
    state.textContent = 'Memuat data...';
    try {
        const res = await fetch(@json(route('api.equipment')), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        if (res.status === 401) { window.location = @json(route('login')); return; }
        if (!res.ok) throw new Error('Server mengembalikan status ' + res.status + '.');
        const { data } = await res.json();
        if (!data.length) { state.textContent = 'Belum ada data peralatan.'; return; }
        state.classList.add('hidden');
        rows.innerHTML = data.map(e => `
            <tr>
                <td class="font-medium font-mono text-[12px]">${esc(e.code)}</td>
                <td>${esc(e.name)}</td>
                <td class="text-[#A3A3A3]">${esc(e.category)}</td>
                <td><span class="inline-flex items-center px-2 py-0.5 rounded-[2px] border text-[11px] font-medium ${e.is_active
                    ? 'bg-[#69D6D0]/10 text-[#69D6D0] border-[#69D6D0]/35' : 'bg-[#292929] text-[#A3A3A3] border-[#383838]'}">${e.is_active ? 'Aktif' : 'Nonaktif'}</span></td>
                ${isAdmin ? `<td class="text-right whitespace-nowrap">
                    <a class="ops-btn ops-btn-secondary ops-btn-sm" href="${esc(e.edit_url)}">Ubah</a>
                    <button type="button" class="ops-btn ops-btn-danger ops-btn-sm" data-url="${esc(e.delete_url)}" data-name="${esc(e.name)}">Hapus</button>
                </td>` : ''}
            </tr>`).join('');
    } catch (err) {
        showError('Gagal memuat data. ' + err.message);
    } finally {
        setBtnLoading(document.getElementById('reload'), false);
    }
}

rows.addEventListener('click', ev => {
    const btn = ev.target.closest('button[data-url]');
    if (btn) window.dispatchEvent(new CustomEvent('confirm-delete', { detail: { url: btn.dataset.url, name: btn.dataset.name } }));
});
document.getElementById('reload').addEventListener('click', load);
load();
</script>
@endpush
