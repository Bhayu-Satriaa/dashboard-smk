@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="auth-head">
                <span class="brand-mark">BKK</span>
                <h1 class="auth-title">Masuk ke dashboard</h1>
                <p class="auth-sub">Gunakan NPSN sekolah dan password akun operator.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <div class="field" style="margin-bottom:14px">
                    <label for="npsn">NPSN sekolah</label>
                    <input id="npsn" name="npsn" type="text" inputmode="numeric" maxlength="8"
                           value="{{ old('npsn') }}" placeholder="30403017" autocomplete="username" required
                           class="input" @error('npsn') aria-invalid="true" @enderror>
                    @error('npsn')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field" style="margin-bottom:18px">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required
                           placeholder="••••••••" autocomplete="current-password" class="input">
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;height:38px">Masuk</button>
            </form>

            <p class="auth-foot">Bursa Kerja Khusus · Dinas Pendidikan Provinsi Kalimantan Timur</p>
        </div>
    </div>
@endsection