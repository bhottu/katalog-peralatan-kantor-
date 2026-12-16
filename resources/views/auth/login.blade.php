@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center pt-5">
    <div class="col-12 col-sm-10 col-md-6 col-lg-4">
        <div class="card p-4">
            <div class="text-center mb-3">
                <i class="bi bi-box-seam text-primary" style="font-size:2.5rem"></i>
                <h4 class="mt-2 mb-0">Katalog Peralatan</h4>
                <small class="text-muted">Silakan masuk untuk melanjutkan</small>
            </div>
            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary w-100">Masuk</button>
            </form>
        </div>
    </div>
</div>
@endsection
