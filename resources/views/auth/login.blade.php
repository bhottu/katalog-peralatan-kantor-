@extends('layouts.base')
@section('title', 'Masuk - Katalog Peralatan')
@section('body')
<div class="flex-1 flex items-center justify-center px-4 py-10 bg-[#0B0B0B]">
    <div class="w-full max-w-sm">
        <div class="flex flex-col items-center mb-6">
            <span class="w-11 h-11 bg-[#0089E8] rounded-[2px] flex items-center justify-center mb-3"><x-ui.icon name="package" class="w-6 h-6 text-white" /></span>
            <div class="font-semibold text-lg tracking-tight">Katalog<span class="text-[#0089E8]">Peralatan</span></div>
            <div class="text-xs text-[#777777] mt-0.5">Silakan masuk untuk melanjutkan</div>
        </div>
        <div class="ops-panel p-5">
            <form method="POST" action="{{ route('login') }}" novalidate class="space-y-4">
                @csrf
                <div>
                    <label class="ops-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus autocomplete="username"
                           class="ops-input w-full @error('email') is-invalid @enderror">
                    @error('email')<div class="ops-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="ops-label" for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                           class="ops-input w-full @error('password') is-invalid @enderror">
                    @error('password')<div class="ops-error">{{ $message }}</div>@enderror
                </div>
                <button class="ops-btn ops-btn-primary w-full">Masuk</button>
            </form>
        </div>
        <p class="text-center text-[11px] text-[#5C5C5C] mt-4">Tes Programmer Laravel &middot; CV Digital Digdaya Multi Solusi</p>
    </div>
</div>
@endsection
