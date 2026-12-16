@extends('layouts.app')
@section('title', 'Profil Saya - Katalog Peralatan')
@section('page_title', 'Profil Saya')
@section('content')
<div class="space-y-4 max-w-3xl">
    <x-ui.panel title="Informasi Akun" :headerIcon="true">
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4" novalidate>
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="ops-label" for="name">Nama Lengkap</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="ops-input w-full @error('name') is-invalid @enderror">
                    @error('name')<div class="ops-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="ops-label">Email</label>
                    <input value="{{ $user->email }}" disabled class="ops-input w-full opacity-60 cursor-not-allowed">
                </div>
                <div>
                    <label class="ops-label">Peran</label>
                    <div><x-ui.badge variant="info">{{ $user->role === 'admin' ? 'Administrator' : 'Viewer' }}</x-ui.badge></div>
                </div>
                <div>
                    <label class="ops-label">Terdaftar Sejak</label>
                    <div class="text-[13px] text-[#E8E8E8]">{{ $user->created_at?->format('d M Y') }}</div>
                </div>
            </div>
            <button class="ops-btn ops-btn-primary">Simpan Profil</button>
        </form>
    </x-ui.panel>
</div>
@endsection
