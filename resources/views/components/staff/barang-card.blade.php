@props([
    'barang',
    'tipe' => 'Individu',
    'showQrButton' => true,
    'showSelfLabel' => true,
])

@php
    $isIndividu = $tipe === 'Individu';
@endphp

<article
    data-barang-card
    data-nama="{{ strtolower($barang['nama']) }}"
    data-kode="{{ strtolower($barang['kode']) }}"
    data-kategori="{{ strtolower($barang['kategori']) }}"
    data-kondisi="{{ strtolower($barang['kondisi']) }}"
    class="group min-w-0 flex flex-col justify-between rounded-[28px] bg-white p-5 shadow-[0_4px_24px_-4px_rgba(23,34,34,0.06)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_16px_36px_-6px_rgba(0,106,104,0.12)]"
>
    <div>
        {{-- Informasi PIC --}}
        <div class="mb-3 flex items-center justify-between border-b-0 pb-3">
            <div class="flex min-w-0 items-center gap-2.5">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $isIndividu ? 'bg-[#95F2F0] text-[#00201F]' : 'bg-[#D9E5E4] text-[#3D4949]' }} text-[10px] font-bold">
                    {{ $barang['inisial'] }}
                </div>

                <div class="flex min-w-0 flex-col leading-tight">
                    <span class="truncate text-xs font-bold text-[#151C27]">
                        {{ $barang['pic'] }}{{ ($isIndividu && $showSelfLabel) ? ' (Anda)' : '' }}
                    </span>
                    <span class="truncate text-[10px] text-[#474835]">
                        {{ $barang['jabatan'] }}
                    </span>
                </div>
            </div>

            <span class="shrink-0 rounded-full {{ $isIndividu ? 'bg-[#95F2F0]/50 text-[#00201F]' : 'bg-[#E2E8F8] text-[#474835]' }} px-2 py-0.5 text-[10px] font-semibold">
                {{ $tipe }}
            </span>
        </div>

        {{-- Foto barang --}}
        <div class="relative flex h-48 w-full items-center justify-center overflow-hidden rounded-2xl bg-[#F0F3FF]/70 p-4">
            <img
                src="{{ $barang['gambar'] }}"
                alt="{{ $barang['nama'] }}"
                loading="lazy"
                class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-105"
            >

            <div class="absolute bottom-2.5 left-2.5 flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 shadow-sm backdrop-blur-md">
                <span class="h-2 w-2 rounded-full {{ str_contains(strtolower($barang['kondisi']), 'tersedia') ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                <span class="text-[10px] font-semibold text-[#151C27]">
                    {{ $barang['kondisi'] }}
                </span>
            </div>
        </div>

        {{-- Kategori dan kode inventaris --}}
        <div class="mt-4 flex flex-wrap items-center gap-1.5">
            <span class="rounded-full bg-[#E7EEFE] px-2.5 py-0.5 text-[10px] font-semibold text-[#474835]">
                {{ $barang['kategori'] }}
            </span>

            <span class="rounded-full bg-[#E7EEFE] px-2.5 py-0.5 font-mono text-[10px] font-medium text-[#151C27]">
                {{ $barang['kode'] }}
            </span>
        </div>

        {{-- Nama dan spesifikasi --}}
        <h3 class="mt-3 line-clamp-1 text-lg font-bold text-[#151C27] transition-colors group-hover:text-[#006A68]">
            {{ $barang['nama'] }}
        </h3>

        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#474835]">
            {{ $barang['spesifikasi'] }}
        </p>

        @if (!$isIndividu)
            <p class="mt-2 text-xs text-[#474835]">
                Lokasi: {{ $barang['lokasi'] }}
            </p>
        @endif
    </div>

    {{-- Tombol detail dan QR --}}
@if ($showQrButton)
    <div class="mt-6 pt-2">
        <button
            type="button"
            onclick="openQrModal(@js($barang['kode']), @js($barang['nama']), @js($barang['qr_url']), @js($barang['qr_download_url']))"
            class="flex w-full items-center justify-center gap-2 rounded-full {{ $isIndividu ? 'bg-[#E7F653] text-[#151C27] hover:bg-[#DCEB3C]' : 'bg-[#E7EEFE] text-[#151C27] hover:bg-[#E2E8F8]' }} px-4 py-3 text-xs font-bold transition-all"
        >
            <span class="material-symbols-outlined text-lg">
                {{ $isIndividu ? 'qr_code_2' : 'info' }}
            </span>

            {{ $isIndividu ? 'Lihat Detail & QR' : 'Detail & Kode QR' }}

            @if ($isIndividu)
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            @endif
        </button>
    </div>
@endif
</article>
