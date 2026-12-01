@extends('layouts.staff')

@section('title', 'Riwayat Laporan Penemuan - Inventra')

@section('content')
<main class="w-full pt-4 lg:pt-8 pb-28 lg:pb-16 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-4 sm:py-6">

        {{-- Header Halaman --}}
        <section class="flex flex-col gap-5 mb-8">
            <div>
                <h1 class="font-headline-lg text-2xl sm:text-3xl lg:text-4xl font-extrabold text-on-surface tracking-tight">
                    Riwayat Laporan Penemuan
                </h1>

                <p class="text-sm sm:text-base text-on-surface-variant max-w-2xl mt-1">
                    Laporan penemuan untuk barang tanggung jawab Anda dan barang bersama di unit kerja Anda.
                </p>
            </div>

            <form
                action="{{ route('staf.laporan-penemuan') }}"
                method="GET"
                class="bg-surface-container-lowest p-4 rounded-3xl shadow-sm flex flex-col lg:flex-row lg:items-center gap-3"
            >
                <div class="relative flex-1 min-w-0">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">
                        search
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari barang, kode, penemu, atau lokasi..."
                        class="w-full pl-11 pr-4 py-2.5 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant/70 text-sm rounded-full outline-none focus:ring-2 focus:ring-secondary/30"
                    >
                </div>

                <div class="flex flex-col sm:flex-row gap-2">
                    <select
                        name="status"
                        class="px-4 py-2.5 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30"
                    >
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed text-xs font-bold transition-all cursor-pointer"
                    >
                        Terapkan
                    </button>

                    @if ($q !== '' || $status !== '')
                        <a
                            href="{{ route('staf.laporan-penemuan') }}"
                            class="px-5 py-2.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold text-center transition-all"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        {{-- Daftar Laporan --}}
        <section class="bg-surface-container-lowest rounded-3xl p-4 sm:p-6 lg:p-8 shadow-[0_16px_36px_-6px_rgba(23,34,34,0.04)] flex flex-col gap-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-xs sm:text-sm text-on-surface-variant">
                    Menampilkan <strong class="text-on-surface">{{ $laporans->count() }}</strong> dari <strong class="text-on-surface">{{ $laporans->total() }}</strong> laporan penemuan
                </p>

                <a
                    href="{{ route('staf.notifikasi.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-secondary hover:underline"
                >
                    <span class="material-symbols-outlined text-[16px]">notifications</span>
                    Lihat Notifikasi Saya
                </a>
            </div>

            <div class="flex flex-col gap-4">
                @forelse ($laporans as $laporan)
                    @php
                        $barang = $laporan->barang;
                        $waktu = $laporan->waktu_lapor ?? $laporan->created_at;
                        $isIndividu = ($barang?->jenis_penggunaan ?? '') === \App\Models\Barang::JENIS_INDIVIDU;
                    @endphp

                    <article class="rounded-2xl bg-surface-bright p-4 sm:p-6 shadow-sm flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                        <div class="flex flex-col gap-3 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold bg-surface-container px-3 py-1 rounded-full text-on-surface">
                                    {{ $barang?->kode_inventaris ?? '-' }}
                                </span>

                                <span class="text-xs font-bold px-3 py-1 rounded-full {{ $laporan->statusBadgeClass() }}">
                                    {{ $laporan->status ?: \App\Models\LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI }}
                                </span>

                                <span class="text-xs font-bold px-3 py-1 rounded-full {{ $isIndividu ? 'bg-[#95F2F0]/50 text-[#00201F]' : 'bg-[#E2E8F8] text-[#474835]' }}">
                                    {{ $barang?->jenis_penggunaan ?? 'Individu' }}
                                </span>

                                @if ($barang?->unitKerja)
                                    <span class="text-xs font-medium bg-surface-container-low text-on-surface-variant px-3 py-1 rounded-full">
                                        {{ $barang->unitKerja->nama }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-base sm:text-lg font-bold text-on-surface break-words">
                                {{ $barang?->nama ?? 'Barang tidak ditemukan' }}
                            </h2>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl bg-surface-container-low p-3.5 sm:p-4">
                                <div class="min-w-0">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                                        Nama Penemu
                                    </span>
                                    <p class="text-sm font-bold text-on-surface mt-0.5 break-words">
                                        {{ $laporan->nama_penemu }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                                        Lokasi Penemuan
                                    </span>
                                    <p class="text-sm font-bold text-on-surface mt-0.5 break-words">
                                        {{ $laporan->lokasi_penemuan }}
                                    </p>
                                </div>
                            </div>

                            @if ($laporan->keterangan)
                                <p class="text-sm text-on-surface leading-relaxed break-words">
                                    {{ $laporan->keterangan }}
                                </p>
                            @endif

                            @if ($laporan->catatan_penanganan)
                                <p class="text-xs text-secondary font-medium break-words">
                                    Catatan terakhir: {{ $laporan->catatan_penanganan }}
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-row lg:flex-col items-center lg:items-end justify-between gap-3 shrink-0 text-xs text-on-surface-variant">
                            <div class="flex flex-col items-start lg:items-end gap-1">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-on-surface">
                                    <span class="material-symbols-outlined text-[18px] text-secondary">schedule</span>
                                    {{ $waktu ? $waktu->format('d M Y, H:i') : '-' }}
                                </span>
                                <span class="text-[11px] text-on-surface-variant">
                                    ID Laporan #{{ $laporan->id }}
                                </span>
                            </div>

                            <a href="{{ route('staf.laporan-penemuan.show', $laporan) }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-secondary text-on-secondary text-xs font-bold hover:brightness-105 transition-all">
                                Detail & Tindak Lanjut
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl bg-surface-bright p-10 text-center">
                        <span class="material-symbols-outlined text-4xl text-on-surface-variant">
                            find_in_page
                        </span>
                        <p class="text-base font-bold text-on-surface mt-2">
                            Belum ada laporan penemuan
                        </p>
                        <p class="text-sm text-on-surface-variant mt-1">
                            Laporan penemuan untuk barang Anda atau barang bersama unit kerja Anda akan muncul di sini.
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
</main>
@endsection
