@extends('layouts.staff')

@section('title', 'Riwayat Laporan Penemuan - Inventra')

@section('content')
<main class="w-full pt-10 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-7xl px-6 py-8">

        {{-- Header Halaman --}}
        <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
            <div>
                <h1 class="font-headline-lg text-headline-lg lg:font-display-lg lg:text-display-lg text-on-surface tracking-tight">
                    Riwayat Laporan Penemuan
                </h1>

                <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
                    Laporan penemuan untuk barang tanggung jawab Anda dan barang bersama di unit kerja Anda.
                </p>
            </div>

            <form
                action="{{ route('staf.laporan-penemuan') }}"
                method="GET"
                class="relative flex items-center bg-surface-container-lowest shadow-sm rounded-full px-4 py-2.5 w-full lg:w-96"
            >
                <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2.5">
                    search
                </span>
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Cari barang, kode, penemu, atau lokasi..."
                    class="bg-transparent border-0 outline-none w-full font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/60 focus:ring-0"
                >
                @if ($q !== '')
                    <a
                        href="{{ route('staf.laporan-penemuan') }}"
                        class="ml-2 text-on-surface-variant hover:text-on-surface flex items-center"
                        title="Reset pencarian"
                    >
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </a>
                @endif
            </form>
        </section>

        {{-- Daftar Laporan --}}
        <section class="bg-surface-container-lowest rounded-3xl p-6 lg:p-8 shadow-[0_16px_36px_-6px_rgba(23,34,34,0.04)] flex flex-col gap-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="font-label-md text-label-md text-on-surface-variant">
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

                    <article class="rounded-2xl bg-surface-bright p-5 sm:p-6 shadow-sm flex flex-col lg:flex-row lg:items-start justify-between gap-5">
                        <div class="flex flex-col gap-3 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold bg-surface-container px-3 py-1 rounded-full text-on-surface">
                                    {{ $barang?->kode_inventaris ?? '-' }}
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

                            <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">
                                {{ $barang?->nama ?? 'Barang tidak ditemukan' }}
                            </h2>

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

                        <div class="flex flex-col items-start lg:items-end gap-2 shrink-0 text-xs text-on-surface-variant">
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
