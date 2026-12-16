@extends('layouts.app')
@section('title', $equipment->exists ? 'Ubah Peralatan' : 'Tambah Peralatan')
@section('page_title', $equipment->exists ? 'Ubah Peralatan' : 'Tambah Peralatan')
@section('content')
<div class="max-w-2xl">
<x-ui.panel :title="$equipment->exists ? 'Form Ubah Peralatan' : 'Form Tambah Peralatan'" :headerIcon="true">
    <form method="POST" novalidate class="space-y-4"
          action="{{ $equipment->exists ? route('equipment.update', $equipment) : route('equipment.store') }}">
        @csrf
        @if ($equipment->exists) @method('PUT') @endif

        <div>
            <label class="ops-label" for="code">Kode <span class="text-[#E85B64]">*</span></label>
            <input id="code" name="code" maxlength="50" value="{{ old('code', $equipment->code) }}" class="ops-input w-full @error('code') is-invalid @enderror">
            @error('code')<div class="ops-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="ops-label" for="name">Nama <span class="text-[#E85B64]">*</span></label>
            <input id="name" name="name" value="{{ old('name', $equipment->name) }}" class="ops-input w-full @error('name') is-invalid @enderror">
            @error('name')<div class="ops-error">{{ $message }}</div>@enderror
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="ops-label" for="category_id">Kategori <span class="text-[#E85B64]">*</span></label>
                <select id="category_id" name="category_id" class="ops-select w-full @error('category_id') is-invalid @enderror">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $equipment->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="ops-error">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="ops-label" for="is_active">Status <span class="text-[#E85B64]">*</span></label>
                <select id="is_active" name="is_active" class="ops-select w-full @error('is_active') is-invalid @enderror">
                    <option value="1" @selected((string) old('is_active', (int) $equipment->is_active) === '1')>Aktif</option>
                    <option value="0" @selected((string) old('is_active', (int) $equipment->is_active) === '0')>Nonaktif</option>
                </select>
                @error('is_active')<div class="ops-error">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="flex gap-2 pt-1">
            <button class="ops-btn ops-btn-primary">Simpan</button>
            <a href="{{ route('equipment.index') }}" class="ops-btn ops-btn-secondary">Batal</a>
        </div>
    </form>
</x-ui.panel>
</div>
@endsection
