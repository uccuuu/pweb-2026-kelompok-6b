@extends('layouts.staff')

@section('title', 'Barang Saya - Inventra')

@section('content')

@php
    $barangIndividu = [
        [
            'nama' => 'ThinkPad T14 Gen 3',
            'kode' => 'INV-2026-001',
            'kategori' => 'Elektronik',
            'pic' => auth()->user()->name ?? 'Nadia Putri',
            'jabatan' => 'Staf Administrasi',
            'inisial' => 'NP',
            'kondisi' => 'Kondisi Baik',
            'spesifikasi' => 'Intel Core i7 12th Gen • 16GB LPDDR5 • 512GB NVMe SSD • Display 14" WUXGA',
            'gambar' => 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=900',
            'lokasi' => 'Ruang Administrasi Lt. 2',
        ],
        [
            'nama' => 'Jabra Evolve 65 Wireless',
            'kode' => 'INV-2026-012',
            'kategori' => 'Aksesoris',
            'pic' => auth()->user()->name ?? 'Nadia Putri',
            'jabatan' => 'Staf Administrasi',
            'inisial' => 'NP',
            'kondisi' => 'Kondisi Baik',
            'spesifikasi' => 'Dual Connectivity Bluetooth & USB • Noise Cancelling Mic • Baterai 14 Jam',
            'gambar' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=900',
            'lokasi' => 'Ruang Administrasi Lt. 2',
        ],
    ];

    $barangBersama = [
        [
            'nama' => 'Canon imageRUNNER 2630i',
            'kode' => 'INV-2024-044',
            'kategori' => 'Peralatan Kantor',
            'pic' => 'Andi Pratama',
            'jabatan' => 'PIC Utama Fasilitas',
            'inisial' => 'AP',
            'kondisi' => 'Siap Pakai',
            'spesifikasi' => 'A3 Multifungsi • Terkoneksi Jaringan LAN',
            'gambar' => 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?w=900',
            'lokasi' => 'Selasar Tata Usaha Lt. 2',
        ],
        [
            'nama' => 'Proyektor Epson EB-X51',
            'kode' => 'INV-2025-089',
            'kategori' => 'Elektronik Rapat',
            'pic' => auth()->user()->name ?? 'Nadia Putri',
            'jabatan' => 'PIC Peminjaman',
            'inisial' => 'NP',
            'kondisi' => 'Tersedia di Lemari A',
            'spesifikasi' => '3800 Lumens • HDMI/VGA • Termasuk Tas & Remote Kontrol',
            'gambar' => 'https://images.unsplash.com/photo-1535016120720-40c646be5580?w=900',
            'lokasi' => 'Ruang Rapat Administrasi',
        ],
        [
            'nama' => 'HP LaserJet Pro M404dn',
            'kode' => 'INV-2023-110',
            'kategori' => 'Printer Desk',
            'pic' => 'Andi Pratama',
            'jabatan' => 'PIC Utama Fasilitas',
            'inisial' => 'AP',
            'kondisi' => 'Toner 85%',
            'spesifikasi' => 'Duplex Auto-Print • Cetak Cepat • Koneksi LAN',
            'gambar' => 'https://images.unsplash.com/photo-1612198188060-c7c2a3b66eae?w=900',
            'lokasi' => 'Meja Pelayanan Surat',
        ],
    ];
@endphp

<main class="min-h-screen w-full bg-gradient-to-br from-[#C9D8DE] via-[#EFF1D7] to-[#D7E5E1] pt-20 text-[#151C27]">
    <div class="mx-auto max-w-7xl px-6 py-8">

        {{-- Hero --}}
        <section class="relative mb-8">
            <div class="flex flex-col justify-between gap-6 pb-2 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/80 px-3.5 py-1.5 shadow-sm backdrop-blur-md">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-[#006A68]"></span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#474835]">
                            Portal Staf • Unit Administrasi
                        </span>
                    </div>

                    <h1 class="text-4xl font-bold tracking-tight text-[#151C27] sm:text-5xl">
                        Barang Saya
                    </h1>

                    <p class="mt-2 text-base leading-relaxed text-[#474835]/90">
                        Inventaris yang ditugaskan dan digunakan unit kerjamu untuk kelancaran operasional harian.
                    </p>
                </div>

                {{-- Statistik --}}
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-3 rounded-2xl bg-white px-4 py-2.5 shadow-sm transition hover:shadow-md">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#92EFED] text-[#006E6D]">
                            <span class="material-symbols-outlined text-xl">badge</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#151C27]">{{ count($barangIndividu) }} Barang Individu</p>
                            <p class="text-[10px] text-[#474835]">Ditugaskan ke Anda</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-2xl bg-white px-4 py-2.5 shadow-sm transition hover:shadow-md">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#D9E5E4] text-[#556160]">
                            <span class="material-symbols-outlined text-xl">groups</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#151C27]">{{ count($barangBersama) }} Barang Bersama</p>
                            <p class="text-[10px] text-[#474835]">Unit Administrasi</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-2xl bg-white px-4 py-2.5 shadow-sm transition hover:shadow-md">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#DCE2F3] text-[#474835]">
                            <span class="material-symbols-outlined text-xl">apartment</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#151C27]">Gedung Utama Lt. 2</p>
                            <p class="text-[10px] text-[#474835]">Tata Usaha & Ops</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tab, pencarian, dan filter --}}
        <section class="mb-8 flex flex-col gap-4">
            <div class="flex flex-col justify-between gap-4 rounded-3xl bg-white/70 p-2 shadow-[0_8px_30px_-6px_rgba(23,34,34,0.04)] backdrop-blur-xl lg:flex-row lg:items-center">

                <div class="flex items-center rounded-full bg-[#E2E8F8]/60 p-1">
                    <button
                        id="tab-individu"
                        type="button"
                        onclick="switchCategory('individu')"
                        class="flex items-center gap-2 rounded-full bg-white px-6 py-2.5 text-sm font-semibold text-[#151C27] shadow-sm transition-all"
                    >
                        <span class="material-symbols-outlined text-lg text-[#006A68]">check_circle</span>
                        Individu ({{ count($barangIndividu) }})
                    </button>

                    <button
                        id="tab-bersama"
                        type="button"
                        onclick="switchCategory('bersama')"
                        class="flex items-center gap-2 rounded-full px-6 py-2.5 text-sm font-semibold text-[#474835] transition-all hover:text-[#151C27]"
                    >
                        <span class="material-symbols-outlined text-lg">share</span>
                        Bersama ({{ count($barangBersama) }})
                    </button>
                </div>

                <div class="ml-auto flex w-full max-w-2xl flex-col items-center gap-3 sm:flex-row">
                    <div class="relative w-full">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-xl text-[#787963]">search</span>
                        <input
                            id="searchBarang"
                            type="text"
                            placeholder="Cari di daftar barang saya (nama, nomor seri, SKU)..."
                            class="w-full rounded-full bg-white py-2.5 pl-11 pr-4 text-sm text-[#151C27] shadow-inner placeholder:text-[#787963] focus:outline-none focus:ring-2 focus:ring-[#006A68]/40"
                        >
                    </div>

                    <div class="flex w-full shrink-0 items-center gap-2 overflow-x-auto pb-1 sm:w-auto sm:pb-0">
                        <button type="button" data-filter="semua" class="filter-chip whitespace-nowrap rounded-full bg-[#006A68] px-4 py-2 text-[10px] font-bold text-white shadow-sm">
                            Semua Kondisi
                        </button>
                        <button type="button" data-filter="elektronik" class="filter-chip whitespace-nowrap rounded-full bg-white px-4 py-2 text-[10px] font-bold text-[#474835] shadow-sm transition hover:text-[#151C27]">
                            Elektronik
                        </button>
                        <button type="button" data-filter="peralatan" class="filter-chip whitespace-nowrap rounded-full bg-white px-4 py-2 text-[10px] font-bold text-[#474835] shadow-sm transition hover:text-[#151C27]">
                            Peralatan
                        </button>
                    </div>
                </div>
            </div>

            {{-- Banner hak akses --}}
            <div class="flex items-center justify-between gap-4 rounded-2xl bg-[#92EFED]/40 px-5 py-3 backdrop-blur-sm">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[22px] text-[#006A68]">verified_user</span>
                    <p class="text-xs leading-relaxed text-[#00504E]">
                        <strong class="font-bold">Hak Akses Staf:</strong>
                        Anda dapat melihat rincian spesifikasi teknis, sertifikat QR resmi, dan mengajukan pelaporan kendala fisik barang secara langsung.
                    </p>
                </div>

                <a href="#" class="hidden shrink-0 items-center gap-1 text-[10px] font-bold text-[#006A68] hover:underline md:inline-flex">
                    Panduan Inventaris
                    <span class="material-symbols-outlined text-base">north_east</span>
                </a>
            </div>
        </section>

        {{-- Barang individu --}}
        <section id="section-individu" class="mb-12 scroll-mt-28">
            <div class="mb-4 flex items-baseline justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-[#151C27]">Barang Mandiri Anda</h2>
                    <p class="mt-0.5 text-xs text-[#474835]">
                        Aset terikat langsung dengan NIP dan tanggung jawab dinas Anda
                    </p>
                </div>
                <span class="shrink-0 text-xs font-semibold text-[#474835]">
                    {{ count($barangIndividu) }} Unit Terdaftar
                </span>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($barangIndividu as $barang)
                    <x-staff.barang-card :barang="$barang" tipe="Individu" />
                @endforeach

                {{-- Kartu layanan fasilitas --}}
                <article class="flex flex-col justify-between rounded-[28px] border-2 border-dashed border-[#C8C8AF]/60 bg-gradient-to-b from-white/60 to-[#E7EEFE]/50 p-6 backdrop-blur-sm">
                    <div>
                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#92EFED] text-[#006E6D] shadow-sm">
                            <span class="material-symbols-outlined text-[26px]">inventory_2</span>
                        </div>

                        <span class="rounded-full bg-[#E2E8F8] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#474835]">
                            Layanan Fasilitas
                        </span>

                        <h3 class="mt-2 text-lg font-bold text-[#151C27]">
                            Butuh Fasilitas Tambahan?
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-[#474835]">
                            Pengajuan laptop pengganti, monitor sekunder, atau perangkat ergonomis diajukan melalui sistem persetujuan Kepala Tata Usaha.
                        </p>
                    </div>

                    <div class="mt-6">
                        <a href="#" class="flex w-full items-center justify-center gap-2 rounded-full bg-white px-4 py-3 text-sm font-bold text-[#151C27] shadow-sm transition hover:bg-[#006A68] hover:text-white">
                            <span class="material-symbols-outlined text-lg">menu_book</span>
                            SOP Pengajuan Aset
                        </a>
                    </div>
                </article>

                {{-- Kartu status verifikasi --}}
                <article class="flex flex-col justify-between rounded-[28px] bg-white p-6 shadow-[0_4px_24px_-4px_rgba(23,34,34,0.06)]">
                    <div>
                        <div class="mb-4 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#474835]">Status Verifikasi</span>
                            <span class="h-2.5 w-2.5 rounded-full bg-[#006A68]"></span>
                        </div>

                        <div class="my-2 flex items-center gap-4">
                            <div class="relative h-16 w-16 shrink-0">
                                <svg class="h-full w-full -rotate-90" viewBox="0 0 36 36">
                                    <path class="text-[#DCE2F3]" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="4"></path>
                                    <path class="text-[#006A68]" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="100, 100" stroke-linecap="round" stroke-width="4"></path>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="text-xs font-bold text-[#151C27]">100%</span>
                                </div>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-[#151C27]">Sensus Q1 2026</p>
                                <p class="text-xs text-[#474835]">
                                    Aset individu telah dipindai dan tervalidasi aktif.
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-start gap-2.5 rounded-xl bg-[#F0F3FF] p-3 text-xs text-[#474835]">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-lg text-[#006A68]">event</span>
                            <span>
                                Jadwal re-evaluasi fisik berkala berikutnya:
                                <strong>28 April 2026</strong>
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 pt-2">
                        <button
                            type="button"
                            onclick="alert('Laporan kendala: Silakan gunakan pemindai QR untuk melapor langsung ke teknisi TI.')"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-[#E7EEFE] px-4 py-2.5 text-xs font-bold text-[#151C27] transition hover:bg-[#DCE2F3]"
                        >
                            <span class="material-symbols-outlined text-lg">build</span>
                            Lapor Masalah Barang
                        </button>
                    </div>
                </article>
            </div>
        </section>

        {{-- Barang bersama --}}
        <section id="section-bersama" class="mb-8 scroll-mt-28">
            <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-2xl font-bold tracking-tight text-[#151C27]">
                            Barang Bersama Unit Administrasi
                        </h2>
                        <span class="rounded-full bg-[#006A68]/10 px-2.5 py-0.5 text-[10px] font-bold text-[#006A68]">
                            {{ count($barangBersama) }} Perangkat Terpasang
                        </span>
                    </div>
                    <p class="mt-0.5 text-xs text-[#474835]">
                        Fasilitas bersama di Ruang Administrasi & Tata Usaha yang dapat Anda pergunakan
                    </p>
                </div>

                <a href="#" class="flex items-center gap-1 text-sm font-bold text-[#006A68] hover:underline">
                    Semua Aset Unit
                    <span class="material-symbols-outlined text-lg">chevron_right</span>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($barangBersama as $barang)
                    <x-staff.barang-card :barang="$barang" tipe="Bersama" />
                @endforeach
            </div>
        </section>
    </div>
</main>

{{-- Modal QR --}}
<div
    id="qr-modal"
    class="fixed inset-0 z-[60] hidden items-center justify-center bg-[#151C27]/40 p-4 opacity-0 backdrop-blur-md transition-opacity duration-300"
    onclick="if (event.target === this) closeQrModal()"
>
    <div
        id="qr-modal-content"
        class="relative w-full max-w-md scale-95 rounded-3xl bg-white p-6 shadow-[0_24px_50px_-12px_rgba(23,34,34,0.2)] transition-transform duration-300"
    >
        <div class="flex items-center justify-between border-b border-[#E7EEFE] pb-3">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[#006A68]">verified</span>
                <span class="text-lg font-bold text-[#151C27]">Identitas Resmi Aset</span>
            </div>

            <button
                type="button"
                onclick="closeQrModal()"
                class="flex h-8 w-8 items-center justify-center rounded-full bg-[#E7EEFE] text-[#474835] transition hover:bg-[#DCE2F3]"
            >
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>

        <div class="mt-5 flex flex-col items-center text-center">
            <div class="flex items-center justify-center rounded-2xl border border-[#E2E8F8] bg-white p-4 shadow-inner">
                <svg class="h-48 w-48 text-[#151C27]" fill="currentColor" viewBox="0 0 100 100" aria-label="Ilustrasi kode QR">
                    <rect fill="none" height="24" rx="2" stroke="currentColor" stroke-width="4" width="24" x="10" y="10"></rect>
                    <rect height="12" width="12" x="16" y="16"></rect>
                    <rect fill="none" height="24" rx="2" stroke="currentColor" stroke-width="4" width="24" x="66" y="10"></rect>
                    <rect height="12" width="12" x="72" y="16"></rect>
                    <rect fill="none" height="24" rx="2" stroke="currentColor" stroke-width="4" width="24" x="10" y="66"></rect>
                    <rect height="12" width="12" x="16" y="72"></rect>
                    <rect height="8" width="8" x="42" y="14"></rect>
                    <rect height="8" width="16" x="42" y="30"></rect>
                    <rect height="16" width="8" x="14" y="42"></rect>
                    <rect height="8" width="12" x="30" y="42"></rect>
                    <rect height="8" width="8" x="50" y="46"></rect>
                    <rect height="12" width="8" x="44" y="66"></rect>
                    <rect height="6" width="12" x="62" y="62"></rect>
                    <rect height="16" width="8" x="80" y="44"></rect>
                    <rect height="14" width="16" x="68" y="74"></rect>
                    <circle cx="50" cy="50" fill="#006A68" r="4"></circle>
                </svg>
            </div>

            <span id="modal-sku" class="mt-3 font-mono text-lg font-bold tracking-widest text-[#006A68]"></span>
            <h4 id="modal-title" class="mt-1 text-base font-bold text-[#151C27]"></h4>

            <p class="mt-1 max-w-xs text-xs leading-relaxed text-[#474835]">
                Ilustrasi kode QR aset. Gunakan kode QR resmi yang terpasang pada barang untuk proses pemindaian dan inspeksi.
            </p>
        </div>

        <div class="mt-6 flex flex-col gap-2">
            <button
                type="button"
                onclick="window.print()"
                class="flex w-full items-center justify-center gap-2 rounded-full bg-[#E7EEFE] py-2.5 text-sm font-bold text-[#151C27] transition hover:bg-[#DCE2F3]"
            >
                <span class="material-symbols-outlined text-lg">print</span>
                Unduh / Cetak Label QR
            </button>

            <button
                type="button"
                onclick="closeQrModal()"
                class="w-full rounded-full bg-[#006A68] py-2.5 text-sm font-bold text-white transition hover:bg-[#00504E]"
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
            'bg-white',
            'text-[#151C27]',
            'shadow-sm'
        ];

        const inactiveClass = [
            'text-[#474835]'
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

    function openQrModal(sku, title) {
        const modal = document.getElementById('qr-modal');
        const content = document.getElementById('qr-modal-content');

        document.getElementById('modal-sku').textContent = sku;
        document.getElementById('modal-title').textContent = title;

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        });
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
                    item.classList.remove('bg-[#006A68]', 'text-white');
                    item.classList.add('bg-white', 'text-[#474835]');
                });

                this.classList.remove('bg-white', 'text-[#474835]');
                this.classList.add('bg-[#006A68]', 'text-white');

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