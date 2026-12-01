
<header class="relative z-50 h-24 flex items-center justify-between px-6 lg:px-10">

    <!-- Logo Inventra -->
    <div class="flex items-center gap-3 bg-surface-container-lowest/90 backdrop-blur-md px-5 py-2.5 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)]">
        <span class="font-headline-sm text-headline-sm font-bold tracking-tight text-on-surface">
            Inventra.
        </span>
    </div>

    <!-- Navigasi Admin -->
    <nav class="fixed top-6 left-1/2 -translate-x-1/2 z-50 flex items-center gap-2 bg-surface-container-lowest/80 backdrop-blur-md p-2 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)]">

        <!-- Dashboard -->
        <a
            href="{{ url('/admin/dashboard') }}"
            aria-label="Dashboard"
            title="Dashboard"
            @class([
                'w-12 h-12 rounded-full flex items-center justify-center transition-all',
                'bg-secondary text-on-secondary shadow-md' => request()->is('admin/dashboard'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->is('admin/dashboard'),
            ])
            @if(request()->is('admin/dashboard')) aria-current="page" @endif
        >
            <span class="material-symbols-outlined text-[22px]">grid_view</span>
        </a>

        <!-- Katalog Inventaris -->
        <a
            href="{{ url('/admin/katalog') }}"
            aria-label="Katalog Inventaris"
            title="Katalog Inventaris"
            @class([
                'w-12 h-12 rounded-full flex items-center justify-center transition-all',
                'bg-secondary text-on-secondary shadow-md' => request()->is('admin/katalog'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->is('admin/katalog'),
            ])
            @if(request()->is('admin/katalog')) aria-current="page" @endif
        >
            <span class="material-symbols-outlined text-[22px]">inventory_2</span>
        </a>

        <!-- Kategori -->
        <a
            href="{{ route('admin.kategori.index') }}"
            aria-label="Kategori"
            title="Kategori"
            @class([
                'w-12 h-12 rounded-full flex items-center justify-center transition-all',
                'bg-secondary text-on-secondary shadow-md' => request()->is('admin/kategori*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->is('admin/kategori*'),
            ])
            @if(request()->is('admin/kategori*')) aria-current="page" @endif
        >
            <span class="material-symbols-outlined text-[22px]">label</span>
        </a>

        <!-- Unit Kerja -->
        <a
            href="{{ route('admin.unit-kerja.index') }}"
            aria-label="Unit Kerja"
            title="Unit Kerja"
            @class([
                'w-12 h-12 rounded-full flex items-center justify-center transition-all',
                'bg-secondary text-on-secondary shadow-md' => request()->is('admin/unit-kerja*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->is('admin/unit-kerja*'),
            ])
            @if(request()->is('admin/unit-kerja*')) aria-current="page" @endif
        >
            <span class="material-symbols-outlined text-[22px]">business</span>
        </a>

        <!-- Kelola Staf -->
        <a
            href="{{ route('admin.staf.index') }}"
            aria-label="Kelola Staf"
            title="Kelola Staf"
            @class([
                'w-12 h-12 rounded-full flex items-center justify-center transition-all',
                'bg-secondary text-on-secondary shadow-md' => request()->is('admin/staf*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->is('admin/staf*'),
            ])
            @if(request()->is('admin/staf*')) aria-current="page" @endif
        >
            <span class="material-symbols-outlined text-[22px]">group</span>
        </a>

        <!-- Laporan Penemuan -->
        <a
            href="{{ route('admin.laporan-penemuan') }}"
            aria-label="Laporan Penemuan"
            title="Laporan Penemuan"
            @class([
                'w-12 h-12 rounded-full flex items-center justify-center transition-all',
                'bg-secondary text-on-secondary shadow-md' => request()->is('admin/laporan-penemuan*'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->is('admin/laporan-penemuan*'),
            ])
            @if(request()->is('admin/laporan-penemuan*')) aria-current="page" @endif
        >
            <span class="material-symbols-outlined text-[22px]">assignment_turned_in</span>
        </a>

        <!-- Laporan Kerusakan -->
        <a
            href="{{ url('/admin/laporan-kerusakan') }}"
            aria-label="Laporan Kerusakan"
            title="Laporan Kerusakan"
            @class([
                'w-12 h-12 rounded-full flex items-center justify-center transition-all',
                'bg-secondary text-on-secondary shadow-md' => request()->is('admin/laporan-kerusakan'),
                'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' => !request()->is('admin/laporan-kerusakan'),
            ])
            @if(request()->is('admin/laporan-kerusakan')) aria-current="page" @endif
        >
            <span class="material-symbols-outlined text-[22px]">report_problem</span>
        </a>

    </nav>

    <!-- Notifikasi dan Profil Admin -->
    <div class="flex items-center gap-3">

        <!-- Notifikasi -->
        <button
            type="button"
            aria-label="Notifikasi Kerusakan"
            class="relative w-12 h-12 rounded-full bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)] flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-all"
        >
            <span class="material-symbols-outlined text-[22px]">notifications</span>

            <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-error rounded-full ring-2 ring-surface-container-lowest"></span>
        </button>

        <!-- Profil Admin -->
       <!-- Profil Dropdown -->
@auth
    <details class="relative group">
<summary
    style="width: 160px; height: 52px; min-width: 160px; max-width: 160px; box-sizing: border-box;"
    class="list-none cursor-pointer flex items-center gap-3 shrink-0 bg-surface-container-lowest/90 backdrop-blur-md pl-2 pr-4 py-2 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)] hover:bg-surface-container-high transition-all [&::-webkit-details-marker]:hidden"
>
           @if (auth()->user()->foto)
    <img
        alt="Profile"
        class="w-8 h-8 rounded-full object-cover"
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

        <!-- Dropdown Menu -->
<div class="absolute right-0 top-full w-full pt-0 z-[60]">
    <div class="flex flex-col gap-0">

        <!-- Edit Profil -->
        <a
            href="{{ route('admin.profil.edit') }}"
            class="flex items-center gap-3 w-full bg-surface-container-lowest/95 backdrop-blur-md px-4 py-3 rounded-full text-on-surface hover:bg-surface-container-high transition-colors"
        >
            <span class="material-symbols-outlined text-[20px]">
                edit
            </span>

            <span class="font-label-md text-label-md font-medium">
                Edit Profil
            </span>
        </a>

        <!-- Sign Out -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button
                type="submit"
                class="flex items-center gap-3 w-full bg-surface-container-lowest/95 backdrop-blur-md px-4 py-3 rounded-full text-error hover:bg-error/10 transition-colors"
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
