@extends('layouts.guest')

@section('title', request('mode') === 'superadmin' ? 'Masuk Super Admin' : 'Masuk')

@section('content')
    @php $modeSuper = request('mode') === 'superadmin'; @endphp
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="auth-head">
                <span class="brand-mark">BKK</span>
                <h1 class="auth-title">{{ $modeSuper ? 'Masuk sebagai super admin' : 'Masuk ke dashboard' }}</h1>
                <p class="auth-sub">
                    {{ $modeSuper
                        ? 'Gunakan email dan password akun super admin.'
                        : 'Gunakan NPSN sekolah dan password akun operator.' }}
                </p>
            </div>

            <div class="auth-tabs" role="tablist">
                <a href="{{ route('login') }}" class="auth-tab {{ !$modeSuper ? 'on' : '' }}" role="tab">Operator sekolah</a>
                <a href="{{ route('login', ['mode' => 'superadmin']) }}" class="auth-tab {{ $modeSuper ? 'on' : '' }}" role="tab">Super admin</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if ($modeSuper)
                <form method="POST" action="{{ route('super-admin.login.submit') }}">
                    @csrf

                    <div class="field" style="margin-bottom:14px">
                        <label for="email">Email super admin</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               placeholder="admin@bkk-kaltim.go.id" autocomplete="username" required
                               class="input" @error('email') aria-invalid="true" @enderror>
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field" style="margin-bottom:18px">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" required
                               placeholder="••••••••" autocomplete="current-password" class="input">
                    </div>

                    @if (config('services.turnstile.site_key'))
                        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-language="id" style="margin-bottom:14px"></div>
                    @endif

                    <button type="submit" class="btn btn-primary" style="width:100%;height:38px">Masuk super admin</button>
                </form>
            @else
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

                    @if (config('services.turnstile.site_key'))
                        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-language="id" style="margin-bottom:14px"></div>
                    @endif

                    <button type="submit" class="btn btn-primary" style="width:100%;height:38px">Masuk</button>
                </form>
            @endif

            <p class="auth-foot">Bursa Kerja Khusus · Dinas Pendidikan Provinsi Kalimantan Timur</p>
        </div>
    </div>

    @if (config('services.turnstile.site_key'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
@endsection
