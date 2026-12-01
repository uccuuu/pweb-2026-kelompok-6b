@extends('layouts.admin')

@section('title', 'Unit Kerja - Inventra')

@section('content')
<main class="w-full pt-10 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-10 pt-1 pb-4">
        <div class="flex flex-col w-full pb-16">

            {{-- Top Bar & Title --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
                <div class="flex flex-col">
                    <h1 class="font-headline-lg text-headline-lg lg:font-display-lg lg:text-display-lg text-on-surface tracking-tight">
                        Unit Kerja
                    </h1>

                    <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
                        Kelola daftar unit kerja beserta jumlah staf dan aset inventaris yang dikelola.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    {{-- Search Form --}}
                    <form
                        action="{{ route('admin.unit-kerja.index') }}"
                        method="GET"
                        class="relative flex items-center bg-surface-container-lowest shadow-[0_8px_24px_-4px_rgba(23,34,34,0.06)] rounded-full px-4 py-2.5 w-full sm:w-72 lg:w-96"
                    >
                        <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2.5">
                            search
                        </span>
                        <input
                            class="bg-transparent border-0 outline-none w-full font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/60 focus:ring-0"
                            id="search-unit-kerja"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari nama unit kerja..."
                            type="text"
                        />
                        @if ($q !== '')
                            <a
                                href="{{ route('admin.unit-kerja.index') }}"
                                class="ml-2 text-on-surface-variant hover:text-on-surface flex items-center"
                                title="Reset pencarian"
                            >
                                <span class="material-symbols-outlined text-[18px]">close</span>
                            </a>
                        @endif
                    </form>

                    {{-- Add Unit Kerja --}}
                    <a
                        href="{{ route('admin.unit-kerja.create') }}"
                        class="flex items-center gap-2 bg-primary-container hover:scale-[1.02] active:scale-[0.98] text-on-primary-fixed font-label-lg text-label-lg font-bold px-6 py-2.5 rounded-full shadow-[0_12px_28px_-6px_rgba(231,246,83,0.5)] transition-all"
                    >
                        <span class="material-symbols-outlined text-[20px]">domain_add</span>
                        <span>Tambah Unit Kerja</span>
                    </a>
                </div>
            </div>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800 shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-red-600">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Main List Container --}}
            <div class="bg-surface-container-lowest rounded-3xl p-6 lg:p-8 shadow-[0_16px_36px_-6px_rgba(23,34,34,0.04)] flex flex-col gap-6">

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-label-md text-label-md text-on-surface-variant">
                        Menampilkan <strong class="text-on-surface">{{ $unitKerjas->count() }}</strong> dari <strong class="text-on-surface">{{ $unitKerjas->total() }}</strong> unit kerja
                        @if ($q !== '')
                            untuk pencarian "<strong class="text-on-surface">{{ $q }}</strong>"
                        @endif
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
                            :edit-url="route('admin.unit-kerja.edit', $unitKerja)"
                            :delete-url="route('admin.unit-kerja.destroy', $unitKerja)"
                            :detail-url="route('admin.katalog', ['unit_kerja' => $unitKerja->nama])"
                        />
                    @empty
                        <div class="rounded-2xl bg-surface-bright p-10 text-center">
                            <span class="material-symbols-outlined text-4xl text-on-surface-variant">
                                domain_disabled
                            </span>

                            <p class="font-label-lg text-label-lg font-bold text-on-surface mt-2">
                                @if ($q !== '')
                                    Unit kerja tidak ditemukan
                                @else
                                    Belum ada unit kerja
                                @endif
                            </p>

                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                @if ($q !== '')
                                    Coba gunakan kata kunci lain atau reset pencarian.
                                @else
                                    Unit kerja yang ditambahkan akan muncul di sini.
                                @endif
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if ($unitKerjas->hasPages())
                    <div class="pt-4 border-t border-outline-variant/20">
                        {{ $unitKerjas->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</main>
@endsection
