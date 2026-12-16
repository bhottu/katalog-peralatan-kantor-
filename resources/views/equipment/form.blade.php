@extends('layouts.app')
@section('title', $equipment->exists ? 'Ubah Peralatan' : 'Tambah Peralatan')
@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card p-4">
            <h4 class="mb-3">{{ $equipment->exists ? 'Ubah Peralatan' : 'Tambah Peralatan' }}</h4>
            <form method="POST" novalidate
                  action="{{ $equipment->exists ? route('equipment.update', $equipment) : route('equipment.store') }}">
                @csrf
                @if ($equipment->exists) @method('PUT') @endif

                <div class="mb-3">
                    <label class="form-label" for="code">Kode <span class="text-danger">*</span></label>
                    <input id="code" name="code" maxlength="50" value="{{ old('code', $equipment->code) }}"
                           class="form-control @error('code') is-invalid @enderror">
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="name">Nama <span class="text-danger">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $equipment->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $equipment->category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label" for="is_active">Status <span class="text-danger">*</span></label>
                    <select id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror">
                        <option value="1" @selected((string) old('is_active', (int) $equipment->is_active) === '1')>Aktif</option>
                        <option value="0" @selected((string) old('is_active', (int) $equipment->is_active) === '0')>Nonaktif</option>
                    </select>
                    @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
