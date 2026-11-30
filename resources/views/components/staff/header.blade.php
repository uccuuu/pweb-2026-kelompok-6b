
<header class="sticky top-0 z-50 px-4 pt-5">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 rounded-full border border-white/70 bg-white/75 px-5 py-3 shadow-lg shadow-slate-800/5 backdrop-blur-xl">

        {{-- Logo dan identitas --}}
        <div class="flex shrink-0 items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-primary-container text-primary">
                <span class="material-symbols-outlined text-2xl">inventory_2</span>
            </div>

            <div class="hidden sm:block">
                <h1 class="text-lg font-extrabold tracking-tight text-on-surface">
                    Inventra<span class="text-primary">.</span>
                </h1>
                <p class="text-[10px] font-semibold tracking-wide text-on-surface-variant">
                    INVENTORY MANAGEMENT SYSTEM
                </p>
            </div>

            <span class="rounded-full bg-primary-container px-3 py-1 text-xs font-bold text-on-primary-container">
                Staf
            </span>
        </div>

        {{-- Navigasi --}}
        <nav class="hidden items-center gap-2 md:flex">
            <a
                href="#"
                class="rounded-full px-4 py-2.5 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container"
            >
                Barang Saya
            </a>

            <a
                href="{{ route('staf.scan-qr') }}"
                class="flex items-center gap-2 rounded-full bg-primary px-5 py-2.5 text-sm font-bold text-on-primary shadow-sm transition hover:opacity-90"
            >
                <span class="material-symbols-outlined text-lg">qr_code_scanner</span>
                Scan QR Code
            </a>
        </nav>

        {{-- Profil dan logout --}}
        <div class="flex shrink-0 items-center gap-3">
            <div class="hidden text-right sm:block">
                <p class="text-sm font-bold text-on-surface">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs text-on-surface-variant">
                    {{ auth()->user()->jabatan ?? 'Staf' }}
                </p>
            </div>

            <div class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-surface-container-high">
                @if (auth()->user()->foto)
                    <img
                        src="{{ asset('storage/' . auth()->user()->foto) }}"
                        alt="Foto profil {{ auth()->user()->name }}"
                        class="h-full w-full object-cover"
                    >
                @else
                    <span class="material-symbols-outlined text-on-surface-variant">
                        person
                    </span>
                @endif
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="flex h-9 w-9 items-center justify-center rounded-full text-on-surface-variant transition hover:bg-error-container hover:text-error"
                    title="Keluar"
                    aria-label="Keluar"
                >
                    <span class="material-symbols-outlined text-xl">logout</span>
                </button>
            </form>
        </div>

    </div>
</header>
