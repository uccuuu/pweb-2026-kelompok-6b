@extends('layouts.admin')

@section('title', 'Mutasi Barang - Inventra')

@section('content')
<main class="w-full pt-4 lg:pt-20 pb-28 lg:pb-16 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-10 pt-1 pb-4">
        <div class="flex flex-col w-full">

            {{-- Header Halaman --}}
            <section class="flex flex-col gap-5 mb-8">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex flex-col gap-3 min-w-0">
                        <div class="inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-full bg-primary-container text-on-primary-container text-[10px] font-bold uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-secondary"></span>
                            Perpindahan Aset • Administrator
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="font-headline-lg text-2xl sm:text-3xl lg:text-4xl font-extrabold text-on-surface tracking-tight">
                                Riwayat Mutasi Barang
                            </h1>

                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container/50 text-[#00201f] text-xs font-bold">
                                <span class="material-symbols-outlined text-[16px]">swap_horiz</span>
                                {{ $totalMutasi }} Total Mutasi
                            </span>
                        </div>

                        <p class="font-body-md text-sm sm:text-base text-on-surface-variant max-w-2xl">
                            Catatan perpindahan barang antar-Unit Kerja beserta penanggung jawab dan petugas pelaksana mutasi.
                        </p>
                    </div>

                    <a href="{{ route('admin.mutasi-barang.create') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-primary-container text-on-primary-container text-xs sm:text-sm font-bold shadow-[0_8px_20px_-3px_rgba(103,112,0,0.25)] hover:brightness-105 active:scale-95 transition-all self-start lg:self-auto shrink-0">
                        <span class="material-symbols-outlined text-[20px]">swap_horiz</span>
                        <span>Catat Mutasi Barang</span>
                    </a>
                </div>

                {{-- Flash Message --}}
                @if (session('success'))
                    <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-800 shadow-sm">
                        <span class="material-symbols-outlined text-[20px] text-emerald-600 shrink-0">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm font-medium text-red-800 shadow-sm">
                        <span class="material-symbols-outlined text-[20px] text-red-600 shrink-0">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{-- Pencarian & Filter --}}
                <form action="{{ route('admin.mutasi-barang.index') }}" method="GET"
                    class="bg-surface-container-lowest p-4 lg:p-5 rounded-3xl shadow-sm flex flex-col lg:flex-row lg:items-center gap-3">
                    <div class="relative flex-1 min-w-0">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[22px]">
                            search
                        </span>
                        <input type="text" name="q" value="{{ $q }}"
                            placeholder="Cari kode barang, nama barang, unit kerja, PIC, petugas, atau keterangan..."
                            class="w-full pl-12 pr-4 py-3 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant text-sm rounded-full outline-none ring-2 ring-transparent focus:bg-surface focus:ring-secondary/30 transition-all">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <select name="unit_kerja_id"
                            class="px-4 py-3 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30">
                            <option value="">Semua Unit Kerja</option>
                            @foreach ($unitKerjas as $unit)
                                <option value="{{ $unit->id }}" @selected((int) $unitKerjaId === (int) $unit->id)>
                                    {{ $unit->nama }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                            class="px-6 py-3 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed text-xs font-bold transition-all cursor-pointer">
                            Terapkan
                        </button>

                        @if ($q !== '' || $unitKerjaId)
                            <a href="{{ route('admin.mutasi-barang.index') }}"
                                class="px-5 py-3 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold text-center transition-all">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            {{-- Daftar Riwayat Mutasi --}}
            <section class="bg-surface-container-lowest rounded-3xl p-4 sm:p-6 lg:p-8 shadow-[0_16px_36px_-6px_rgba(23,34,34,0.04)] flex flex-col gap-5">
                <p class="text-xs sm:text-sm text-on-surface-variant">
                    Menampilkan <strong class="text-on-surface">{{ $mutasis->count() }}</strong> dari <strong class="text-on-surface">{{ $mutasis->total() }}</strong> riwayat mutasi barang
                </p>

                <div class="flex flex-col gap-4">
                    @forelse ($mutasis as $mutasi)
                        @php
                            $kodeBarang = $mutasi->kode_inventaris ?: ($mutasi->barang?->kode_inventaris ?? '-');
                            $namaBarang = $mutasi->nama_barang ?: ($mutasi->barang?->nama ?? 'Barang tidak tersedia');
                            $unitAsalNama = $mutasi->unit_asal_nama ?: ($mutasi->unitAsal?->nama ?? '-');
                            $unitTujuanNama = $mutasi->unit_tujuan_nama ?: ($mutasi->unitTujuan?->nama ?? '-');
                            $picAsalNama = $mutasi->pic_asal_nama ?: $mutasi->picAsal?->name;
                            $picTujuanNama = $mutasi->pic_tujuan_nama ?: $mutasi->picTujuan?->name;
                            $petugasNama = $mutasi->petugas_nama ?: ($mutasi->petugas?->name ?? '-');
                        @endphp

                        <article class="rounded-2xl bg-surface-bright p-4 sm:p-6 shadow-sm flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                            <div class="flex flex-col gap-3 min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-bold bg-surface-container px-3 py-1 rounded-full text-on-surface">
                                        {{ $kodeBarang }}
                                    </span>
                                    <span class="text-xs font-semibold bg-surface-container-low text-on-surface-variant px-3 py-1 rounded-full">
                                        Mutasi #{{ $mutasi->id }}
                                    </span>
                                    @if ($mutasi->barang)
                                        <a href="{{ route('admin.barang.edit', $mutasi->barang) }}"
                                            class="text-xs font-bold text-secondary hover:underline">
                                            Lihat Barang
                                        </a>
                                    @endif
                                </div>

                                <h2 class="text-base sm:text-lg font-bold text-on-surface break-words">
                                    {{ $namaBarang }}
                                </h2>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl bg-surface-container-low p-3.5 sm:p-4">
                                    <div class="min-w-0">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                                            Unit Kerja Asal
                                        </span>
                                        <p class="text-sm font-bold text-on-surface mt-0.5 break-words">
                                            {{ $unitAsalNama }}
                                        </p>
                                        @if ($picAsalNama)
                                            <p class="text-xs text-on-surface-variant mt-0.5 break-words">
                                                PIC Asal: {{ $picAsalNama }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">
                                            Unit Kerja Tujuan
                                        </span>
                                        <p class="text-sm font-bold text-on-surface mt-0.5 break-words">
                                            {{ $unitTujuanNama }}
                                        </p>
                                        @if ($picTujuanNama)
                                            <p class="text-xs text-on-surface-variant mt-0.5 break-words">
                                                PIC Tujuan: {{ $picTujuanNama }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <p class="text-sm text-on-surface leading-relaxed whitespace-pre-line break-words">
                                    {{ $mutasi->keterangan }}
                                </p>
                            </div>

                            <div class="flex flex-row lg:flex-col items-center lg:items-end justify-between gap-2 shrink-0 text-xs text-on-surface-variant">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-on-surface">
                                    <span class="material-symbols-outlined text-[18px] text-secondary">schedule</span>
                                    {{ $mutasi->tanggal_mutasi?->format('d M Y, H:i') ?? '-' }}
                                </span>
                                <span class="text-xs text-on-surface-variant break-words">
                                    Petugas: <strong class="text-on-surface">{{ $petugasNama }}</strong>
                                </span>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl bg-surface-bright p-10 text-center">
                            <span class="material-symbols-outlined text-4xl text-on-surface-variant">swap_horiz</span>
                            <p class="text-base font-bold text-on-surface mt-2">
                                Belum ada riwayat mutasi barang
                            </p>
                            <p class="text-sm text-on-surface-variant mt-1">
                                Klik "Catat Mutasi Barang" untuk memindahkan aset antar-Unit Kerja.
                            </p>
                        </div>
                    @endforelse
                </div>

                @if ($mutasis->hasPages())
                    <div class="pt-4 border-t border-outline-variant/20">
                        {{ $mutasis->links() }}
                    </div>
                @endif
            </section>

        </div>
    </div>
</main>
@endsection
