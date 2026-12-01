@extends('layouts.staff')

@section('title', 'Notifikasi - Inventra')

@section('content')
<main class="w-full pt-4 lg:pt-8 pb-28 lg:pb-16 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-10 py-4 sm:py-6">

        {{-- Header --}}
        <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="font-headline-lg text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                    Notifikasi Laporan
                </h1>
                <p class="text-sm text-on-surface-variant mt-1">
                    Pemberitahuan laporan penemuan dan kerusakan barang yang ditujukan kepada akun Anda ({{ $unreadCount }} belum dibaca).
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($unreadCount > 0)
                    <form action="{{ route('staf.notifikasi.read-all') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="px-5 py-2.5 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed text-xs font-bold shadow-sm transition-all cursor-pointer">
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif

                <a href="{{ route('staf.laporan-penemuan') }}"
                    class="px-4 py-2.5 rounded-full bg-surface-container-lowest hover:bg-surface-container-high text-on-surface text-xs font-bold shadow-sm transition-all">
                    Laporan Penemuan
                </a>

                <a href="{{ route('staf.laporan-kerusakan') }}"
                    class="px-4 py-2.5 rounded-full bg-surface-container-lowest hover:bg-surface-container-high text-on-surface text-xs font-bold shadow-sm transition-all">
                    Laporan Kerusakan
                </a>
            </div>
        </section>

        {{-- Flash Message --}}
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 shadow-sm">
                <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Daftar Notifikasi --}}
        <section class="bg-surface-container-lowest rounded-3xl p-4 sm:p-6 lg:p-8 shadow-[0_16px_36px_-6px_rgba(23,34,34,0.04)] flex flex-col gap-4">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $isUnread = $notification->read_at === null;
                    $isKerusakan = ($data['jenis_laporan'] ?? null) === 'kerusakan'
                        || $notification->type === \App\Notifications\LaporanKerusakanNotification::class;
                    $laporanId = $data['laporan_id'] ?? null;
                    $detailUrl = $laporanId
                        ? ($isKerusakan ? route('staf.laporan-kerusakan.show', $laporanId) : route('staf.laporan-penemuan.show', $laporanId))
                        : null;
                @endphp

                <article class="rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $isUnread ? 'bg-secondary-container/20 border border-secondary/20' : 'bg-surface-bright' }}">
                    <div class="flex flex-col gap-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $isKerusakan ? 'bg-error-container text-on-error-container' : 'bg-primary-container text-on-primary-container' }}">
                                {{ $isKerusakan ? 'Laporan Kerusakan' : 'Laporan Penemuan' }}
                            </span>
                            <span class="font-mono text-xs font-bold bg-surface-container px-2.5 py-0.5 rounded-full text-on-surface">
                                {{ $data['kode_inventaris'] ?? '-' }}
                            </span>

                            @if ($isUnread)
                                <span class="text-[11px] font-bold bg-secondary text-on-secondary px-2.5 py-0.5 rounded-full">
                                    Belum dibaca
                                </span>
                            @else
                                <span class="text-[11px] font-semibold bg-surface-container text-on-surface-variant px-2.5 py-0.5 rounded-full">
                                    Sudah dibaca
                                </span>
                            @endif
                        </div>

                        <h2 class="text-base font-bold text-on-surface break-words">
                            {{ $data['nama_barang'] ?? 'Barang' }}
                        </h2>

                        @if ($isKerusakan)
                            <p class="text-sm text-on-surface-variant break-words">
                                Dilaporkan oleh <strong class="text-on-surface">{{ $data['nama_pelapor'] ?? 'Pelapor Publik' }}</strong>
                                — "{{ \Illuminate\Support\Str::limit($data['deskripsi'] ?? '', 120) }}"
                            </p>
                        @else
                            <p class="text-sm text-on-surface-variant break-words">
                                Ditemukan oleh <strong class="text-on-surface">{{ $data['nama_penemu'] ?? '-' }}</strong>
                                di <strong class="text-on-surface">{{ $data['lokasi_penemuan'] ?? '-' }}</strong>
                            </p>
                            @if (!empty($data['keterangan']))
                                <p class="text-xs text-on-surface-variant break-words">
                                    "{{ $data['keterangan'] }}"
                                </p>
                            @endif
                        @endif

                        <span class="text-[11px] text-on-surface-variant">
                            {{ $notification->created_at?->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if ($detailUrl)
                            <a href="{{ $detailUrl }}"
                                class="px-4 py-2 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold transition-all">
                                Buka Detail
                            </a>
                        @endif

                        @if ($isUnread)
                            <form action="{{ route('staf.notifikasi.read', $notification->id) }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit"
                                    class="px-4 py-2 rounded-full bg-secondary text-on-secondary text-xs font-bold hover:brightness-95 transition-all cursor-pointer">
                                    Tandai dibaca
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl bg-surface-bright p-10 text-center">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant">notifications_off</span>
                    <p class="font-label-lg text-base font-bold text-on-surface mt-2">
                        Belum ada notifikasi
                    </p>
                    <p class="text-sm text-on-surface-variant mt-1">
                        Notifikasi akan muncul saat ada laporan baru untuk barang Anda.
                    </p>
                </div>
            @endforelse

            @if ($notifications->hasPages())
                <div class="pt-4 border-t border-outline-variant/20">
                    {{ $notifications->links() }}
                </div>
            @endif
        </section>

    </div>
</main>
@endsection
