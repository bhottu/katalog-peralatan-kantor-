@extends('layouts.app')
@section('title', 'Pengaturan - Katalog Peralatan')
@section('page_title', 'Pengaturan')
@section('content')
<div class="space-y-4 max-w-3xl">
    <x-ui.panel title="Hak Akses Anda" :headerIcon="true">
        <ul class="text-[13px] space-y-2">
            @php $admin = $user->role === 'admin'; @endphp
            @foreach ([['Melihat daftar peralatan', true], ['Menambah peralatan', $admin], ['Mengubah peralatan', $admin], ['Menghapus peralatan', $admin]] as [$label, $ok])
                <li class="flex items-center gap-2">
                    <x-ui.icon :name="$ok ? 'check-circle' : 'x-circle'" class="w-4 h-4 {{ $ok ? 'text-[#69D6D0]' : 'text-[#E85B64]' }}" />
                    <span class="{{ $ok ? 'text-[#E8E8E8]' : 'text-[#777777]' }}">{{ $label }}</span>
                </li>
            @endforeach
        </ul>
    </x-ui.panel>

    <x-ui.panel title="Ubah Password" :headerIcon="true">
        <form method="POST" action="{{ route('settings.password') }}" class="space-y-4" novalidate>
            @csrf @method('PUT')
            <div>
                <label class="ops-label" for="current_password">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password" class="ops-input w-full @error('current_password') is-invalid @enderror">
                @error('current_password')<div class="ops-error">{{ $message }}</div>@enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="ops-label" for="password">Password Baru</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" class="ops-input w-full @error('password') is-invalid @enderror">
                    @error('password')<div class="ops-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="ops-label" for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="ops-input w-full">
                </div>
            </div>
            <button class="ops-btn ops-btn-secondary">Perbarui Password</button>
        </form>
    </x-ui.panel>
</div>
@endsection
