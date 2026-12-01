@extends('layouts.admin')

@section('title', 'Tambah Akun Staf - Inventra')

@section('content')
<main class="mx-auto w-full max-w-4xl px-5 pb-16 pt-10 lg:px-10 min-h-[calc(100vh-100px)]">

    <div class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-on-surface-variant">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-secondary">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.staf.index') }}" class="hover:text-secondary">Kelola Akun Staf</a>
        <span>/</span>
        <span class="text-secondary">Tambah Staf</span>
    </div>

    <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <span class="mb-2 inline-flex rounded-full bg-primary-container px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest text-on-primary-container">
                Manajemen Pengguna
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-on-surface md:text-4xl">
                Tambah Akun Staf
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-on-surface-variant">
                Daftarkan akun staf baru dengan peran Staf dan tetapkan unit kerja serta jabatannya.
            </p>
        </div>

        <a
            href="{{ route('admin.staf.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-full bg-white/80 px-5 py-3 text-sm font-bold text-on-surface shadow-sm transition hover:bg-white"
        >
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Kembali ke Daftar
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
            <p class="mb-2 font-bold">Ada data yang perlu diperiksa:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="rounded-[2rem] bg-surface-container-lowest p-6 shadow-[0_12px_32px_-12px_rgba(23,34,34,0.12)] md:p-8">
        <form action="{{ route('admin.staf.store') }}" method="POST" class="flex flex-col gap-6">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="name" class="font-label-md text-label-md font-bold text-on-surface">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        maxlength="255"
                        required
                        class="rounded-2xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 font-body-md text-on-surface outline-none transition focus:border-secondary focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary/20"
                        placeholder="Contoh: Budi Santoso"
                    >
                    @error('name')
                        <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="email" class="font-label-md text-label-md font-bold text-on-surface">
                        Alamat Email <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        maxlength="255"
                        required
                        class="rounded-2xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 font-body-md text-on-surface outline-none transition focus:border-secondary focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary/20"
                        placeholder="Contoh: budi@inventra.test"
                    >
                    @error('email')
                        <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="unit_kerja_id" class="font-label-md text-label-md font-bold text-on-surface">
                        Unit Kerja
                    </label>
                    <select
                        id="unit_kerja_id"
                        name="unit_kerja_id"
                        class="rounded-2xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 font-body-md text-on-surface outline-none transition focus:border-secondary focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary/20"
                    >
                        <option value="">Pilih Unit Kerja (Opsional)</option>
                        @foreach ($unitKerjas as $unit)
                            <option value="{{ $unit->id }}" @selected((string) old('unit_kerja_id') === (string) $unit->id)>
                                {{ $unit->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('unit_kerja_id')
                        <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="jabatan" class="font-label-md text-label-md font-bold text-on-surface">
                        Jabatan
                    </label>
                    <input
                        id="jabatan"
                        name="jabatan"
                        type="text"
                        value="{{ old('jabatan') }}"
                        maxlength="255"
                        class="rounded-2xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 font-body-md text-on-surface outline-none transition focus:border-secondary focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary/20"
                        placeholder="Contoh: Staf Administrasi"
                    >
                    @error('jabatan')
                        <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="password" class="font-label-md text-label-md font-bold text-on-surface">
                        Kata Sandi <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        minlength="8"
                        required
                        class="rounded-2xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 font-body-md text-on-surface outline-none transition focus:border-secondary focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary/20"
                        placeholder="Minimal 8 karakter"
                    >
                    @error('password')
                        <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="password_confirmation" class="font-label-md text-label-md font-bold text-on-surface">
                        Konfirmasi Kata Sandi <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        minlength="8"
                        required
                        class="rounded-2xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 font-body-md text-on-surface outline-none transition focus:border-secondary focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary/20"
                        placeholder="Ulangi kata sandi"
                    >
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-outline-variant/20">
                <a
                    href="{{ route('admin.staf.index') }}"
                    class="px-6 py-3 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-bold transition-all"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="flex items-center gap-2 px-6 py-3 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed font-label-md text-label-md font-bold shadow-md shadow-primary-container/30 transition-all cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Simpan Akun Staf</span>
                </button>
            </div>
        </form>
    </section>

</main>
@endsection
