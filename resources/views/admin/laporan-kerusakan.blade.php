@extends('layouts.admin')

@section('title', 'Laporan Kerusakan - Inventra')

@section('content')

    @php
        $persentasePublik = $totalLaporan > 0 ? round(($laporanPublik / $totalLaporan) * 100) : 0;

        $persentaseStaf = $totalLaporan > 0 ? round(($laporanStaf / $totalLaporan) * 100) : 0;
    @endphp

    <main class="w-full pt-4 lg:pt-20 pb-28 lg:pb-16 min-h-[calc(100vh-100px)]">
        <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-10 pt-1 pb-4">
            <div class="flex flex-col w-full">

                {{-- Header Halaman --}}
                <section class="flex flex-col gap-6 mb-8">

                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">

                        <div class="flex flex-col gap-3">

                            <div
                                class="inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-full bg-primary-container text-on-primary-container text-[10px] font-bold uppercase tracking-wider">
                                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                                Pusat Kendali Kerusakan • Administrator
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <h1
                                    class="font-headline-lg text-headline-lg lg:font-display-lg lg:text-display-lg text-on-surface tracking-tight">
                                    Laporan Kerusakan Inventaris
                                </h1>

                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container text-xs font-bold">
                                    <span class="material-symbols-outlined text-[16px]">flag</span>
                                    {{ $totalLaporan }} Laporan Aktif
                                    ({{ $laporanBaru }} Belum Ditinjau)
                                </span>
                            </div>

                            <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
                                Pantau dan kelola seluruh laporan kerusakan barang inventaris unit kerja.
                            </p>
                        </div>

                    </div>

                    {{-- Pencarian dan Filter --}}
                    <form action="{{ route('admin.laporan-kerusakan') }}" method="GET"
                        class="bg-surface-container-lowest p-4 lg:p-5 rounded-3xl shadow-sm flex flex-col gap-3">

                        <div class="flex flex-col lg:flex-row lg:items-center gap-3">

                            <div class="relative flex-1 min-w-0">
                                <span
                                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[22px]">
                                    search
                                </span>

                                <input type="text" name="q" value="{{ request('q') }}"
                                    placeholder="Cari nama barang, kode inventaris, pelapor, atau deskripsi..."
                                    class="w-full pl-12 pr-4 py-3 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant text-sm rounded-full outline-none ring-2 ring-transparent focus:bg-surface focus:ring-secondary/30 transition-all">
                            </div>

                            <div class="flex flex-col sm:flex-row gap-2">

                                <select name="sumber"
                                    class="px-4 py-3 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30">
                                    <option value="">Semua Sumber</option>
                                    <option value="publik" @selected(request('sumber') === 'publik')>
                                        Publik (QR)
                                    </option>
                                    <option value="staf" @selected(request('sumber') === 'staf')>
                                        Staf Internal
                                    </option>
                                </select>

                                <select name="status"
                                    class="px-4 py-3 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30">
                                    <option value="">Semua Status</option>
                                    @foreach ($statuses as $statusOption)
                                        <option value="{{ $statusOption }}" @selected($statusFilter === $statusOption)>
                                            {{ $statusOption }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2 justify-between">

                            <select name="unit_kerja_id"
                                class="w-full sm:max-w-xs px-4 py-2.5 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30">
                                <option value="">Semua Unit Kerja</option>

                                @foreach ($unitKerjas as $unit)
                                    <option value="{{ $unit->id }}" @selected((string) request('unit_kerja_id') === (string) $unit->id)>
                                        {{ $unit->nama }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="flex gap-2">
                                <a href="{{ route('admin.laporan-kerusakan') }}"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant text-xs font-bold transition-all">
                                    <span class="material-symbols-outlined text-[17px]">restart_alt</span>
                                    Reset
                                </a>

                                <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary/90 text-on-primary text-xs font-bold shadow-sm transition-all">
                                    <span class="material-symbols-outlined text-[17px]">filter_list</span>
                                    Terapkan Filter
                                </button>
                            </div>
                        </div>

                    </form>
                </section>

                {{-- Workspace --}}
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">

                    {{-- Daftar Laporan --}}
                    <section class="xl:col-span-8 flex flex-col gap-5">

                        {{-- Banner --}}
                        <div class="bg-surface-container-low p-4 sm:p-5 rounded-3xl flex items-center gap-3.5">

                            <div
                                class="w-11 h-11 rounded-2xl bg-primary text-on-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">sensors</span>
                            </div>

                            <div class="flex flex-col min-w-0">
                                <span class="font-bold text-sm text-on-surface">
                                    Pusat Laporan Kerusakan
                                </span>
                                <span class="text-xs text-on-surface-variant">
                                    Laporan kerusakan dari staf dan publik melalui kode QR tercatat di sistem inventaris.
                                </span>
                            </div>
                        </div>

                        {{-- Flash Message --}}
                        @if (session('success'))
                            <div class="p-4 rounded-2xl bg-tertiary-container text-on-tertiary-container text-sm">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="p-4 rounded-2xl bg-error-container text-on-error-container text-sm">
                                {{ session('error') }}
                            </div>
                        @endif

                        {{-- Kartu Laporan --}}
                        @forelse ($laporans as $laporan)
                            @php
                                $statusNormalized = $laporan->normalized_status;
                                $isBaru = $statusNormalized === \App\Models\LaporanKerusakan::STATUS_BARU;
                                $barang = $laporan->barang;
                                $waktu = $laporan->waktu_lapor;
                            @endphp

                            <article
                                class="relative bg-surface-container-lowest p-4 sm:p-6 lg:p-7 rounded-3xl shadow-sm hover:shadow-md transition-all duration-300 flex flex-col gap-5">

                                {{-- Nomor dan Status --}}
                                <div class="flex flex-wrap items-center justify-between gap-3">

                                    <div class="flex flex-wrap items-center gap-2.5">

                                        <span class="w-3 h-3 rounded-full {{ $isBaru ? 'bg-error' : 'bg-secondary' }}"></span>

                                        <span class="font-mono text-sm font-bold text-on-surface tracking-tight">
                                            REP-{{ $waktu?->format('Y') ?? now()->format('Y') }}-{{ str_pad($laporan->id, 3, '0', STR_PAD_LEFT) }}
                                        </span>

                                        <span
                                            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide {{ $laporan->statusBadgeClass() }}">
                                            {{ $statusNormalized }}
                                        </span>

                                    </div>

                                    <div class="flex items-center gap-1.5 text-on-surface-variant text-xs">
                                        <span class="material-symbols-outlined text-[16px]">schedule</span>
                                        {{ $waktu?->format('d M Y, H:i') ?? '-' }}
                                    </div>

                                </div>

                                {{-- Informasi Barang --}}
                                <div
                                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-2xl bg-surface-container-low">

                                    <div class="flex items-center gap-3.5 min-w-0">

                                        @if ($barang?->foto_url)
                                            <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama }}"
                                                class="w-14 h-14 rounded-2xl object-cover shrink-0">
                                        @else
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                                                <span class="material-symbols-outlined text-3xl">inventory_2</span>
                                            </div>
                                        @endif

                                        <div class="flex flex-col min-w-0">

                                            <span class="font-bold text-sm text-on-surface truncate">
                                                {{ $barang?->nama ?? 'Barang tidak tersedia' }}
                                            </span>

                                            <div class="flex flex-wrap items-center gap-2 mt-1">

                                                <span class="font-mono text-primary text-xs font-semibold">
                                                    {{ $barang?->kode_inventaris ?? '-' }}
                                                </span>

                                                <span class="text-on-surface-variant text-xs">•</span>

                                                <span class="text-xs text-on-surface-variant">
                                                    {{ $barang?->lokasi_penempatan ?? 'Lokasi belum tersedia' }}
                                                </span>

                                            </div>

                                            <span class="mt-1 text-[11px] text-on-surface-variant">
                                                {{ $barang?->unitKerja?->nama ?? 'Unit kerja tidak tersedia' }}
                                            </span>

                                        </div>
                                    </div>

                                    {{-- Sumber Laporan --}}
                                    @if ($laporan->user_id)
                                        <div
                                            class="self-start sm:self-auto inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-secondary-container text-on-secondary-container text-xs font-bold shrink-0">
                                            <span class="material-symbols-outlined text-[18px]">badge</span>
                                            <span>Staf: {{ $laporan->nama_pelapor }}</span>
                                        </div>
                                    @else
                                        <div
                                            class="self-start sm:self-auto inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-primary-container text-on-primary-container text-xs font-bold shrink-0">
                                            <span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
                                            <span>Pengunjung Publik (Scan QR)</span>
                                        </div>
                                    @endif

                                </div>

                                {{-- Deskripsi --}}
                                <div class="flex flex-col gap-1.5">

                                    <span class="text-[10px] uppercase tracking-wider text-on-surface-variant font-bold">
                                        Deskripsi Masalah:
                                    </span>

                                    <div
                                        class="p-4 rounded-2xl bg-surface-container-low text-on-surface text-sm leading-relaxed shadow-sm">
                                        {{ $laporan->deskripsi }}
                                    </div>

                                </div>

                                {{-- Informasi dan Aksi --}}
                                <div class="flex flex-wrap items-center justify-between gap-3 pt-2">

                                    <div class="flex items-center gap-2 text-on-surface-variant text-xs">
                                        <span class="material-symbols-outlined text-[18px] text-primary">
                                            {{ $laporan->user_id ? 'verified_user' : 'qr_code_scanner' }}
                                        </span>

                                        <span>
                                            {{ $laporan->user_id ? 'Pelaporan melalui akun staf' : 'Pelaporan publik melalui QR' }}
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">

                                        <a href="{{ route('admin.laporan-kerusakan.show', $laporan) }}"
                                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-secondary hover:brightness-105 text-on-secondary text-xs font-bold transition-all">
                                            <span>Detail & Tindak Lanjut</span>
                                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                        </a>

                                        @if ($barang)
                                            <a href="{{ route('admin.barang.edit', $barang) }}"
                                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant text-xs font-bold transition-all">
                                                <span class="material-symbols-outlined text-[16px]">devices</span>
                                                Edit Barang
                                            </a>
                                        @endif

                                    </div>
                                </div>

                            </article>

                        @empty

                            <div class="bg-surface-container-lowest rounded-3xl p-10 sm:p-14 text-center shadow-sm">

                                <div
                                    class="w-16 h-16 mx-auto rounded-2xl bg-primary-container text-on-primary-container flex items-center justify-center">
                                    <span class="material-symbols-outlined text-4xl">inbox</span>
                                </div>

                                <h3 class="mt-5 font-bold text-on-surface">
                                    Belum Ada Laporan Kerusakan
                                </h3>

                                <p class="mt-2 text-sm text-on-surface-variant">
                                    Laporan kerusakan yang masuk akan ditampilkan di halaman ini.
                                </p>

                            </div>
                        @endforelse

                        {{-- Pagination --}}
                        <div class="mt-2">
                            {{ $laporans->links() }}
                        </div>

                    </section>

                    {{-- Sidebar --}}
                    <aside class="xl:col-span-4 flex flex-col gap-6">

                        {{-- Statistik Sumber Laporan --}}
                        <div class="bg-surface-container-lowest p-6 rounded-3xl shadow-sm flex flex-col gap-6">

                            <div class="flex items-center justify-between">

                                <div class="flex items-center gap-2.5">

                                    <div
                                        class="w-9 h-9 rounded-2xl bg-primary-container flex items-center justify-center text-on-primary-container">
                                        <span class="material-symbols-outlined text-[20px]">pie_chart</span>
                                    </div>

                                    <h2 class="font-bold text-sm text-on-surface">
                                        Sumber Pelaporan
                                    </h2>

                                </div>

                                <span class="text-on-surface-variant text-[10px]">
                                    Keseluruhan
                                </span>

                            </div>

                            {{-- Rasio --}}
                            <div class="flex flex-col gap-2">

                                <div class="w-full h-3.5 rounded-full bg-surface-container flex overflow-hidden p-0.5">

                                    <div class="h-full bg-primary rounded-l-full transition-all duration-700"
                                        style="width: {{ $persentasePublik }}%">
                                    </div>

                                    <div class="h-full bg-secondary rounded-r-full transition-all duration-700"
                                        style="width: {{ $persentaseStaf }}%">
                                    </div>

                                </div>

                                <div class="flex flex-wrap justify-between gap-2 text-[10px]">

                                    <span class="flex items-center gap-1.5 font-bold text-primary">
                                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                                        {{ $persentasePublik }}% Publik QR
                                    </span>

                                    <span class="flex items-center gap-1.5 font-bold text-secondary">
                                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                                        {{ $persentaseStaf }}% Staf
                                    </span>

                                </div>
                            </div>

                            {{-- Jumlah Tiket --}}
                            <div class="grid grid-cols-2 gap-3">

                                <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-1">
                                    <span class="text-xs text-on-surface-variant">Laporan Publik</span>

                                    <span class="text-2xl font-bold text-on-surface">
                                        {{ $laporanPublik }}
                                    </span>

                                    <span class="text-[10px] text-primary font-semibold">
                                        Via Stiker QR
                                    </span>
                                </div>

                                <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-1">
                                    <span class="text-xs text-on-surface-variant">Laporan Staf</span>

                                    <span class="text-2xl font-bold text-on-surface">
                                        {{ $laporanStaf }}
                                    </span>

                                    <span class="text-[10px] text-secondary font-semibold">
                                        Akun Internal
                                    </span>
                                </div>

                            </div>

                        </div>

                        {{-- Catatan Kebijakan PRD --}}
                        <div class="bg-surface-container-low p-6 rounded-3xl shadow-sm flex flex-col gap-4">

                            <div class="flex items-center gap-3 text-primary">

                                <span class="material-symbols-outlined text-[24px]">architecture</span>

                                <span class="font-bold text-sm text-on-surface">
                                    Catatan Kebijakan PRD
                                </span>

                            </div>

                            <div
                                class="p-4 rounded-2xl bg-surface-container-lowest text-on-surface text-sm leading-relaxed">
                                <p class="font-semibold mb-1">
                                    Filosofi Zero-Friction:
                                </p>

                                Laporan kerusakan hanya berisi
                                <span class="font-bold text-primary">deskripsi bebas satu kolom</span>
                                tanpa klasifikasi teknis atau alur pelaporan yang membebani pelapor.

                            </div>

                            <ul class="flex flex-col gap-3 text-xs text-on-surface-variant">

                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">check</span>
                                    <span>Publik dapat melapor tanpa harus login atau registrasi akun.</span>
                                </li>

                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">check</span>
                                    <span>Admin bertindak sebagai penilai utama laporan kerusakan.</span>
                                </li>

                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">check</span>
                                    <span>Setiap laporan terhubung dengan kode inventaris barang.</span>
                                </li>

                            </ul>

                        </div>

                        {{-- Tindakan Cepat --}}
                        <div class="bg-surface-container-lowest p-6 rounded-3xl shadow-sm flex flex-col gap-4">

                            <span class="font-bold text-sm text-on-surface">
                                Tindakan Cepat Unit
                            </span>

                            <div class="flex flex-col gap-2">

                                <button type="button" onclick="window.print()"
                                    class="w-full flex items-center justify-between p-3.5 rounded-2xl bg-surface-container-low hover:bg-surface-container text-xs font-semibold text-on-surface transition-all text-left">

                                    <span class="flex items-center gap-2.5">
                                        <span class="material-symbols-outlined text-[20px] text-primary">print</span>
                                        Cetak Lembar Laporan
                                    </span>

                                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>

                                </button>

                            </div>

                        </div>

                    </aside>

                </div>

            </div>
    </main>

@endsection
