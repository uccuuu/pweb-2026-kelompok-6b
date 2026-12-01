@extends('layouts.admin')

@section('title', 'Laporan Penemuan - Inventra')

@section('content')
<main class="w-full pt-10 min-h-[calc(100vh-100px)]">
    <div class="mx-auto px-6 lg:px-10 pt-1 pb-4">
        <div class="flex flex-col w-full pb-16">

            {{-- Header Halaman --}}
            <section class="flex flex-col gap-6 mb-8">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="flex flex-col gap-3">
                        <div class="inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-full bg-primary-container text-on-primary-container text-[10px] font-bold uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-secondary"></span>
                            Pemantauan Publik • Administrator
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="font-headline-lg text-headline-lg lg:font-display-lg lg:text-display-lg text-on-surface tracking-tight">
                                Riwayat Laporan Penemuan
                            </h1>

                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container/50 text-[#00201f] text-xs font-bold">
                                <span class="material-symbols-outlined text-[16px]">assignment_turned_in</span>
                                {{ $totalLaporan }} Total Laporan
                            </span>
                        </div>

                        <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
                            Daftar seluruh laporan penemuan barang yang dikirimkan oleh penemu melalui pemindaian QR Code publik.
                        </p>
                    </div>
                </div>

                {{-- Pencarian dan Filter --}}
                <form
                    action="{{ route('admin.laporan-penemuan') }}"
                    method="GET"
                    class="bg-surface-container-lowest p-4 lg:p-5 rounded-3xl shadow-sm flex flex-col lg:flex-row lg:items-center gap-3"
                >
                    <div class="relative flex-1 min-w-0">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[22px]">
                            search
                        </span>

                        <input
                            type="text"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari nama barang, kode inventaris, nama penemu, lokasi, atau keterangan..."
                            class="w-full pl-12 pr-4 py-3 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant text-sm rounded-full outline-none ring-2 ring-transparent focus:bg-surface focus:ring-secondary/30 transition-all"
                        >
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <select
                            name="unit_kerja_id"
                            class="px-4 py-3 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30"
                        >
                            <option value="">Semua Unit Kerja</option>
                            @foreach ($unitKerjas as $unit)
                                <option value="{{ $unit->id }}" @selected((int) $unitKerjaId === (int) $unit->id)>
                                    {{ $unit->nama }}
                                </option>
                            @endforeach
                        </select>

                        <button
                            type="submit"
                            class="px-6 py-3 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed text-sm font-bold transition-all cursor-pointer"
                        >
                            Terapkan
                        </button>

                        @if ($q !== '' || $unitKerjaId)
                            <a
                                href="{{ route('admin.laporan-penemuan') }}"
                                class="px-5 py-3 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface text-sm font-bold text-center transition-all"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            {{-- Daftar Laporan Penemuan --}}
            <section class="bg-surface-container-lowest rounded-3xl p-6 lg:p-8 shadow-[0_16px_36px_-6px_rgba(23,34,34,0.04)] flex flex-col gap-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-label-md text-label-md text-on-surface-variant">
                        Menampilkan <strong class="text-on-surface">{{ $laporans->count() }}</strong> dari <strong class="text-on-surface">{{ $laporans->total() }}</strong> laporan penemuan
                    </p>
                </div>

                <div class="flex flex-col gap-4">
                    @forelse ($laporans as $laporan)
                        @php
                            $barang = $laporan->barang;
                            $waktu = $laporan->waktu_lapor ?? $laporan->created_at;
                        @endphp

                        <article class="rounded-2xl bg-surface-bright p-5 sm:p-6 shadow-sm flex flex-col lg:flex-row lg:items-start justify-between gap-5">
                            <div class="flex flex-col gap-3 min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-bold bg-surface-container px-3 py-1 rounded-full text-on-surface">
                                        {{ $barang?->kode_inventaris ?? '-' }}
                                    </span>

                                    <span class="text-xs font-semibold bg-secondary-container/40 text-[#00201f] px-3 py-1 rounded-full">
                                        {{ $barang?->unitKerja?->nama ?? 'Tanpa Unit Kerja' }}
                                    </span>

                                    <span class="text-xs font-medium bg-surface-container-low text-on-surface-variant px-3 py-1 rounded-full">
                                        {{ $barang?->jenis_penggunaan ?? 'Individu' }}
                                    </span>
                                </div>

                                <div>
                                    <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">
                                        {{ $barang?->nama ?? 'Barang tidak ditemukan' }}
                                    </h2>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                                        PIC: <strong class="text-on-surface">{{ $barang?->pic?->name ?? 'Belum ditentukan' }}</strong>
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl bg-surface-container-low p-4">
                                    <div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                                            Nama Penemu
                                        </span>
                                        <p class="text-sm font-bold text-on-surface mt-0.5">
                                            {{ $laporan->nama_penemu }}
                                        </p>
                                    </div>

                                    <div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                                            Lokasi Penemuan
                                        </span>
                                        <p class="text-sm font-bold text-on-surface mt-0.5">
                                            {{ $laporan->lokasi_penemuan }}
                                        </p>
                                    </div>
                                </div>

                                @if ($laporan->keterangan)
                                    <p class="text-sm text-on-surface leading-relaxed">
                                        {{ $laporan->keterangan }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-col items-start lg:items-end justify-between gap-2 shrink-0 text-xs text-on-surface-variant">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-on-surface">
                                    <span class="material-symbols-outlined text-[18px] text-secondary">schedule</span>
                                    {{ $waktu ? $waktu->format('d M Y, H:i') : '-' }}
                                </span>
                                <span class="text-[11px] text-on-surface-variant">
                                    ID Laporan #{{ $laporan->id }}
                                </span>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl bg-surface-bright p-10 text-center">
                            <span class="material-symbols-outlined text-4xl text-on-surface-variant">
                                find_in_page
                            </span>
                            <p class="font-label-lg text-label-lg font-bold text-on-surface mt-2">
                                Belum ada laporan penemuan
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                Laporan yang dikirim melalui halaman QR publik akan muncul di sini.
                            </p>
                        </div>
                    @endforelse
                </div>

                @if ($laporans->hasPages())
                    <div class="pt-4 border-t border-outline-variant/20">
                        {{ $laporans->links() }}
                    </div>
                @endif
            </section>

        </div>
    </div>
</main>
@endsection
