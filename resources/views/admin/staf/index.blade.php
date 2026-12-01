@extends('layouts.admin')

@section('title', 'Kelola Akun Staf - Inventra')

@section('content')
<main class="w-full pt-10 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-10 pt-1 pb-4">
        <div class="flex flex-col w-full pb-16">

            {{-- Top Bar & Title --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
                <div class="flex flex-col">
                    <h1 class="font-headline-lg text-headline-lg lg:font-display-lg lg:text-display-lg text-on-surface tracking-tight">
                        Kelola Akun Staf
                    </h1>

                    <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
                        Kelola daftar akun staf, penempatan unit kerja, dan jabatan penanggung jawab aset.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('admin.staf.create') }}"
                        class="flex items-center gap-2 bg-primary-container hover:scale-[1.02] active:scale-[0.98] text-on-primary-fixed font-label-lg text-label-lg font-bold px-6 py-2.5 rounded-full shadow-[0_12px_28px_-6px_rgba(231,246,83,0.5)] transition-all"
                    >
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                        <span>Tambah Staf</span>
                    </a>
                </div>
            </div>

            {{-- Search & Filter --}}
            <form
                action="{{ route('admin.staf.index') }}"
                method="GET"
                class="mb-6 bg-surface-container-lowest p-4 lg:p-5 rounded-3xl shadow-sm flex flex-col lg:flex-row lg:items-center gap-3"
            >
                <div class="relative flex-1 min-w-0">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[22px]">
                        search
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari nama staf, email, atau jabatan..."
                        class="w-full pl-12 pr-4 py-3 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant text-sm rounded-full outline-none ring-2 ring-transparent focus:bg-surface focus:ring-secondary/30 transition-all"
                    >
                </div>

                <div class="flex flex-col sm:flex-row gap-2">
                    <select
                        name="unit_kerja_id"
                        class="px-4 py-3 rounded-full bg-surface-container-low text-on-surface-variant text-sm outline-none focus:ring-2 focus:ring-secondary/30"
                    >
                        <option value="">Semua Unit Kerja</option>
                        @foreach ($unitKerjas as $unit)
                            <option value="{{ $unit->id }}" @selected((int) $unitKerjaId === (int) $unit->id)>
                                {{ $unit->nama }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="submit"
                        class="px-6 py-3 rounded-full bg-primary-container hover:bg-primary-fixed-dim text-on-primary-fixed text-sm font-bold transition-all cursor-pointer"
                    >
                        Terapkan
                    </button>

                    @if ($q !== '' || $unitKerjaId)
                        <a
                            href="{{ route('admin.staf.index') }}"
                            class="px-5 py-3 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface text-sm font-bold text-center transition-all"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800 shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-red-600">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Main List Container --}}
            <div class="bg-surface-container-lowest rounded-3xl p-6 lg:p-8 shadow-[0_16px_36px_-6px_rgba(23,34,34,0.04)] flex flex-col gap-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-label-md text-label-md text-on-surface-variant">
                        Menampilkan <strong class="text-on-surface">{{ $stafs->count() }}</strong> dari <strong class="text-on-surface">{{ $stafs->total() }}</strong> akun staf
                    </p>
                </div>

                <div class="flex flex-col gap-4">
                    @forelse ($stafs as $staf)
                        @php
                            $canDelete = (int) $staf->barangs_count === 0;
                        @endphp

                        <div class="group relative rounded-2xl bg-surface-bright hover:bg-surface-container-low transition-all duration-200 p-6 shadow-sm hover:shadow-md flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                            <div class="flex items-start gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-secondary-container/30 flex items-center justify-center shrink-0 mt-0.5 text-secondary">
                                    <span class="material-symbols-outlined text-[28px]">person</span>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span class="font-headline-sm text-headline-sm font-bold text-on-surface tracking-tight">
                                            {{ $staf->name }}
                                        </span>

                                        <span class="text-xs font-semibold bg-secondary-container/40 text-[#00201f] px-3 py-0.5 rounded-full">
                                            {{ $staf->unitKerja?->nama ?? 'Belum ada unit kerja' }}
                                        </span>
                                    </div>

                                    <p class="font-body-md text-body-md text-on-surface-variant">
                                        {{ $staf->email }}
                                        @if ($staf->jabatan)
                                            • {{ $staf->jabatan }}
                                        @endif
                                    </p>

                                    <div class="flex flex-wrap items-center gap-3 mt-1">
                                        <span class="flex items-center gap-1.5 font-label-sm text-label-sm font-semibold bg-surface-container px-3 py-0.5 rounded-full text-on-surface-variant">
                                            <span class="material-symbols-outlined text-[16px]">inventory_2</span>
                                            {{ $staf->barangs_count }} Barang Tanggung Jawab
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0 self-end lg:self-center">
                                <a
                                    href="{{ route('admin.staf.edit', $staf) }}"
                                    class="h-10 px-4 rounded-full bg-surface-container-lowest hover:bg-surface-container-high flex items-center gap-1.5 text-on-surface font-label-md text-label-md font-medium transition-all shadow-sm"
                                    title="Edit Data Staf"
                                >
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                    <span>Edit</span>
                                </a>

                                @if ($canDelete)
                                    <form
                                        action="{{ route('admin.staf.destroy', $staf) }}"
                                        method="POST"
                                        onsubmit="return confirm({{ \Illuminate\Support\Js::from('Yakin ingin menghapus akun staf "' . $staf->name . '"?') }})"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="h-10 px-4 rounded-full bg-error-container hover:bg-error hover:text-on-error text-on-error-container flex items-center gap-1.5 font-label-md text-label-md font-bold transition-all shadow-sm cursor-pointer"
                                            title="Hapus Akun Staf"
                                        >
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                @else
                                    <button
                                        type="button"
                                        disabled
                                        class="h-10 px-4 rounded-full bg-surface-container text-on-surface-variant/60 flex items-center gap-1.5 font-label-md text-label-md font-bold cursor-not-allowed"
                                        title="Tidak dapat dihapus karena masih menjadi PIC untuk {{ $staf->barangs_count }} barang"
                                    >
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                        <span>Hapus</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-surface-bright p-10 text-center">
                            <span class="material-symbols-outlined text-4xl text-on-surface-variant">
                                group_off
                            </span>
                            <p class="font-label-lg text-label-lg font-bold text-on-surface mt-2">
                                Belum ada akun staf
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                Tambahkan akun staf baru untuk mulai menugaskan penanggung jawab barang.
                            </p>
                        </div>
                    @endforelse
                </div>

                @if ($stafs->hasPages())
                    <div class="pt-4 border-t border-outline-variant/20">
                        {{ $stafs->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</main>
@endsection
