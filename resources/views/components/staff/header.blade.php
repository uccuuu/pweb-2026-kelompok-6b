<header class="relative z-50 h-24 flex items-center justify-between px-6 lg:px-10">

    {{-- Logo Inventra --}}
    <div class="flex items-center gap-3 bg-surface-container-lowest/90 backdrop-blur-md px-5 py-2.5 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)]">
        <span class="font-headline-sm text-headline-sm font-bold tracking-tight text-on-surface">
            Inventra.
        </span>
    </div>

    {{-- Navigasi Admin --}}
    {{-- Navigasi Staf --}}
<nav class="flex items-center gap-2 bg-surface-container-lowest/80 backdrop-blur-md p-2 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)]">

    {{-- Dashboard --}}
    <a
        href="{{ route('staf.dashboard') }}"
        aria-label="Dashboard"
        title="Dashboard"
        @class([
            'flex items-center gap-2 px-4 h-12 rounded-full transition-all',
            'bg-secondary text-on-secondary shadow-md' => request()->routeIs('staf.dashboard'),
            'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->routeIs('staf.dashboard'),
        ])
        @if(request()->routeIs('staf.dashboard')) aria-current="page" @endif
    >
        <span class="material-symbols-outlined text-[22px]">
            grid_view
        </span>

        <span class="font-label-md text-label-md font-medium">
            Dashboard
        </span>
    </a>

    {{-- Scan QR Code --}}
    <a
        href="{{ route('staf.scan-qr') }}"
        aria-label="Scan QR Code"
        title="Scan QR Code"
        @class([
            'flex items-center gap-2 px-4 h-12 rounded-full transition-all',
            'bg-secondary text-on-secondary shadow-md' => request()->routeIs('staf.scan-qr'),
            'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->routeIs('staf.scan-qr'),
        ])
        @if(request()->routeIs('staf.scan-qr')) aria-current="page" @endif
    >
        <span class="material-symbols-outlined text-[22px]">
            qr_code_scanner
        </span>

        <span class="font-label-md text-label-md font-medium">
            Scan QR Code
        </span>
    </a>

    {{-- Barang Saya --}}
    <a
        href="{{ route('staf.barang-saya') }}"
        aria-label="Barang Saya"
        title="Barang Saya"
        @class([
            'flex items-center gap-2 px-4 h-12 rounded-full transition-all',
            'bg-secondary text-on-secondary shadow-md' => request()->routeIs('staf.barang-saya'),
            'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->routeIs('staf.barang-saya'),
        ])
        @if(request()->routeIs('staf.barang-saya')) aria-current="page" @endif
    >
        <span class="material-symbols-outlined text-[22px]">
            inventory_2
        </span>

        <span class="font-label-md text-label-md font-medium">
            Barang Saya
        </span>
    </a>

    {{-- Daftar Inventaris (Read-Only) --}}
    <a
        href="{{ route('staf.inventaris.index') }}"
        aria-label="Daftar Inventaris"
        title="Daftar Inventaris"
        @class([
            'flex items-center gap-2 px-4 h-12 rounded-full transition-all',
            'bg-secondary text-on-secondary shadow-md' => request()->routeIs('staf.inventaris.index'),
            'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->routeIs('staf.inventaris.index'),
        ])
        @if(request()->routeIs('staf.inventaris.index')) aria-current="page" @endif
    >
        <span class="material-symbols-outlined text-[22px]">
            list_alt
        </span>

        <span class="font-label-md text-label-md font-medium">
            Inventaris
        </span>
    </a>

    {{-- Laporan Penemuan --}}
    <a
        href="{{ route('staf.laporan-penemuan') }}"
        aria-label="Laporan Penemuan"
        title="Laporan Penemuan"
        @class([
            'flex items-center gap-2 px-4 h-12 rounded-full transition-all',
            'bg-secondary text-on-secondary shadow-md' => request()->routeIs('staf.laporan-penemuan'),
            'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->routeIs('staf.laporan-penemuan'),
        ])
        @if(request()->routeIs('staf.laporan-penemuan')) aria-current="page" @endif
    >
        <span class="material-symbols-outlined text-[22px]">
            assignment_turned_in
        </span>

        <span class="font-label-md text-label-md font-medium">
            Laporan Penemuan
        </span>
    </a>

</nav>

    {{-- Notifikasi dan Profil Staf --}}
    <div class="flex items-center gap-3">

        @auth
            @php
                $unreadCount = auth()->user()->unreadNotifications()->count();
                $recentNotifications = auth()->user()->notifications()->latest()->take(5)->get();
            @endphp

            {{-- Notifikasi Dropdown --}}
            <details class="relative group">
                <summary
                    aria-label="Notifikasi Laporan Penemuan"
                    class="list-none cursor-pointer relative w-12 h-12 rounded-full bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)] flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-all [&::-webkit-details-marker]:hidden"
                >
                    <span class="material-symbols-outlined text-[22px]">
                        notifications
                    </span>

                    @if ($unreadCount > 0)
                        <span
                            data-unread-badge
                            class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-error text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-surface-container-lowest"
                        >
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </summary>

                <div class="absolute right-0 top-full pt-2 w-80 sm:w-96 z-[60]">
                    <div class="bg-surface-container-lowest/95 backdrop-blur-md rounded-3xl shadow-xl border border-outline-variant/20 overflow-hidden">
                        <div class="px-5 py-4 flex items-center justify-between border-b border-outline-variant/20">
                            <div>
                                <p class="font-label-md text-label-md font-bold text-on-surface">
                                    Notifikasi Penemuan
                                </p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant">
                                    {{ $unreadCount }} belum dibaca
                                </p>
                            </div>

                            @if ($unreadCount > 0)
                                <form action="{{ route('staf.notifikasi.read-all') }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="text-xs font-bold text-secondary hover:underline cursor-pointer"
                                    >
                                        Tandai semua dibaca
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="max-h-80 overflow-y-auto divide-y divide-outline-variant/15">
                            @forelse ($recentNotifications as $notif)
                                @php
                                    $data = $notif->data ?? [];
                                    $isUnread = $notif->read_at === null;
                                @endphp
                                <div class="px-5 py-3.5 {{ $isUnread ? 'bg-secondary-container/15' : '' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-on-surface truncate">
                                                {{ $data['nama_barang'] ?? 'Barang' }} ({{ $data['kode_inventaris'] ?? '-' }})
                                            </p>
                                            <p class="text-xs text-on-surface-variant mt-0.5">
                                                Ditemukan oleh <strong class="text-on-surface">{{ $data['nama_penemu'] ?? '-' }}</strong> di {{ $data['lokasi_penemuan'] ?? '-' }}
                                            </p>
                                            <p class="text-[11px] text-on-surface-variant mt-1">
                                                {{ $notif->created_at?->diffForHumans() }}
                                            </p>
                                        </div>

                                        @if ($isUnread)
                                            <form action="{{ route('staf.notifikasi.read', $notif->id) }}" method="POST" class="shrink-0">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="px-2.5 py-1 rounded-full bg-secondary/10 text-secondary text-[11px] font-bold hover:bg-secondary/20 cursor-pointer"
                                                >
                                                    Tandai dibaca
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="px-5 py-6 text-center text-xs text-on-surface-variant">
                                    Belum ada notifikasi laporan penemuan.
                                </div>
                            @endforelse
                        </div>

                        <div class="px-5 py-3 bg-surface-container-low/60 border-t border-outline-variant/20 flex items-center justify-between text-xs font-bold">
                            <a href="{{ route('staf.notifikasi.index') }}" class="text-secondary hover:underline">
                                Semua Notifikasi
                            </a>
                            <a href="{{ route('staf.laporan-penemuan') }}" class="text-on-surface-variant hover:text-on-surface">
                                Riwayat Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </details>
        @endauth

        {{-- Profil Dropdown --}}
        @auth
            <details class="relative group">

                <summary
                    style="width: 160px; height: 52px; min-width: 160px; max-width: 160px; box-sizing: border-box;"
                    class="list-none cursor-pointer flex items-center gap-3 shrink-0 bg-surface-container-lowest/90 backdrop-blur-md pl-2 pr-4 py-2 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)] hover:bg-surface-container-high transition-all [&::-webkit-details-marker]:hidden"
                >
                    @if(auth()->user()->foto)
                        <img
                            alt="Profile"
                            class="w-8 h-8 rounded-full object-cover shrink-0"
                            src="{{ asset('storage/' . auth()->user()->foto) }}"
                        >
                    @else
                        <div class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-on-surface-variant text-[20px]">
                                person
                            </span>
                        </div>
                    @endif

                    <div class="flex flex-col text-left min-w-0 flex-1 overflow-hidden">
                        <span class="font-label-md text-label-md font-bold text-on-surface leading-tight truncate">
                            {{ auth()->user()->name }}
                        </span>

                        <span class="font-label-sm text-label-sm text-on-surface-variant leading-tight truncate">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </summary>

                {{-- Dropdown Menu --}}
                <div class="absolute right-0 top-full w-full pt-2 z-[60]">
                    <div class="flex flex-col gap-2">

                        {{-- Edit Profil --}}
                        <a
                            href="{{ route('staf.profil.edit') }}"
                            class="flex items-center gap-3 w-full bg-surface-container-lowest/95 backdrop-blur-md px-4 py-3 rounded-full text-on-surface hover:bg-surface-container-high transition-colors shadow-sm"
                        >
                            <span class="material-symbols-outlined text-[20px]">
                                edit
                            </span>

                            <span class="font-label-md text-label-md font-medium">
                                Edit Profil
                            </span>
                        </a>

                        {{-- Sign Out --}}
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button
                                type="submit"
                                class="flex items-center gap-3 w-full bg-surface-container-lowest/95 backdrop-blur-md px-4 py-3 rounded-full text-error hover:bg-error/10 transition-colors shadow-sm"
                            >
                                <span class="material-symbols-outlined text-[20px]">
                                    logout
                                </span>

                                <span class="font-label-md text-label-md font-medium">
                                    Sign Out
                                </span>
                            </button>
                        </form>

                    </div>
                </div>

            </details>
        @endauth

    </div>

</header>
