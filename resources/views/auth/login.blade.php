@extends('layouts.auth')

@section('title', 'Inventra - Masuk')
@section('card-width', 'max-w-md')

@section('content')
<div class="bg-surface-container-lowest/95 backdrop-blur-md rounded-3xl p-8 sm:p-10 shadow-[0_16px_40px_-8px_rgba(23,34,34,0.08)] border border-white/60">

    <!-- Card Header -->
    <div class="text-center mb-8">
        <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-secondary-container text-on-secondary-container flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-[28px]">lock</span>
        </div>
        <h1 class="font-headline-md text-headline-md font-bold text-on-surface">Masuk ke Inventra</h1>
        <p class="font-body-md text-tertiary mt-1">Gunakan akun Anda untuk mengelola inventaris unit kerja</p>
    </div>

    <!-- Alert Sukses -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-secondary-container/60 border border-secondary/20 text-on-secondary-container flex items-start gap-3">
            <span class="material-symbols-outlined text-[20px] text-secondary shrink-0 mt-0.5">check_circle</span>
            <div class="font-body-md text-sm">{{ session('success') }}</div>
        </div>
    @endif

    <!-- Alert Kesalahan Umum -->
    @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-error-container/60 border border-error/20 text-on-error-container flex items-start gap-3">
            <span class="material-symbols-outlined text-[20px] text-error shrink-0 mt-0.5">error</span>
            <div class="font-body-md text-sm">{{ session('error') }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block font-label-md text-label-md text-on-surface mb-1.5 font-semibold">
                Alamat Email <span class="text-error">*</span>
            </label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-tertiary text-[20px]">mail</span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@instansi.ac.id"
                    class="w-full pl-12 pr-4 py-3 rounded-2xl bg-surface-container-low border @error('email') border-error @else border-outline-variant/50 @enderror focus:outline-none focus:ring-2 focus:ring-secondary focus:bg-surface-container-lowest transition-all text-on-surface placeholder:text-outline"
                >
            </div>
            @error('email')
                <p class="mt-1.5 text-label-sm text-error flex items-center gap-1 font-medium">
                    <span class="material-symbols-outlined text-[16px]">error</span>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block font-label-md text-label-md text-on-surface font-semibold">
                    Kata Sandi <span class="text-error">*</span>
                </label>
            </div>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-tertiary text-[20px]">key</span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full pl-12 pr-4 py-3 rounded-2xl bg-surface-container-low border @error('password') border-error @else border-outline-variant/50 @enderror focus:outline-none focus:ring-2 focus:ring-secondary focus:bg-surface-container-lowest transition-all text-on-surface placeholder:text-outline"
                >
            </div>
            @error('password')
                <p class="mt-1.5 text-label-sm text-error flex items-center gap-1 font-medium">
                    <span class="material-symbols-outlined text-[16px]">error</span>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    class="w-4 h-4 rounded border-outline-variant text-secondary focus:ring-secondary"
                >
                <span class="font-body-md text-sm text-tertiary select-none">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button
                type="submit"
                class="w-full py-3.5 px-6 rounded-full bg-secondary hover:bg-secondary/90 text-on-secondary font-bold text-label-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer"
            >
                <span>Masuk ke Sistem</span>
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
            </button>
        </div>
    </form>

    <!-- Footer Register & Public Guest Access -->
    <div class="mt-8 pt-6 border-t border-outline-variant/30 text-center space-y-4">
        <p class="font-body-md text-sm text-tertiary">
            Belum memiliki akun staf?
            <a href="{{ route('register') }}" class="font-bold text-secondary hover:underline ml-1">
                Daftar akun baru
            </a>
        </p>

        <div class="rounded-2xl bg-surface-container-low/80 p-4 border border-outline-variant/30">
            <p class="text-xs font-semibold text-on-surface-variant mb-2">
                Menemukan barang inventaris kantor?
            </p>
            <a
                href="{{ route('publik.scan') }}"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-primary-container px-4 py-2 text-xs font-bold text-on-primary-fixed hover:brightness-95 transition"
            >
                <span class="material-symbols-outlined text-[16px]">qr_code_scanner</span>
                <span>Pindai QR / Lapor Penemuan Tanpa Login</span>
            </a>
        </div>
    </div>

</div>
@endsection
