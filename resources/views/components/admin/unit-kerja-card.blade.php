
@props([
    'nama',
    'keterangan' => '',
    'jumlahStaf' => 0,
    'jumlahBarang' => 0,
])

<div class="group relative rounded-2xl bg-surface-bright hover:bg-surface-container-low transition-all duration-200 p-6 shadow-sm hover:shadow-md flex flex-col lg:flex-row lg:items-center justify-between gap-6">

    {{-- Informasi Unit Kerja --}}
    <div class="flex items-start gap-4">

        {{-- Icon --}}
        <div class="w-14 h-14 rounded-2xl bg-secondary-container/30 flex items-center justify-center shrink-0 mt-0.5">
            <span class="material-symbols-outlined text-[28px] text-secondary">
                business
            </span>
        </div>

        {{-- Detail --}}
        <div class="flex flex-col gap-2">

            {{-- Nama Unit --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="font-headline-sm text-headline-sm font-bold text-on-surface tracking-tight">
                    {{ $nama }}
                </span>
            </div>

            {{-- Keterangan --}}
            <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
                {{ $keterangan ?: 'Belum ada keterangan untuk unit kerja ini.' }}
            </p>

            {{-- Statistik --}}
            <div class="flex flex-wrap items-center gap-4 mt-1">
                <span class="flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[18px]">group</span>
                    {{ $jumlahStaf }} Staf
                </span>

                <span class="flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                    {{ $jumlahBarang }} Barang
                </span>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-2 shrink-0 self-end lg:self-center">

        {{-- Edit --}}
        <button
            type="button"
            class="w-10 h-10 rounded-full bg-surface-container-lowest hover:bg-surface-container-high flex items-center justify-center text-on-surface transition-all shadow-sm"
            title="Edit"
        >
            <span class="material-symbols-outlined text-[20px]">edit</span>
        </button>

        {{-- Detail Aset --}}
        <a
            href="{{ url('/admin/katalog') }}"
            class="h-10 px-4 rounded-full bg-surface-container-lowest hover:bg-surface-container-high flex items-center gap-1.5 text-on-surface font-label-md text-label-md transition-all shadow-sm"
            title="Katalog Unit Kerja"
        >
            <span class="material-symbols-outlined text-[18px]">visibility</span>
            <span>Detail Aset</span>
        </a>

        {{-- Hapus --}}
        <button
            type="button"
            class="h-10 px-4 rounded-full bg-error-container hover:bg-error hover:text-on-error text-on-error-container flex items-center gap-1.5 font-label-md text-label-md font-bold transition-all shadow-sm"
            title="Hapus Unit Kerja"
        >
            <span class="material-symbols-outlined text-[18px]">delete</span>
            <span>Hapus</span>
        </button>
    </div>
</div>
