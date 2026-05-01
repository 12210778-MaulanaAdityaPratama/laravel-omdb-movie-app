@extends('layouts.app')

@section('content')

<div class="login-wrapper">

    {{-- Decorative background orbs --}}
    <div class="orb orb--1"></div>
    <div class="orb orb--2"></div>
    <div class="orb orb--3"></div>

    <div class="login-card">

        {{-- Logo --}}
        <div class="login-logo">
            <div class="login-logo__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="2" y="2" width="20" height="20" rx="2"/>
                    <line x1="7" y1="2" x2="7" y2="22"/>
                    <line x1="17" y1="2" x2="17" y2="22"/>
                    <line x1="2" y1="12" x2="22" y2="12"/>
                    <line x1="2" y1="7" x2="7" y2="7"/>
                    <line x1="2" y1="17" x2="7" y2="17"/>
                    <line x1="17" y1="17" x2="22" y2="17"/>
                    <line x1="17" y1="7" x2="22" y2="7"/>
                </svg>
            </div>
            <span class="login-logo__text">CINE<span>VAULT</span></span>
        </div>

        <h2 class="login-heading">{{ __('messages.login') }}</h2>
        <p class="login-subheading">{{ __('messages.welcome_back') }}</p>

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}" class="login-form" novalidate>
            @csrf

            {{-- Username --}}
            <div class="field-group">
                <label for="username" class="field-label">
                    {{ __('messages.username') }}
                </label>
                <div class="field-wrap @error('username') has-error @enderror">
                    <span class="field-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        class="field-input"
                        placeholder="{{ __('messages.enter') }} {{ __('messages.username') }}"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                    >
                </div>
                @error('username')
                    <span class="field-error">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="field-group">
                <label for="password" class="field-label">
                    {{ __('messages.password') }}
                </label>
                <div class="field-wrap @error('password') has-error @enderror">
                    <span class="field-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="field-input"
                        placeholder="{{ __('messages.enter') }} {{ __('messages.password') }}"
                        required
                        autocomplete="current-password"
                    >
                    {{-- Toggle show/hide password --}}
                    <button type="button" class="field-eye" id="togglePassword" title="Tampilkan password">
                        <svg id="eyeIcon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <span class="field-error">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Submit --}}
            <button type="submit" class="login-btn">
                <span class="login-btn__text">{{ __('messages.login') }}</span>
                <span class="login-btn__icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </span>
            </button>

        </form>
    </div>
</div>

{{-- SweetAlert --}}
@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: '{{ session('error') }}',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            background: '#1c1e27',
            color: '#f0eff4',
            iconColor: '#e83a3a',
        });
    });
</script>
@endif

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            background: '#1c1e27',
            color: '#f0eff4',
        });
    });
</script>
@endif

{{-- Toggle password visibility --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.getElementById('togglePassword');
        const input  = document.getElementById('password');
        const icon   = document.getElementById('eyeIcon');

        if (!toggle) return;

        toggle.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            icon.innerHTML = isHidden
                ? `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                   <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                   <line x1="1" y1="1" x2="23" y2="23"/>`
                : `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                   <circle cx="12" cy="12" r="3"/>`;
        });
    });
</script>




@endsection