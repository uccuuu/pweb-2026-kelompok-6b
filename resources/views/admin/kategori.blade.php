
@extends('layouts.admin')

@section('content')
<main class="w-full pt-24 min-h-[calc(100vh-100px)]">
    <div class="mx-auto px-10 pt-1 pb-4">
        <div class="flex flex-col w-full pb-16">

            {{-- Top Bar & Title --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
                <div class="flex flex-col">
                   <h1 class="font-headline-lg text-headline-lg lg:font-display-lg lg:text-display-lg text-on-surface tracking-tight">
                        Kategori Barang
                    </h1>

                    <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
                        Struktur taksonomi dan pengelompokan seluruh aset inventaris fisik unit kerja.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    {{-- Search --}}
                    <div class="relative flex items-center bg-surface-container-lowest shadow-[0_8px_24px_-4px_rgba(23,34,34,0.06)] rounded-full px-4 py-2.5 w-full sm:w-72 lg:w-96">
                        <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2.5">
                            search
                        </span>
                        <input
                            class="bg-transparent border-0 outline-none w-full font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/60 focus:ring-0"
                            id="search-input"
                            placeholder="Cari nama kategori..."
                            type="text"
                        />
                    </div>

                    {{-- Add Category --}}
                    <button
                        type="button"
                        onclick="document.getElementById('modal-tambah').classList.remove('hidden')"
                        class="flex items-center gap-2 bg-primary-container hover:scale-[1.02] active:scale-[0.98] text-on-primary-fixed font-label-lg text-label-lg font-bold px-6 py-2.5 rounded-full shadow-[0_12px_28px_-6px_rgba(231,246,83,0.5)] transition-all"
                    >
                        <span class="material-symbols-outlined text-[20px]">add_circle</span>
                        <span>Tambah Kategori Baru</span>
                    </button>

                    {{-- Add Unit Kerja --}}
                    <button
                        type="button"
                        onclick="document.getElementById('modal-tambah-unit').classList.remove('hidden')"
                        class="flex items-center gap-2 bg-secondary-container hover:scale-[1.02] active:scale-[0.98] text-on-secondary-container font-label-lg text-label-lg font-bold px-6 py-2.5 rounded-full transition-all"
                    >
                        <span class="material-symbols-outlined text-[20px]">domain_add</span>
                        <span>Tambah Unit Kerja</span>
                    </button>
                </div>
            </div>

            {{-- Main List Container --}}
            <div class="bg-surface-container-lowest rounded-3xl p-6 lg:p-8 shadow-[0_16px_36px_-6px_rgba(23,34,34,0.04)] flex flex-col gap-6">

                                {{-- Category Cards --}}
                <div class="flex flex-col gap-4">

                    {{-- Category 1: Elektronik & Komputasi --}}
                    <x-admin.category-card
                        nama="Elektronik & Komputasi"
                        kode="KAT-ELK"
                        deskripsi="Perangkat keras komputer, laptop, monitor, proyektor, dan aksesoris komputasi staf."
                        icon="devices"
                        icon-background="bg-secondary-container/30"
                        icon-color="text-secondary"
                        jumlah-barang="74"
                        :unit-dominan="[]"
                        delete-message="Masih terdapat 74 barang tertaut"
                    />

                </div>

                {{-- Unit Kerja Section --}}
                <div class="flex flex-col gap-5">

                    {{-- Section Header --}}
                    <div class="flex flex-col gap-1">
                        <h2 class="font-headline-md text-headline-md font-bold text-on-surface">
                            Unit Kerja
                        </h2>

                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Daftar unit kerja beserta jumlah staf dan aset yang dikelola.
                        </p>
                    </div>

                    {{-- Unit Kerja Cards --}}
                    <div class="flex flex-col gap-4">

                        @forelse ($unitKerjas as $unitKerja)

                            <x-admin.unit-kerja-card
                                :nama="$unitKerja->nama"
                                :keterangan="$unitKerja->keterangan"
                                :jumlah-staf="$unitKerja->users_count"
                                :jumlah-barang="$unitKerja->barangs_count"
                            />

                        @empty

                            <div class="rounded-2xl bg-surface-bright p-8 text-center">
                                <span class="material-symbols-outlined text-4xl text-on-surface-variant">
                                    domain_disabled
                                </span>

                                <p class="font-label-lg text-label-lg font-bold text-on-surface mt-2">
                                    Belum ada unit kerja
                                </p>

                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                    Unit kerja yang ditambahkan akan muncul di sini.
                                </p>
                            </div>

                        @endforelse

                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

{{-- Add Category Modal --}}
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/30 backdrop-blur-sm" id="modal-tambah">
    <div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-[0_25px_50px_-12px_rgba(23,34,34,0.18)] flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-secondary-container/40 flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[22px]">create_new_folder</span>
                </div>
                <div>
                    <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">
                        Tambah Kategori Baru
                    </h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Tetapkan label taksonomi untuk inventaris aset.
                    </p>
                </div>
            </div>

            <button
                type="button"
                onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                class="w-8 h-8 rounded-full bg-surface-container hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant"
            >
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <form class="flex flex-col gap-4" onsubmit="event.preventDefault(); document.getElementById('modal-tambah').classList.add('hidden');">
            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md font-bold text-on-surface">Kode Kategori</label>
                <input
                    class="bg-surface-container-low px-4 py-2.5 rounded-xl font-mono text-body-md text-on-surface outline-none focus:bg-surface-container"
                    placeholder="Contoh: KAT-KND"
                    type="text"
                />
                <span class="font-label-sm text-label-sm text-on-surface-variant">
                    Gunakan 3-6 karakter huruf kapital monolitik.
                </span>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md font-bold text-on-surface">Nama Kategori</label>
                <input
                    class="bg-surface-container-low px-4 py-2.5 rounded-xl font-body-md text-on-surface outline-none focus:bg-surface-container"
                    placeholder="Contoh: Kendaraan &amp; Transportasi Dinas"
                    type="text"
                />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md font-bold text-on-surface">Deskripsi Rinci</label>
                <textarea
                    class="bg-surface-container-low p-3 rounded-xl font-body-md text-on-surface outline-none resize-none focus:bg-surface-container"
                    placeholder="Jelaskan jenis aset yang dicakup kategori ini..."
                    rows="3"
                ></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <button
                    type="button"
                    onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                    class="px-5 py-2.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-bold transition-all"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed font-label-md text-label-md font-bold shadow-md shadow-primary-container/30 transition-all"
                >
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Add Unit Kerja Modal --}}
<div
    class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/30 backdrop-blur-sm"
    id="modal-tambah-unit"
>
    <div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-[0_25px_50px_-12px_rgba(23,34,34,0.18)] flex flex-col gap-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-secondary-container/40 flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[22px]">domain_add</span>
                </div>

                <div>
                    <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">
                        Tambah Unit Kerja
                    </h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Tambahkan unit kerja baru ke dalam inventaris.
                    </p>
                </div>
            </div>

            <button
                type="button"
                onclick="document.getElementById('modal-tambah-unit').classList.add('hidden')"
                class="w-8 h-8 rounded-full bg-surface-container hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant"
            >
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        {{-- Form --}}
        <form
            action="{{ route('admin.unit-kerja.store') }}"
            method="POST"
            class="flex flex-col gap-4"
        >
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="nama-unit" class="font-label-md text-label-md font-bold text-on-surface">
                    Nama Unit Kerja
                </label>

                <input
                    id="nama-unit"
                    name="nama"
                    type="text"
                    value="{{ old('nama') }}"
                    maxlength="255"
                    required
                    class="bg-surface-container-low px-4 py-2.5 rounded-xl font-body-md text-on-surface outline-none focus:bg-surface-container"
                    placeholder="Contoh: Unit Administrasi"
                />

                @error('nama')
                    <span class="text-error font-label-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="keterangan-unit" class="font-label-md text-label-md font-bold text-on-surface">
                    Keterangan
                </label>

                <textarea
                    id="keterangan-unit"
                    name="keterangan"
                    maxlength="1000"
                    rows="3"
                    class="bg-surface-container-low p-3 rounded-xl font-body-md text-on-surface outline-none resize-none focus:bg-surface-container"
                    placeholder="Jelaskan tugas atau fungsi unit kerja..."
                >{{ old('keterangan') }}</textarea>

                @error('keterangan')
                    <span class="text-error font-label-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <button
                    type="button"
                    onclick="document.getElementById('modal-tambah-unit').classList.add('hidden')"
                    class="px-5 py-2.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-bold transition-all"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed font-label-md text-label-md font-bold shadow-md shadow-primary-container/30 transition-all"
                >
                    Simpan Unit Kerja
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
