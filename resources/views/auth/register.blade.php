@extends('layouts.auth')

@section('title', 'Inventra - Registrasi Staf')
@section('card-width', 'max-w-xl')

@section('content')
<div class="bg-surface-container-lowest/95 backdrop-blur-md rounded-3xl p-8 sm:p-10 shadow-[0_16px_40px_-8px_rgba(23,34,34,0.08)] border border-white/60">

    <!-- Card Header -->
    <div class="text-center mb-8">
        <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-secondary-container text-on-secondary-container flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-[28px]">person_add</span>
        </div>
        <h1 class="font-headline-md text-headline-md font-bold text-on-surface">Registrasi Akun Staf</h1>
        <p class="font-body-md text-tertiary mt-1">Daftarkan akun pegawai untuk mencatat dan memantau barang unit kerja</p>
    </div>

    <!-- Informasi Peran -->
    <div class="mb-6 p-4 rounded-2xl bg-surface-container-high/60 border border-outline-variant/30 flex items-start gap-3">
        <span class="material-symbols-outlined text-[20px] text-secondary shrink-0 mt-0.5">info</span>
        <div class="font-body-md text-xs text-on-surface-variant leading-relaxed">
            Pendaftaran publik secara otomatis menetapkan peran sebagai <strong>Staf Unit Kerja</strong>. Akses Administrator hanya dikonfigurasi melalui seeder/sistem internal.
        </div>
    </div>

    <!-- Alert Kesalahan Umum -->
    @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-error-container/60 border border-error/20 text-on-error-container">
            <div class="flex items-center gap-2 mb-1.5 font-bold text-sm">
                <span class="material-symbols-outlined text-[18px]">error</span>
                <span>Mohon periksa kesalahan input berikut:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Nama Lengkap -->
        <div>
            <label for="name" class="block font-label-md text-label-md text-on-surface mb-1.5 font-semibold">
                Nama Lengkap <span class="text-error">*</span>
            </label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-tertiary text-[20px]">badge</span>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    placeholder="Contoh: Budi Santoso"
                    class="w-full pl-12 pr-4 py-3 rounded-2xl bg-surface-container-low border @error('name') border-error @else border-outline-variant/50 @enderror focus:outline-none focus:ring-2 focus:ring-secondary focus:bg-surface-container-lowest transition-all text-on-surface placeholder:text-outline"
                >
            </div>
            @error('name')
                <p class="mt-1.5 text-label-sm text-error flex items-center gap-1 font-medium">
                    <span class="material-symbols-outlined text-[16px]">error</span>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Alamat Email -->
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
                    placeholder="budi@instansi.ac.id"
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

        <!-- Dua Kolom: Unit Kerja & Jabatan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Unit Kerja -->
            <div>
                <label for="unit_kerja_id" class="block font-label-md text-label-md text-on-surface mb-1.5 font-semibold">
                    Unit Kerja <span class="text-tertiary font-normal text-xs">(Opsional)</span>
                </label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-tertiary text-[20px]">account_tree</span>
                    <select
                        id="unit_kerja_id"
                        name="unit_kerja_id"
                        class="w-full pl-12 pr-8 py-3 rounded-2xl bg-surface-container-low border @error('unit_kerja_id') border-error @else border-outline-variant/50 @enderror focus:outline-none focus:ring-2 focus:ring-secondary focus:bg-surface-container-lowest transition-all text-on-surface appearance-none"
                    >
                        <option value="">-- Pilih Unit Kerja --</option>
                        @foreach($unitKerjas as $unit)
                            <option value="{{ $unit->id }}" @selected(old('unit_kerja_id') == $unit->id)>
                                {{ $unit->nama }}
                            </option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-tertiary pointer-events-none text-[20px]">expand_more</span>
                </div>
                @error('unit_kerja_id')
                    <p class="mt-1.5 text-label-sm text-error flex items-center gap-1 font-medium">
                        <span class="material-symbols-outlined text-[16px]">error</span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Jabatan -->
            <div>
                <label for="jabatan" class="block font-label-md text-label-md text-on-surface mb-1.5 font-semibold">
                    Jabatan <span class="text-tertiary font-normal text-xs">(Opsional)</span>
                </label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-tertiary text-[20px]">work</span>
                    <input
                        type="text"
                        id="jabatan"
                        name="jabatan"
                        value="{{ old('jabatan') }}"
                        placeholder="Contoh: Staf Logistik"
                        class="w-full pl-12 pr-4 py-3 rounded-2xl bg-surface-container-low border @error('jabatan') border-error @else border-outline-variant/50 @enderror focus:outline-none focus:ring-2 focus:ring-secondary focus:bg-surface-container-lowest transition-all text-on-surface placeholder:text-outline"
                    >
                </div>
                @error('jabatan')
                    <p class="mt-1.5 text-label-sm text-error flex items-center gap-1 font-medium">
                        <span class="material-symbols-outlined text-[16px]">error</span>
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <!-- Dua Kolom: Kata Sandi & Konfirmasi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Kata Sandi -->
            <div>
                <label for="password" class="block font-label-md text-label-md text-on-surface mb-1.5 font-semibold">
                    Kata Sandi <span class="text-error">*</span>
                </label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-tertiary text-[20px]">key</span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Min. 8 karakter"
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

            <!-- Konfirmasi Kata Sandi -->
            <div>
                <label for="password_confirmation" class="block font-label-md text-label-md text-on-surface mb-1.5 font-semibold">
                    Konfirmasi Sandi <span class="text-error">*</span>
                </label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-tertiary text-[20px]">check_circle</span>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        placeholder="Ulangi kata sandi"
                        class="w-full pl-12 pr-4 py-3 rounded-2xl bg-surface-container-low border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:bg-surface-container-lowest transition-all text-on-surface placeholder:text-outline"
                    >
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-3">
            <button
                type="submit"
                class="w-full py-3.5 px-6 rounded-full bg-secondary hover:bg-secondary/90 text-on-secondary font-bold text-label-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer"
            >
                <span>Daftar Akun Staf</span>
                <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
            </button>
        </div>
    </form>

    <!-- Footer Login Link -->
    <div class="mt-8 pt-6 border-t border-outline-variant/30 text-center">
        <p class="font-body-md text-sm text-tertiary">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-bold text-secondary hover:underline ml-1">
                Masuk di sini
            </a>
        </p>
    </div>

</div>
@endsection
