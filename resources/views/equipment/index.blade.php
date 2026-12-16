@extends('layouts.app')
@section('title', 'Daftar Peralatan')
@section('content')
@php($isAdmin = auth()->user()->role === 'admin')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">Daftar Peralatan Kantor</h4>
    @if ($isAdmin)
        <a href="{{ route('equipment.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Peralatan</a>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th class="ps-3">Kode</th><th>Nama</th><th>Kategori</th><th>Status</th>@if ($isAdmin)<th class="text-end pe-3">Aksi</th>@endif</tr>
            </thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
    <div id="state" class="text-center text-muted py-5">
        <div class="spinner-border spinner-border-sm me-2"></div> Memuat data...
    </div>
</div>

@if ($isAdmin)
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="deleteForm" class="modal-content">
            @csrf @method('DELETE')
            <div class="modal-header"><h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">Yakin ingin menghapus <strong id="deleteName"></strong>? Tindakan ini tidak dapat dibatalkan.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger">Ya, Hapus</button>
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
    state.className = 'text-center py-5';
    state.innerHTML = `<div class="text-danger mb-2"><i class="bi bi-exclamation-triangle"></i> ${esc(msg)}</div>
        <button class="btn btn-sm btn-outline-primary" onclick="load()">Coba lagi</button>`;
}

async function load() {
    rows.innerHTML = '';
    state.className = 'text-center text-muted py-5';
    state.innerHTML = '<div class="spinner-border spinner-border-sm me-2"></div> Memuat data...';
    try {
        const res = await fetch(@json(route('api.equipment')), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        if (res.status === 401) { window.location = @json(route('login')); return; }
        if (!res.ok) throw new Error('Server mengembalikan status ' + res.status);
        const { data } = await res.json();
        if (!data.length) {
            state.innerHTML = '<i class="bi bi-inbox fs-1 d-block"></i>Belum ada data peralatan.';
            return;
        }
        state.className = 'd-none';
        rows.innerHTML = data.map(e => `
            <tr>
                <td class="ps-3 fw-semibold">${esc(e.code)}</td>
                <td>${esc(e.name)}</td>
                <td>${esc(e.category)}</td>
                <td><span class="badge ${e.is_active ? 'bg-success' : 'bg-secondary'}">${e.is_active ? 'Aktif' : 'Nonaktif'}</span></td>
                ${isAdmin ? `<td class="text-end pe-3 text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="${esc(e.edit_url)}"><i class="bi bi-pencil"></i> Ubah</a>
                    <button class="btn btn-sm btn-outline-danger" data-url="${esc(e.delete_url)}" data-name="${esc(e.name)}"><i class="bi bi-trash"></i> Hapus</button>
                </td>` : ''}
            </tr>`).join('');
    } catch (err) {
        showError('Gagal memuat data. ' + err.message);
    }
}

if (isAdmin) {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    rows.addEventListener('click', ev => {
        const btn = ev.target.closest('button[data-url]');
        if (!btn) return;
        document.getElementById('deleteForm').action = btn.dataset.url;
        document.getElementById('deleteName').textContent = btn.dataset.name;
        modal.show();
    });
}
load();
</script>
@endpush
