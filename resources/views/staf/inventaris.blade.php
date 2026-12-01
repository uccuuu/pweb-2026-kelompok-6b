@extends('layouts.staff')

@section('title', 'Daftar Inventaris - Inventra')

@section('content')
<main class="w-full pt-10 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-4 sm:py-6 pb-24 lg:pb-12">

        {{-- Header Halaman --}}
        <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
            <div>
                <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-surface-container-lowest/90 px-3.5 py-1 text-[10px] font-bold uppercase tracking-wider text-secondary shadow-sm">
                    <span class="material-symbols-outlined text-[14px]">visibility</span>
                    Mode Hanya Baca (Read-Only)
                </div>

                <h1 class="font-headline-lg text-headline-lg lg:font-display-lg lg:text-display-lg text-on-surface tracking-tight">
                    Daftar Inventaris Kantor
                </h1>

                <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
                    Telusuri seluruh barang inventaris kantor beserta unit kerja, kategori, kondisi, dan penanggung jawabnya.
                </p>
            </div>
        </section>

        {{-- Pencarian dan Filter --}}
        <form
            action="{{ route('staf.inventaris.index') }}"
            method="GET"
            class="mb-8 bg-surface-container-lowest rounded-3xl p-4 lg:p-5 shadow-sm flex flex-col gap-3"
        >
            <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                <div class="relative flex-1 min-w-0">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[22px]">
                        search
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama barang atau kode inventaris..."
                        class="w-full pl-12 pr-4 py-3 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant text-sm rounded-full outline-none ring-2 ring-transparent focus:bg-surface focus:ring-secondary/30 transition-all"
                    >
                </div>

                <div class="flex flex-wrap gap-2">
                    <select
                        name="kategori_id"
                        class="px-4 py-3 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach ($daftarKategori as $kategori)
                            <option value="{{ $kategori->id }}" @selected((string) request('kategori_id') === (string) $kategori->id)>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>

                    <select
                        name="unit_kerja"
                        class="px-4 py-3 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30"
                    >
                        <option value="">Semua Unit Kerja</option>
                        @foreach ($daftarUnit as $unit)
                            <option value="{{ $unit }}" @selected(request('unit_kerja') === $unit)>
                                {{ $unit }}
                            </option>
                        @endforeach
                    </select>

                    <select
                        name="jenis_penggunaan"
                        class="px-4 py-3 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30"
                    >
                        <option value="">Semua Jenis</option>
                        @foreach ($daftarJenis as $jenis)
                            <option value="{{ $jenis }}" @selected(request('jenis_penggunaan') === $jenis)>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>

                    <select
                        name="kondisi"
                        class="px-4 py-3 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30"
                    >
                        <option value="">Semua Kondisi</option>
                        @foreach ($daftarKondisi as $kondisi)
                            <option value="{{ $kondisi }}" @selected(request('kondisi') === $kondisi)>
                                {{ $kondisi }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="submit"
                        class="px-6 py-3 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed text-sm font-bold transition-all cursor-pointer"
                    >
                        Terapkan
                    </button>

                    @if (request()->hasAny(['search', 'kategori_id', 'unit_kerja', 'jenis_penggunaan', 'kondisi']))
                        <a
                            href="{{ route('staf.inventaris.index') }}"
                            class="px-5 py-3 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface text-sm font-bold text-center transition-all"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Ringkasan Jumlah --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
            <p class="font-label-md text-label-md text-on-surface-variant">
                Menampilkan <strong class="text-on-surface">{{ $barangs->count() }}</strong> dari <strong class="text-on-surface">{{ $barangs->total() }}</strong> barang inventaris
            </p>
        </div>

        {{-- Grid Daftar Barang Read-Only --}}
        @if ($barangs->count() > 0)
            <section class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($barangs as $barang)
                    <div class="flex flex-col">
                        <x-staff.barang-card
                            :barang="$barang"
                            :tipe="$barang['jenis']"
                            :show-qr-button="false"
                            :show-self-label="false"
                        />
                        <div class="mt-2 px-4 text-xs text-on-surface-variant">
                            Unit Kerja: <strong class="text-on-surface">{{ $barang['unit_kerja'] }}</strong>
                        </div>
                    </div>
                @endforeach
            </section>
        @else
            <section class="rounded-3xl bg-surface-container-lowest p-12 text-center shadow-sm">
                <span class="material-symbols-outlined text-4xl text-on-surface-variant">
                    inventory_2
                </span>
                <p class="font-label-lg text-label-lg font-bold text-on-surface mt-2">
                    Barang inventaris tidak ditemukan
                </p>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Coba ubah kata kunci pencarian atau reset filter yang sedang aktif.
                </p>
            </section>
        @endif

        {{-- Pagination --}}
        @if ($barangs->hasPages())
            <div class="mt-8">
                {{ $barangs->links() }}
            </div>
        @endif

    </div>
</main>
@endsection
