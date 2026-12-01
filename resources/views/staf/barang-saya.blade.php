@extends('layouts.staff')

@section('title', 'Barang Saya - Inventra')

@section('content')

@php
    $daftarKategori = collect($barangIndividu)
        ->merge($barangBersama)
        ->pluck('kategori')
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp

<main class="w-full pt-4 lg:pt-8 pb-24 lg:pb-12 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 pt-1 pb-4">
        <div class="flex flex-col w-full pb-16">

            {{-- Header Halaman --}}
            <section class="flex flex-col gap-6 mb-8">

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">

                    <div>
                        <h1 class="font-headline-lg text-headline-lg lg:font-display-lg lg:text-display-lg text-on-surface tracking-tight">
                            Barang Saya
                        </h1>

                        <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
                            Inventaris yang ditugaskan dan digunakan unit kerjamu untuk kelancaran operasional harian.
                        </p>
                    </div>
                </div>

            </section>

            {{-- Toolbar --}}
            <section class="flex flex-col gap-4 mb-8">

                <div class="flex flex-col gap-3.5 bg-surface-container-lowest/90 backdrop-blur-md rounded-3xl shadow-sm p-4 sm:p-5">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 min-w-0">
                        {{-- Tab --}}
                        <div class="flex items-center rounded-full bg-surface-container p-1 w-full sm:w-fit shrink-0">

                            <button
                                id="tab-individu"
                                type="button"
                                onclick="switchCategory('individu')"
                                class="flex-1 sm:flex-initial flex items-center justify-center gap-1.5 rounded-full bg-surface-container-lowest px-4 sm:px-5 py-2.5 text-xs sm:text-sm font-semibold text-on-surface shadow-sm transition-all whitespace-nowrap cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-lg text-secondary">person</span>
                                Individu ({{ count($barangIndividu) }})
                            </button>

                            <button
                                id="tab-bersama"
                                type="button"
                                onclick="switchCategory('bersama')"
                                class="flex-1 sm:flex-initial flex items-center justify-center gap-1.5 rounded-full px-4 sm:px-5 py-2.5 text-xs sm:text-sm font-semibold text-on-surface-variant transition-all hover:text-on-surface whitespace-nowrap cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-lg">groups</span>
                                Bersama ({{ count($barangBersama) }})
                            </button>

                        </div>

                        {{-- Search --}}
                        <div class="relative w-full md:max-w-sm lg:max-w-md min-w-0">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-tertiary">
                                search
                            </span>

                            <input
                                id="searchBarang"
                                type="text"
                                placeholder="Cari nama atau kode barang..."
                                class="w-full rounded-full bg-surface-container-low py-2.5 pl-11 pr-4 text-sm text-on-surface outline-none transition-all placeholder:text-tertiary focus:bg-surface-container-lowest focus:ring-2 focus:ring-[#AFC7D0]"
                            >
                        </div>
                    </div>

                    {{-- Filter Kategori --}}
                    <div class="flex flex-wrap items-center gap-2 min-w-0">

                        <button
                            type="button"
                            data-filter="semua"
                            class="filter-chip whitespace-nowrap rounded-full bg-primary-container px-4 py-2 text-xs font-bold text-on-primary-container shadow-sm transition-colors cursor-pointer"
                        >
                            Semua
                        </button>

                        @foreach ($daftarKategori as $kategori)
                            <button
                                type="button"
                                data-filter="{{ strtolower($kategori) }}"
                                class="filter-chip whitespace-nowrap rounded-full bg-surface-container-low px-4 py-2 text-xs font-bold text-on-surface transition-colors hover:bg-surface-container-high cursor-pointer"
                            >
                                {{ $kategori }}
                            </button>
                        @endforeach

                    </div>

                </div>
            </section>

            {{-- Barang Individu --}}
            <section id="section-individu" class="mb-12 scroll-mt-28">

                <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-3 mb-5">
                    <div>
                        <h2 class="font-headline-md text-headline-md font-bold text-on-surface tracking-tight">
                            Barang Individu
                        </h2>

                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                            Aset yang terdaftar atas nama dan tanggung jawab Anda.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 lg:gap-6">

                    @foreach ($barangIndividu as $barang)
                        <x-staff.barang-card :barang="$barang" tipe="Individu" />
                    @endforeach

                </div>
            </section>

            {{-- Barang Bersama --}}
            <section id="section-bersama" class="mb-8 scroll-mt-28">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-headline-md text-headline-md font-bold text-on-surface tracking-tight">
                                Barang Bersama Unit Administrasi
                            </h2>
                        </div>

                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                            Fasilitas bersama di Ruang Administrasi & Tata Usaha yang dapat Anda pergunakan.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">

                    @foreach ($barangBersama as $barang)
                        <x-staff.barang-card :barang="$barang" tipe="Bersama" />
                    @endforeach

                </div>

            </section>

        </div>
    </div>
</main>

{{-- QR Modal --}}
<div
    id="qr-modal"
    class="fixed inset-0 z-[60] hidden items-center justify-center bg-inverse-surface/40 p-4 backdrop-blur-md"
    onclick="if (event.target === this) closeQrModal()"
>
    <div
        id="qr-modal-content"
        class="relative w-full max-w-md rounded-lg bg-surface-container-lowest p-6 shadow-2xl transition-transform duration-300"
    >

        <div class="flex items-center justify-between border-b border-outline-variant pb-3">

            <div class="flex items-center gap-2">
                <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined">verified</span>
                </div>

                <span class="font-headline-sm text-headline-sm font-bold text-on-surface">
                    Identitas Resmi Aset
                </span>
            </div>

            <button
                type="button"
                onclick="closeQrModal()"
                class="flex h-9 w-9 items-center justify-center rounded-full bg-surface-container text-on-surface-variant transition hover:bg-surface-container-high"
            >
                <span class="material-symbols-outlined text-lg">close</span>
            </button>

        </div>

        <div class="mt-5 flex flex-col items-center text-center">

            <div class="flex items-center justify-center rounded-lg border border-outline-variant bg-white p-4 shadow-inner">
                <canvas
                    id="qr-code-canvas"
                    class="h-48 w-48"
                    aria-label="QR Code resmi aset"
                ></canvas>
            </div>

            <span id="modal-sku" class="mt-3 font-mono text-lg font-bold tracking-widest text-secondary"></span>

            <h4 id="modal-title" class="font-headline-sm text-headline-sm font-bold text-on-surface mt-1"></h4>

            <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 max-w-xs leading-relaxed">
                Ilustrasi kode QR aset. Gunakan kode QR resmi yang terpasang pada barang untuk proses pemindaian dan inspeksi.
            </p>

        </div>

        <div class="mt-6 flex flex-col gap-2">

            <a
                id="modal-qr-download"
                href="#"
                class="flex w-full items-center justify-center gap-2 rounded-full bg-primary-container px-4 py-2.5 font-label-md text-label-md font-bold text-on-primary-container transition hover:brightness-95"
            >
                <span class="material-symbols-outlined text-lg">download</span>
                Unduh QR (SVG)
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="flex w-full items-center justify-center gap-2 rounded-full bg-surface-container px-4 py-2.5 font-label-md text-label-md font-bold text-on-surface transition hover:bg-surface-container-high"
            >
                <span class="material-symbols-outlined text-lg">print</span>
                Unduh / Cetak Label QR
            </button>

            <button
                type="button"
                onclick="closeQrModal()"
                class="w-full rounded-full bg-secondary py-2.5 font-label-md text-label-md font-bold text-on-secondary transition hover:opacity-95"
            >
                Selesai Meninjau
            </button>

        </div>

    </div>
</div>

@push('scripts')
<script>
    function switchCategory(type) {
        const btnIndividu = document.getElementById('tab-individu');
        const btnBersama = document.getElementById('tab-bersama');

        const activeClass = [
            'bg-surface-container-lowest',
            'text-on-surface',
            'shadow-sm'
        ];

        const inactiveClass = [
            'text-on-surface-variant'
        ];

        [btnIndividu, btnBersama].forEach(button => {
            button.classList.remove(...activeClass);
            button.classList.add(...inactiveClass);
        });

        if (type === 'individu') {
            btnIndividu.classList.add(...activeClass);
            btnIndividu.classList.remove(...inactiveClass);

            document.getElementById('section-individu').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        } else {
            btnBersama.classList.add(...activeClass);
            btnBersama.classList.remove(...inactiveClass);

            document.getElementById('section-bersama').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }

    function closeQrModal() {
        const modal = document.getElementById('qr-modal');
        const content = document.getElementById('qr-modal-content');

        modal.classList.add('opacity-0');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }, 300);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchBarang');
        const filterButtons = document.querySelectorAll('.filter-chip');
        const cards = document.querySelectorAll('[data-barang-card]');

        let activeFilter = 'semua';

        function filterBarang() {
            const keyword = searchInput.value.toLowerCase().trim();

            cards.forEach(card => {
                const nama = card.dataset.nama || '';
                const kode = card.dataset.kode || '';
                const kategori = card.dataset.kategori || '';
                const kondisi = card.dataset.kondisi || '';

                const cocokKeyword =
                    nama.includes(keyword) ||
                    kode.includes(keyword) ||
                    kategori.includes(keyword) ||
                    kondisi.includes(keyword);

                let cocokFilter = true;

                if (activeFilter === 'elektronik') {
                    cocokFilter = kategori.includes('elektronik') ||
                        kategori.includes('aksesoris');
                } else if (activeFilter === 'peralatan') {
                    cocokFilter = kategori.includes('peralatan') ||
                        kategori.includes('printer');
                }

                card.classList.toggle('hidden', !(cocokKeyword && cocokFilter));
            });
        }

        searchInput.addEventListener('input', filterBarang);

        filterButtons.forEach(button => {
            button.addEventListener('click', function () {
                activeFilter = this.dataset.filter;

                filterButtons.forEach(item => {
                    item.classList.remove(
                        'bg-primary-container',
                        'text-on-primary-container'
                    );

                    item.classList.add(
                        'bg-surface-container-lowest',
                        'text-on-surface'
                    );
                });

                this.classList.remove(
                    'bg-surface-container-lowest',
                    'text-on-surface'
                );

                this.classList.add(
                    'bg-primary-container',
                    'text-on-primary-container'
                );

                filterBarang();
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeQrModal();
            }
        });
    });
</script>
@endpush

@endsection
