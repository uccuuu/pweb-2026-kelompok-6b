@php
    $adminUnreadCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
    $adminRecentNotifications = auth()->check()
        ? auth()->user()->notifications()->latest()->take(5)->get()
        : collect();
    $isMoreActive = request()->is('admin/kategori*')
        || request()->is('admin/unit-kerja*')
        || request()->is('admin/staf*')
        || request()->is('admin/mutasi-barang*')
        || request()->is('admin/notifikasi*')
        || request()->is('admin/profil*');
@endphp

<header class="relative z-50 h-20 lg:h-24 flex items-center justify-between gap-2 px-4 sm:px-6 lg:px-6 xl:px-10 max-w-[1440px] mx-auto">

    <!-- Logo Inventra -->
    <a href="{{ route('admin.dashboard') }}"
        class="h-11 lg:h-[52px] flex items-center gap-2 bg-surface-container-lowest/90 backdrop-blur-md px-4 sm:px-5 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)] shrink-0">
        <span class="font-headline-sm text-base sm:text-lg font-bold tracking-tight text-on-surface">
            Inventra.
        </span>
    </a>

    <!-- Navigasi Desktop Admin (hanya layar >= lg) -->
    <nav aria-label="Navigasi Utama Admin"
        class="hidden lg:flex h-[52px] items-center gap-0.5 xl:gap-1 bg-surface-container-lowest/85 backdrop-blur-md p-1 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)]">

        <a href="{{ route('admin.dashboard') }}" aria-label="Dashboard" title="Dashboard"
            @class([
                'w-[62px] xl:w-[72px] h-[44px] px-1 rounded-full flex flex-col items-center justify-center gap-0.5 transition-all whitespace-nowrap shrink-0',
                'bg-secondary text-on-secondary shadow-md font-bold' => request()->is('admin/dashboard'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-medium' => !request()->is('admin/dashboard'),
            ])
            @if(request()->is('admin/dashboard')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[18px]">grid_view</span>
            <span class="text-[9px] tracking-tight leading-none">Dashboard</span>
        </a>

        <a href="{{ route('admin.katalog') }}" aria-label="Katalog Inventaris" title="Katalog Inventaris"
            @class([
                'w-[62px] xl:w-[72px] h-[44px] px-1 rounded-full flex flex-col items-center justify-center gap-0.5 transition-all whitespace-nowrap shrink-0',
                'bg-secondary text-on-secondary shadow-md font-bold' => request()->is('admin/katalog') || request()->is('admin/barang*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-medium' => !request()->is('admin/katalog') && !request()->is('admin/barang*'),
            ])
            @if(request()->is('admin/katalog') || request()->is('admin/barang*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[18px]">inventory_2</span>
            <span class="text-[9px] tracking-tight leading-none">Katalog</span>
        </a>

        <a href="{{ route('admin.kategori.index') }}" aria-label="Kategori" title="Kategori"
            @class([
                'w-[62px] xl:w-[72px] h-[44px] px-1 rounded-full flex flex-col items-center justify-center gap-0.5 transition-all whitespace-nowrap shrink-0',
                'bg-secondary text-on-secondary shadow-md font-bold' => request()->is('admin/kategori*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-medium' => !request()->is('admin/kategori*'),
            ])
            @if(request()->is('admin/kategori*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[18px]">label</span>
            <span class="text-[9px] tracking-tight leading-none">Kategori</span>
        </a>

        <a href="{{ route('admin.unit-kerja.index') }}" aria-label="Unit Kerja" title="Unit Kerja"
            @class([
                'w-[62px] xl:w-[72px] h-[44px] px-1 rounded-full flex flex-col items-center justify-center gap-0.5 transition-all whitespace-nowrap shrink-0',
                'bg-secondary text-on-secondary shadow-md font-bold' => request()->is('admin/unit-kerja*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-medium' => !request()->is('admin/unit-kerja*'),
            ])
            @if(request()->is('admin/unit-kerja*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[18px]">business</span>
            <span class="text-[9px] tracking-tight leading-none">Unit Kerja</span>
        </a>

        <a href="{{ route('admin.staf.index') }}" aria-label="Kelola Staf" title="Kelola Staf"
            @class([
                'w-[62px] xl:w-[72px] h-[44px] px-1 rounded-full flex flex-col items-center justify-center gap-0.5 transition-all whitespace-nowrap shrink-0',
                'bg-secondary text-on-secondary shadow-md font-bold' => request()->is('admin/staf*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-medium' => !request()->is('admin/staf*'),
            ])
            @if(request()->is('admin/staf*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[18px]">group</span>
            <span class="text-[9px] tracking-tight leading-none">Staf</span>
        </a>

        <a href="{{ route('admin.mutasi-barang.index') }}" aria-label="Mutasi Barang" title="Mutasi Barang"
            @class([
                'w-[62px] xl:w-[72px] h-[44px] px-1 rounded-full flex flex-col items-center justify-center gap-0.5 transition-all whitespace-nowrap shrink-0',
                'bg-secondary text-on-secondary shadow-md font-bold' => request()->is('admin/mutasi-barang*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-medium' => !request()->is('admin/mutasi-barang*'),
            ])
            @if(request()->is('admin/mutasi-barang*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[18px]">swap_horiz</span>
            <span class="text-[9px] tracking-tight leading-none">Mutasi</span>
        </a>

        <a href="{{ route('admin.laporan-penemuan') }}" aria-label="Laporan Penemuan" title="Laporan Penemuan"
            @class([
                'w-[62px] xl:w-[72px] h-[44px] px-1 rounded-full flex flex-col items-center justify-center gap-0.5 transition-all whitespace-nowrap shrink-0',
                'bg-secondary text-on-secondary shadow-md font-bold' => request()->is('admin/laporan-penemuan*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-medium' => !request()->is('admin/laporan-penemuan*'),
            ])
            @if(request()->is('admin/laporan-penemuan*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[18px]">assignment_turned_in</span>
            <span class="text-[9px] tracking-tight leading-none">Penemuan</span>
        </a>

        <a href="{{ route('admin.laporan-kerusakan') }}" aria-label="Laporan Kerusakan" title="Laporan Kerusakan"
            @class([
                'w-[62px] xl:w-[72px] h-[44px] px-1 rounded-full flex flex-col items-center justify-center gap-0.5 transition-all whitespace-nowrap shrink-0',
                'bg-secondary text-on-secondary shadow-md font-bold' => request()->is('admin/laporan-kerusakan*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-medium' => !request()->is('admin/laporan-kerusakan*'),
            ])
            @if(request()->is('admin/laporan-kerusakan*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[18px]">report_problem</span>
            <span class="text-[9px] tracking-tight leading-none">Kerusakan</span>
        </a>

    </nav>

    <!-- Notifikasi Nyata & Profil Admin -->
    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        @auth
            <!-- Notifikasi Dropdown (terhubung ke tabel notifications) -->
            <details class="relative group">
                <summary
                    aria-label="Notifikasi Laporan"
                    class="list-none cursor-pointer relative w-11 h-11 lg:w-[52px] lg:h-[52px] rounded-full bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)] flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-all [&::-webkit-details-marker]:hidden"
                >
                    <span class="material-symbols-outlined text-[22px]">notifications</span>

                    @if ($adminUnreadCount > 0)
                        <span data-admin-unread-badge
                            class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-error text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-surface-container-lowest">
                            {{ $adminUnreadCount > 99 ? '99+' : $adminUnreadCount }}
                        </span>
                    @endif
                </summary>

                <div class="absolute right-0 top-full pt-2 w-[calc(100vw-2rem)] max-w-sm z-[60]">
                    <div class="bg-surface-container-lowest/95 backdrop-blur-md rounded-3xl shadow-xl border border-outline-variant/20 overflow-hidden">
                        <div class="px-5 py-4 flex items-center justify-between border-b border-outline-variant/20">
                            <div>
                                <p class="text-xs font-bold text-on-surface">Notifikasi Laporan</p>
                                <p class="text-[11px] text-on-surface-variant">{{ $adminUnreadCount }} belum dibaca</p>
                            </div>

                            @if ($adminUnreadCount > 0)
                                <form action="{{ route('admin.notifikasi.read-all') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs font-bold text-secondary hover:underline cursor-pointer">
                                        Tandai semua
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="max-h-72 overflow-y-auto divide-y divide-outline-variant/15">
                            @forelse ($adminRecentNotifications as $notif)
                                @php
                                    $data = $notif->data ?? [];
                                    $isUnread = $notif->read_at === null;
                                    $isKerusakan = ($data['jenis_laporan'] ?? null) === 'kerusakan'
                                        || $notif->type === \App\Notifications\LaporanKerusakanNotification::class;
                                    $laporanId = $data['laporan_id'] ?? null;
                                    $detailUrl = $laporanId
                                        ? ($isKerusakan ? route('admin.laporan-kerusakan.show', $laporanId) : route('admin.laporan-penemuan.show', $laporanId))
                                        : route('admin.notifikasi.index');
                                @endphp
                                <div class="px-4 py-3 {{ $isUnread ? 'bg-secondary-container/15' : '' }}">
                                    <a href="{{ $detailUrl }}" class="block min-w-0">
                                        <p class="text-xs font-bold text-on-surface truncate">
                                            [{{ $isKerusakan ? 'Kerusakan' : 'Penemuan' }}] {{ $data['nama_barang'] ?? 'Barang' }}
                                        </p>
                                        <p class="text-xs text-on-surface-variant mt-0.5 truncate">
                                            @if ($isKerusakan)
                                                {{ $data['deskripsi'] ?? 'Laporan kerusakan baru' }}
                                            @else
                                                Ditemukan oleh {{ $data['nama_penemu'] ?? '-' }} di {{ $data['lokasi_penemuan'] ?? '-' }}
                                            @endif
                                        </p>
                                        <p class="text-[10px] text-on-surface-variant mt-1">{{ $notif->created_at?->diffForHumans() }}</p>
                                    </a>
                                </div>
                            @empty
                                <div class="px-5 py-6 text-center text-xs text-on-surface-variant">
                                    Belum ada notifikasi laporan.
                                </div>
                            @endforelse
                        </div>

                        <div class="px-5 py-3 bg-surface-container-low/60 border-t border-outline-variant/20 flex items-center justify-between text-xs font-bold">
                            <a href="{{ route('admin.notifikasi.index') }}" class="text-secondary hover:underline">
                                Semua Notifikasi
                            </a>
                            <a href="{{ route('admin.laporan-kerusakan') }}" class="text-on-surface-variant hover:text-on-surface">
                                Laporan Kerusakan
                            </a>
                        </div>
                    </div>
                </div>
            </details>

            <!-- Profil Dropdown -->
            <details class="relative group">
                <summary
                    class="list-none cursor-pointer h-11 lg:h-[52px] flex items-center gap-2.5 shrink-0 bg-surface-container-lowest/90 backdrop-blur-md p-1.5 sm:pl-2.5 sm:pr-4 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)] hover:bg-surface-container-high transition-all [&::-webkit-details-marker]:hidden"
                >
                    @if (auth()->user()->foto)
                        <img alt="Profile" class="w-8 h-8 rounded-full object-cover shrink-0"
                            src="{{ asset('storage/' . auth()->user()->foto) }}">
                    @else
                        <div class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-on-surface-variant text-[20px]">person</span>
                        </div>
                    @endif

                    <div class="hidden sm:flex flex-col text-left min-w-0 max-w-[110px]">
                        <span class="font-label-md text-xs font-bold text-on-surface leading-tight truncate">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="text-[10px] text-on-surface-variant truncate">
                            {{ auth()->user()->jabatan ?? 'Admin' }}
                        </span>
                    </div>
                </summary>

                <div class="absolute right-0 top-full pt-2 w-56 z-[60]">
                    <div class="bg-surface-container-lowest/95 backdrop-blur-md rounded-2xl shadow-lg border border-outline-variant/20 p-2 flex flex-col gap-1">
                        <div class="px-3 py-2 border-b border-outline-variant/20">
                            <p class="text-xs font-bold text-on-surface truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-on-surface-variant truncate">{{ auth()->user()->jabatan ?? 'Administrator' }}</p>
                        </div>

                        <a href="{{ route('admin.profil.edit') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-on-surface hover:bg-surface-container-high transition-all">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                            Edit Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-error hover:bg-error/10 transition-all text-left cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">logout</span>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </details>
        @endauth
    </div>
</header>

<!-- Bottom Navigation Khusus Mobile & Tablet (< lg) -->
<nav aria-label="Navigasi Mobile Admin"
    class="lg:hidden fixed bottom-0 inset-x-0 z-50 bg-surface-container-lowest/95 backdrop-blur-md border-t border-outline-variant/20 shadow-[0_-8px_24px_-6px_rgba(23,34,34,0.08)] pb-[env(safe-area-inset-bottom)]">
    <div class="grid grid-cols-5 items-center h-16 max-w-xl mx-auto px-1">
        <a href="{{ route('admin.dashboard') }}"
            @class([
                'flex flex-col items-center justify-center gap-0.5 py-1 rounded-xl transition-all',
                'text-secondary font-bold' => request()->is('admin/dashboard'),
                'text-on-surface-variant hover:text-on-surface' => !request()->is('admin/dashboard'),
            ])
            @if(request()->is('admin/dashboard')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[22px]">grid_view</span>
            <span class="text-[10px] leading-tight truncate">Beranda</span>
        </a>

        <a href="{{ route('admin.katalog') }}"
            @class([
                'flex flex-col items-center justify-center gap-0.5 py-1 rounded-xl transition-all',
                'text-secondary font-bold' => request()->is('admin/katalog') || request()->is('admin/barang*'),
                'text-on-surface-variant hover:text-on-surface' => !request()->is('admin/katalog') && !request()->is('admin/barang*'),
            ])
            @if(request()->is('admin/katalog') || request()->is('admin/barang*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[22px]">inventory_2</span>
            <span class="text-[10px] leading-tight truncate">Katalog</span>
        </a>

        <a href="{{ route('admin.laporan-penemuan') }}"
            @class([
                'flex flex-col items-center justify-center gap-0.5 py-1 rounded-xl transition-all',
                'text-secondary font-bold' => request()->is('admin/laporan-penemuan*'),
                'text-on-surface-variant hover:text-on-surface' => !request()->is('admin/laporan-penemuan*'),
            ])
            @if(request()->is('admin/laporan-penemuan*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[22px]">assignment_turned_in</span>
            <span class="text-[10px] leading-tight truncate">Penemuan</span>
        </a>

        <a href="{{ route('admin.laporan-kerusakan') }}"
            @class([
                'flex flex-col items-center justify-center gap-0.5 py-1 rounded-xl transition-all',
                'text-secondary font-bold' => request()->is('admin/laporan-kerusakan*'),
                'text-on-surface-variant hover:text-on-surface' => !request()->is('admin/laporan-kerusakan*'),
            ])
            @if(request()->is('admin/laporan-kerusakan*')) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[22px]">report_problem</span>
            <span class="text-[10px] leading-tight truncate">Kerusakan</span>
        </a>

        <details class="relative flex items-center justify-center">
            <summary
                @class([
                    'list-none cursor-pointer flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-xl transition-all [&::-webkit-details-marker]:hidden',
                    'text-secondary font-bold' => $isMoreActive,
                    'text-on-surface-variant hover:text-on-surface' => !$isMoreActive,
                ])>
                <span class="material-symbols-outlined text-[22px]">menu</span>
                <span class="text-[10px] leading-tight truncate">Lainnya</span>
            </summary>

            <div class="absolute right-2 bottom-16 w-52 bg-surface-container-lowest/98 backdrop-blur-md rounded-2xl shadow-xl border border-outline-variant/20 p-2 flex flex-col gap-1 z-[60]">
                <a href="{{ route('admin.kategori.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->is('admin/kategori*') ? 'bg-secondary-container/40 text-secondary font-bold' : 'text-on-surface hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined text-[18px]">label</span>
                    Kategori
                </a>
                <a href="{{ route('admin.unit-kerja.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->is('admin/unit-kerja*') ? 'bg-secondary-container/40 text-secondary font-bold' : 'text-on-surface hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined text-[18px]">business</span>
                    Unit Kerja
                </a>
                <a href="{{ route('admin.staf.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->is('admin/staf*') ? 'bg-secondary-container/40 text-secondary font-bold' : 'text-on-surface hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined text-[18px]">group</span>
                    Kelola Staf
                </a>
                <a href="{{ route('admin.mutasi-barang.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->is('admin/mutasi-barang*') ? 'bg-secondary-container/40 text-secondary font-bold' : 'text-on-surface hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined text-[18px]">swap_horiz</span>
                    Mutasi Barang
                </a>
                <a href="{{ route('admin.notifikasi.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->is('admin/notifikasi*') ? 'bg-secondary-container/40 text-secondary font-bold' : 'text-on-surface hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined text-[18px]">notifications</span>
                    Notifikasi
                </a>
            </div>
        </details>
    </div>
</nav>
