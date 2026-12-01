@extends('layouts.admin')

@section('title', 'Catat Mutasi Barang - Inventra')

@section('content')
@php
    $barangsJson = $barangs->map(fn ($b) => [
        'id' => $b->id,
        'kode' => $b->kode_inventaris,
        'nama' => $b->nama,
        'jenis' => $b->jenis_penggunaan,
        'unit_kerja_id' => $b->unit_kerja_id,
        'unit_kerja_nama' => $b->unitKerja?->nama ?? 'Belum ditentukan',
        'pic_nama' => $b->pic?->name ?? 'Tidak ada PIC',
    ])->values();

    $stafsJson = $stafs->map(fn ($s) => [
        'id' => $s->id,
        'name' => $s->name,
        'unit_kerja_id' => $s->unit_kerja_id,
        'jabatan' => $s->jabatan,
    ])->values();

    $initialBarangId = old('barang_id', $selectedBarangId);
    $initialUnitTujuanId = old('unit_tujuan_id');
    $initialPicTujuanId = old('pic_tujuan_id');
@endphp

<main class="w-full pt-4 lg:pt-20 pb-28 lg:pb-16 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-10">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('admin.mutasi-barang.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-secondary hover:underline">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Kembali ke Riwayat Mutasi
                </a>

                <h1 class="font-headline-lg text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight mt-2">
                    Catat Mutasi Barang
                </h1>
                <p class="text-sm text-on-surface-variant mt-1">
                    Pindahkan satu aset barang secara penuh dari Unit Kerja asal ke Unit Kerja tujuan.
                </p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 shadow-sm">
                <p class="font-bold mb-1">Periksa kembali data mutasi:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.mutasi-barang.store') }}" method="POST"
            class="bg-surface-container-lowest rounded-3xl p-5 sm:p-8 shadow-sm flex flex-col gap-6">
            @csrf

            {{-- Pilih Barang --}}
            <div class="flex flex-col gap-2">
                <label for="barang_id" class="text-sm font-bold text-on-surface">
                    Pilih Barang <span class="text-error">*</span>
                </label>
                <select id="barang_id" name="barang_id" required
                    class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-outline-variant/30 text-sm text-on-surface outline-none focus:ring-2 focus:ring-secondary/30">
                    <option value="">-- Pilih Barang Inventaris --</option>
                    @foreach ($barangs as $barang)
                        <option value="{{ $barang->id }}" @selected((string) $initialBarangId === (string) $barang->id)>
                            {{ $barang->kode_inventaris }} — {{ $barang->nama }} ({{ $barang->unitKerja?->nama ?? 'Tanpa Unit' }} • {{ $barang->jenis_penggunaan }})
                        </option>
                    @endforeach
                </select>
                @error('barang_id')
                    <p class="text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Ringkasan Posisi Barang Saat Ini --}}
            <div id="barang-info-box" class="hidden grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-2xl bg-surface-container-low">
                <div class="min-w-0">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Unit Kerja Asal</span>
                    <p id="info-unit-asal" class="text-sm font-bold text-on-surface mt-0.5 break-words">-</p>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Jenis Penggunaan</span>
                    <p id="info-jenis" class="text-sm font-bold text-on-surface mt-0.5">-</p>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">PIC Saat Ini</span>
                    <p id="info-pic-asal" class="text-sm font-bold text-on-surface mt-0.5 break-words">-</p>
                </div>
            </div>

            {{-- Pilih Unit Kerja Tujuan --}}
            <div class="flex flex-col gap-2">
                <label for="unit_tujuan_id" class="text-sm font-bold text-on-surface">
                    Unit Kerja Tujuan <span class="text-error">*</span>
                </label>
                <select id="unit_tujuan_id" name="unit_tujuan_id" required
                    class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-outline-variant/30 text-sm text-on-surface outline-none focus:ring-2 focus:ring-secondary/30">
                    <option value="">-- Pilih Unit Kerja Tujuan --</option>
                    @foreach ($unitKerjas as $unit)
                        <option value="{{ $unit->id }}" @selected((string) $initialUnitTujuanId === (string) $unit->id)>
                            {{ $unit->nama }}
                        </option>
                    @endforeach
                </select>
                @error('unit_tujuan_id')
                    <p class="text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilih PIC Baru (Khusus Barang Individu) --}}
            <div id="pic-tujuan-wrapper" class="hidden flex-col gap-2">
                <label for="pic_tujuan_id" class="text-sm font-bold text-on-surface">
                    PIC Baru di Unit Kerja Tujuan <span class="text-error">*</span>
                </label>
                <select id="pic_tujuan_id" name="pic_tujuan_id"
                    class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-outline-variant/30 text-sm text-on-surface outline-none focus:ring-2 focus:ring-secondary/30">
                    <option value="">-- Pilih Staf PIC dari Unit Kerja Tujuan --</option>
                </select>
                <p id="pic-tujuan-hint" class="text-xs text-on-surface-variant">
                    Barang berjenis Individu wajib memiliki PIC baru yang terdaftar pada Unit Kerja tujuan.
                </p>
                @error('pic_tujuan_id')
                    <p class="text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keterangan / Alasan Mutasi --}}
            <div class="flex flex-col gap-2">
                <label for="keterangan" class="text-sm font-bold text-on-surface">
                    Keterangan / Alasan Mutasi <span class="text-error">*</span>
                </label>
                <textarea id="keterangan" name="keterangan" rows="4" required minlength="5" maxlength="2000"
                    placeholder="Contoh: Pemindahan perangkat untuk mendukung operasional harian Unit Akademik..."
                    class="w-full p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30 text-sm text-on-surface outline-none focus:ring-2 focus:ring-secondary/30">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.mutasi-barang.index') }}"
                    class="w-full sm:w-auto px-6 py-3 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface text-sm font-bold text-center transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="w-full sm:w-auto px-6 py-3 rounded-full bg-secondary text-on-secondary text-sm font-bold shadow-sm hover:brightness-105 transition-all cursor-pointer">
                    Simpan Mutasi Barang
                </button>
            </div>
        </form>

    </div>
</main>

<script>
    (function () {
        const barangs = @json($barangsJson);
        const stafs = @json($stafsJson);
        const initialPicTujuanId = @json((string) $initialPicTujuanId);

        const barangSelect = document.getElementById('barang_id');
        const unitSelect = document.getElementById('unit_tujuan_id');
        const picWrapper = document.getElementById('pic-tujuan-wrapper');
        const picSelect = document.getElementById('pic_tujuan_id');
        const picHint = document.getElementById('pic-tujuan-hint');
        const infoBox = document.getElementById('barang-info-box');
        const infoUnitAsal = document.getElementById('info-unit-asal');
        const infoJenis = document.getElementById('info-jenis');
        const infoPicAsal = document.getElementById('info-pic-asal');

        function renderPicOptions(unitId, preferredId) {
            picSelect.innerHTML = '<option value="">-- Pilih Staf PIC dari Unit Kerja Tujuan --</option>';
            const filtered = stafs.filter(s => String(s.unit_kerja_id) === String(unitId));

            filtered.forEach(staf => {
                const opt = document.createElement('option');
                opt.value = staf.id;
                opt.textContent = staf.jabatan ? `${staf.name} (${staf.jabatan})` : staf.name;
                if (preferredId && String(staf.id) === String(preferredId)) {
                    opt.selected = true;
                }
                picSelect.appendChild(opt);
            });

            if (unitId && filtered.length === 0) {
                picHint.textContent = 'Belum ada akun Staf pada Unit Kerja tujuan. Tambahkan akun Staf terlebih dahulu sebelum memutasi barang Individu ke unit ini.';
            } else {
                picHint.textContent = 'Barang berjenis Individu wajib memiliki PIC baru yang terdaftar pada Unit Kerja tujuan.';
            }
        }

        function syncForm(preferredPicId = '') {
            const selectedBarang = barangs.find(b => String(b.id) === String(barangSelect.value));
            if (!selectedBarang) {
                infoBox.classList.add('hidden');
                infoBox.classList.remove('grid');
                picWrapper.classList.add('hidden');
                picWrapper.classList.remove('flex');
                picSelect.required = false;
                picSelect.value = '';
                return;
            }

            infoUnitAsal.textContent = selectedBarang.unit_kerja_nama;
            infoJenis.textContent = selectedBarang.jenis;
            infoPicAsal.textContent = selectedBarang.pic_nama;
            infoBox.classList.remove('hidden');
            infoBox.classList.add('grid');

            if (selectedBarang.jenis === 'Individu') {
                picWrapper.classList.remove('hidden');
                picWrapper.classList.add('flex');
                picSelect.required = true;
                renderPicOptions(unitSelect.value, preferredPicId);
            } else {
                picWrapper.classList.add('hidden');
                picWrapper.classList.remove('flex');
                picSelect.required = false;
                picSelect.value = '';
            }
        }

        barangSelect.addEventListener('change', () => syncForm(''));
        unitSelect.addEventListener('change', () => syncForm(''));
        syncForm(initialPicTujuanId);
    })();
</script>
@endsection
