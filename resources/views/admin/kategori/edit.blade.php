@extends('layouts.admin')

@section('title', 'Edit Kategori Barang - Inventra')

@section('content')
<main class="mx-auto w-full max-w-4xl px-5 pb-16 pt-10 lg:px-10 min-h-[calc(100vh-100px)]">

    {{-- Breadcrumb --}}
    <div class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-on-surface-variant">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-secondary">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.kategori.index') }}" class="hover:text-secondary">Kategori Barang</a>
        <span>/</span>
        <span class="text-secondary">Edit Kategori</span>
    </div>

    {{-- Header --}}
    <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <span class="mb-2 inline-flex rounded-full bg-primary-container px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest text-on-primary-container">
                Manajemen Kategori
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-on-surface md:text-4xl">
                Edit Kategori Barang
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-on-surface-variant">
                Perbarui informasi kategori <strong class="text-on-surface">{{ $kategori->nama }}</strong>.
            </p>
        </div>

        <a
            href="{{ route('admin.kategori.index') }}"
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
        <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST" class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-2">
                <label for="nama" class="font-label-md text-label-md font-bold text-on-surface">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input
                    id="nama"
                    name="nama"
                    type="text"
                    value="{{ old('nama', $kategori->nama) }}"
                    maxlength="255"
                    required
                    class="rounded-2xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 font-body-md text-on-surface outline-none transition focus:border-secondary focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary/20"
                    placeholder="Contoh: Elektronik &amp; Komputasi"
                />
                @error('nama')
                    <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="deskripsi" class="font-label-md text-label-md font-bold text-on-surface">
                    Deskripsi
                </label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="4"
                    maxlength="1000"
                    class="rounded-2xl border border-outline-variant/50 bg-surface-container-low p-4 font-body-md text-on-surface outline-none resize-none transition focus:border-secondary focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary/20"
                    placeholder="Jelaskan jenis aset yang tercakup dalam kategori ini..."
                >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-outline-variant/20">
                <a
                    href="{{ route('admin.kategori.index') }}"
                    class="px-6 py-3 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-bold transition-all"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="flex items-center gap-2 px-6 py-3 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed font-label-md text-label-md font-bold shadow-md shadow-primary-container/30 transition-all cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </section>

</main>
@endsection
