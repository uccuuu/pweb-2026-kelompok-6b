@extends('layouts.staff')

@section('title', 'Detail Barang - Inventra')

@section('content')
<main class="min-h-screen w-full bg-gradient-to-br from-[#C9D8DE] via-[#EFF1D7] to-[#D7E5E1] pt-20 text-[#151C27]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-4 sm:py-6 pb-24 lg:pb-12">

        <div class="mb-6">
            <a
                href="{{ route('staf.barang-saya') }}"
                class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-[#006A68] shadow-sm transition hover:bg-[#E7EEFE]"
            >
                <span class="material-symbols-outlined">arrow_back</span>
                Kembali ke Barang Saya
            </a>
        </div>

        <section class="mb-6">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/80 px-3.5 py-1.5 shadow-sm backdrop-blur-md">
                <span class="h-2 w-2 rounded-full bg-[#006A68]"></span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#474835]">
                    Detail Aset Terverifikasi
                </span>
            </div>

            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">
                Detail Barang
            </h1>

            <p class="mt-2 text-sm text-[#474835]">
                Informasi inventaris berdasarkan QR Code resmi barang.
            </p>
        </section>

        <div class="max-w-md">
            <x-staff.barang-card :barang="$barang" :tipe="$tipe" :show-qr-button="false" />
        </div>

    </div>
</main>
@endsection
