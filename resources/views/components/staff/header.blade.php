
<header class="pointer-events-none fixed left-0 right-0 top-0 z-50 px-6 pt-6">
    <div class="pointer-events-auto mx-auto flex h-20 max-w-7xl items-center justify-between gap-4">

        {{-- Logo --}}
        <a
            href="{{ route('staf.barang-saya') }}"
            class="flex shrink-0 items-center gap-3 rounded-full bg-white/90 px-5 py-3 shadow-[0_12px_32px_-4px_rgba(23,34,34,0.05)] backdrop-blur-xl"
        >
            <span class="text-xl font-bold tracking-tight text-[#151C27]">
                Inventra<span class="text-[#006A68]">.</span>
            </span>

            <span class="rounded-full bg-[#006A68] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white">
                Staf
            </span>
        </a>

        {{-- Navigasi --}}
        <nav class="hidden items-center gap-2 rounded-full bg-white/80 p-1.5 shadow-[0_12px_32px_-4px_rgba(23,34,34,0.05)] backdrop-blur-xl md:flex">
            <a
                href="{{ route('staf.barang-saya') }}"
                class="rounded-full px-5 py-2.5 text-sm font-semibold text-[#474835] transition-all hover:bg-[#E7EEFE] hover:text-[#151C27]"
            >
                Barang Saya
            </a>

            <a
                href="{{ route('staf.scan-qr') }}"
                class="flex items-center gap-2 rounded-full bg-[#006A68] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:opacity-90"
            >
                <span class="material-symbols-outlined text-lg">qr_code_scanner</span>
                Scan QR Code
            </a>
        </nav>

        {{-- Profil pengguna --}}
        <details class="group relative shrink-0">
            <summary class="flex cursor-pointer list-none items-center gap-3 rounded-full bg-white/90 py-1.5 pl-2 pr-4 shadow-[0_12px_32px_-4px_rgba(23,34,34,0.05)] backdrop-blur-xl transition-colors hover:bg-white">

                <div class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-full bg-[#5C6300] text-white">
                    @if (auth()->user()->foto)
                        <img
                            src="{{ asset('storage/' . auth()->user()->foto) }}"
                            alt="Foto profil"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <span class="material-symbols-outlined text-lg">person</span>
                    @endif
                </div>

                <div class="hidden flex-col text-left leading-tight sm:flex">
                    <span class="text-sm font-bold text-[#151C27]">
                        {{ auth()->user()->name ?? 'Pengguna' }}
                    </span>
                    <span class="text-[10px] text-[#474835]">
                        {{ auth()->user()->jabatan ?? 'Staf Administrasi' }}
                    </span>
                </div>

                <span class="material-symbols-outlined text-xl text-[#474835] transition-transform group-open:rotate-180">
                    keyboard_arrow_down
                </span>
            </summary>

            <div class="absolute right-0 mt-3 w-48 rounded-2xl border border-white/70 bg-white/95 p-2 shadow-xl backdrop-blur-xl">
                <div class="border-b border-[#E7EEFE] px-3 py-2 sm:hidden">
                    <p class="text-sm font-bold text-[#151C27]">
                        {{ auth()->user()->name ?? 'Pengguna' }}
                    </p>
                    <p class="text-xs text-[#474835]">
                        {{ auth()->user()->jabatan ?? 'Staf Administrasi' }}
                    </p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-[#A66D6D] transition hover:bg-[#FCECEC]"
                    >
                        <span class="material-symbols-outlined text-lg">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </details>
    </div>
</header>
