
@extends('layouts.admin')

@section('title', 'Tambah Barang Inventaris - Inventra')

@section('content')
<main class="mx-auto w-full max-w-7xl px-5 pb-16 pt-6 lg:px-10">

    <div class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-on-surface-variant">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-secondary">Manajemen Aset Unit Kerja</a>
        <span>/</span>
        <a href="{{ route('admin.katalog') }}" class="hover:text-secondary">Katalog Inventaris</a>
        <span>/</span>
        <span class="text-secondary">Tambah Aset Baru</span>
    </div>

    <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <span class="mb-2 inline-flex rounded-full bg-primary-container px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest text-on-primary-container">
                Manajemen Inventaris
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-on-surface md:text-4xl">
                Tambah Barang Inventaris
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-on-surface-variant">
                Lengkapi informasi aset untuk mendaftarkan barang inventaris ke dalam unit kerja.
            </p>
        </div>

        <a href="{{ route('admin.katalog') }}"
           class="inline-flex items-center justify-center gap-2 rounded-full bg-white/80 px-5 py-3 text-sm font-bold text-on-surface shadow-sm transition hover:bg-white">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Kembali ke Katalog
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
            <p class="mb-2 font-bold">Ada data yang perlu diperiksa:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data" id="formTambahBarang">
        @csrf

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-2">

                <section class="rounded-[2rem] bg-white p-6 shadow-[0_12px_32px_-12px_rgba(23,34,34,0.12)] md:p-8">
                    <div class="mb-7 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary/10 text-secondary">
                            <span class="material-symbols-outlined">category</span>
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold text-on-surface">Klasifikasi & Identitas</h2>
                            <p class="text-xs text-on-surface-variant">Informasi dasar dan identitas barang</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="mb-3 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Jenis Penggunaan
                        </label>

                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_penggunaan" value="Individu"
                                    class="peer sr-only"
                                    {{ old('jenis_penggunaan', 'Individu') === 'Individu' ? 'checked' : '' }}>
                                <div class="rounded-2xl border-2 border-outline-variant/40 p-4 transition peer-checked:border-secondary peer-checked:bg-secondary/5">
                                    <span class="material-symbols-outlined mb-2 text-2xl text-secondary">person</span>
                                    <p class="text-sm font-bold text-on-surface">Individu</p>
                                    <p class="mt-1 text-xs text-on-surface-variant">Digunakan secara personal</p>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_penggunaan" value="Bersama"
                                    class="peer sr-only"
                                    {{ old('jenis_penggunaan') === 'Bersama' ? 'checked' : '' }}>
                                <div class="rounded-2xl border-2 border-outline-variant/40 p-4 transition peer-checked:border-secondary peer-checked:bg-secondary/5">
                                    <span class="material-symbols-outlined mb-2 text-2xl text-secondary">groups</span>
                                    <p class="text-sm font-bold text-on-surface">Bersama</p>
                                    <p class="mt-1 text-xs text-on-surface-variant">Digunakan bersama unit kerja</p>
                                </div>
                            </label>
                        </div>

                        @error('jenis_penggunaan')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="kode_inventaris" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Kode Inventaris
                        </label>

                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-secondary">tag</span>

                            <input
                                type="text"
                                id="kode_inventaris"
                                value="{{ $kodeInventaris }}"
                                readonly
                                class="w-full rounded-full border border-outline-variant/50 bg-surface-container-lowest px-11 py-3 text-sm font-bold text-on-surface outline-none"
                            >
                        </div>

                        <p class="mt-2 text-xs text-on-surface-variant">
                            Kode inventaris dibuat otomatis oleh sistem dan tidak dapat diubah.
                        </p>
                    </div>

                    <div class="mb-5">
                        <label for="kategori_id" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Kategori Barang <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-secondary">category</span>
                            <select id="kategori_id" name="kategori_id" required
                                class="w-full appearance-none rounded-full border border-outline-variant/50 bg-surface-container-lowest py-3 pl-11 pr-11 text-sm outline-none transition focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                                <option value="">Pilih kategori barang</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant">expand_more</span>
                        </div>
                        @if ($kategoris->isEmpty())
                            <p class="mt-2 text-xs text-amber-700">
                                Belum ada kategori. Tambahkan kategori terlebih dahulu melalui menu Kategori.
                            </p>
                        @endif
                        @error('kategori_id')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Nama Resmi Barang <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-secondary">inventory_2</span>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                placeholder="Contoh: Laptop, Proyektor, Meja Kerja"
                                required maxlength="255"
                                class="w-full rounded-full border border-outline-variant/50 bg-surface-container-lowest py-3 pl-11 pr-4 text-sm outline-none transition focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                        </div>
                        @error('nama')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="rounded-[2rem] bg-white p-6 shadow-[0_12px_32px_-12px_rgba(23,34,34,0.12)] md:p-8">
                    <div class="mb-7 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary/10 text-secondary">
                            <span class="material-symbols-outlined">domain</span>
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold text-on-surface">Unit Kerja & PIC</h2>
                            <p class="text-xs text-on-surface-variant">Penempatan dan penanggung jawab barang</p>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label for="unit_kerja_id" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Unit Kerja <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-secondary">apartment</span>
                            <select id="unit_kerja_id" name="unit_kerja_id" required
                                class="w-full appearance-none rounded-full border border-outline-variant/50 bg-surface-container-lowest py-3 pl-11 pr-11 text-sm outline-none transition focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                                <option value="">Pilih unit kerja</option>
                                @foreach ($unitKerjas as $unit)
                                    <option value="{{ $unit->id }}" {{ old('unit_kerja_id') == $unit->id ? 'selected' : '' }}>
                                        {{ $unit->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant">expand_more</span>
                        </div>
                        @if ($unitKerjas->isEmpty())
                            <p class="mt-2 text-xs text-amber-700">
                                Belum ada unit kerja. Tambahkan terlebih dahulu melalui menu Unit Kerja.
                            </p>
                        @endif
                        @error('unit_kerja_id')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="user_id" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Penanggung Jawab (PIC) <span id="picRequiredMark" class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-secondary">person</span>
                            <select id="user_id" name="user_id"
                                class="w-full appearance-none rounded-full border border-outline-variant/50 bg-surface-container-lowest py-3 pl-11 pr-11 text-sm outline-none transition focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                                <option value="">Pilih PIC</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        data-unit="{{ $user->unit_kerja_id }}"
                                        {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}{{ $user->unitKerja ? ' - ' . $user->unitKerja->nama : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant">expand_more</span>
                        </div>
                        <p id="picHint" class="mt-2 text-xs text-on-surface-variant">
                            PIC wajib dipilih untuk penggunaan individu.
                        </p>
                        @error('user_id')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="noWaPicContainer" class="mb-5">
                        <label for="no_wa_pic" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Nomor WhatsApp PIC <span id="waRequiredMark" class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-secondary">call</span>
                            <input type="tel" id="no_wa_pic" name="no_wa_pic"
                                value="{{ old('no_wa_pic') }}"
                                placeholder="Contoh: 081234567890"
                                maxlength="20"
                                class="w-full rounded-full border border-outline-variant/50 bg-surface-container-lowest py-3 pl-11 pr-4 text-sm outline-none transition focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                        </div>
                        <p id="waHint" class="mt-2 text-xs text-on-surface-variant">
                            Masukkan nomor WhatsApp aktif PIC barang.
                        </p>
                        @error('no_wa_pic')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3 rounded-2xl bg-secondary/5 p-4">
                        <span class="material-symbols-outlined text-secondary">notifications_active</span>
                        <p class="text-xs leading-relaxed text-on-surface-variant">
                            PIC yang ditetapkan menjadi penanggung jawab aset. Pastikan unit kerja dan PIC sesuai dengan penempatan barang.
                        </p>
                    </div>
                </section>

                <section class="rounded-[2rem] bg-white p-6 shadow-[0_12px_32px_-12px_rgba(23,34,34,0.12)] md:p-8">
                    <div class="mb-7 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary/10 text-secondary">
                            <span class="material-symbols-outlined">fact_check</span>
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold text-on-surface">Kondisi & Spesifikasi Teknis</h2>
                            <p class="text-xs text-on-surface-variant">Kondisi fisik dan informasi tambahan barang</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="mb-3 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Kondisi Barang
                        </label>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            @foreach (['Baik', 'Butuh Pemeliharaan', 'Rusak'] as $kondisi)
                                <label class="cursor-pointer">
                                    <input type="radio" name="kondisi" value="{{ $kondisi }}"
                                        class="peer sr-only"
                                        {{ old('kondisi', 'Baik') === $kondisi ? 'checked' : '' }}>
                                    <div class="h-full rounded-xl border-2 border-outline-variant/40 p-3 text-center transition peer-checked:border-secondary peer-checked:bg-secondary/5">
                                        <p class="text-xs font-bold text-on-surface">{{ $kondisi }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('kondisi')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="tanggal_perolehan" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Tanggal Perolehan
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-secondary">calendar_month</span>
                            <input type="date" id="tanggal_perolehan" name="tanggal_perolehan"
                                value="{{ old('tanggal_perolehan') }}"
                                class="w-full rounded-full border border-outline-variant/50 bg-surface-container-lowest py-3 pl-11 pr-4 text-sm outline-none transition focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                        </div>
                        @error('tanggal_perolehan')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="lokasi_penempatan" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Lokasi Penempatan
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-secondary">location_on</span>
                            <input type="text" id="lokasi_penempatan" name="lokasi_penempatan"
                                value="{{ old('lokasi_penempatan') }}"
                                placeholder="Contoh: Ruang 201, Gedung A"
                                class="w-full rounded-full border border-outline-variant/50 bg-surface-container-lowest py-3 pl-11 pr-4 text-sm outline-none transition focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                        </div>
                        @error('lokasi_penempatan')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Deskripsi / Spesifikasi Teknis
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                            placeholder="Tuliskan spesifikasi, nomor seri, atau keterangan tambahan barang..."
                            class="w-full rounded-2xl border border-outline-variant/50 bg-surface-container-lowest px-4 py-3 text-sm outline-none transition focus:border-secondary focus:ring-2 focus:ring-secondary/20">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <div class="space-y-6 lg:sticky lg:top-6">

                <section class="rounded-[2rem] bg-white p-6 shadow-[0_12px_32px_-12px_rgba(23,34,34,0.12)]">
                    <div class="mb-5">
                        <h2 class="text-base font-extrabold text-on-surface">Foto Barang</h2>
                        <p class="mt-1 text-xs text-on-surface-variant">Unggah foto kondisi barang</p>
                    </div>

                    <label for="foto" id="dropzone"
                        class="flex min-h-52 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-outline-variant bg-surface-container-low p-5 text-center transition hover:border-secondary hover:bg-secondary/5">
                        <img id="previewFoto" src="" alt="Preview foto"
                            class="mb-3 hidden max-h-48 w-full rounded-xl object-contain">
                        <span id="ikonUpload" class="material-symbols-outlined mb-3 text-4xl text-secondary">add_a_photo</span>
                        <span id="teksUpload" class="text-sm font-bold text-on-surface">Klik untuk memilih foto</span>
                        <span class="mt-1 text-xs text-on-surface-variant">PNG, JPG, atau WEBP · Maksimal 5 MB</span>
                    </label>
                    <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp" class="hidden">
                    <p id="errorFoto" class="mt-2 hidden text-xs text-red-600"></p>
                    @error('foto')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </section>

                <section class="overflow-hidden rounded-[2rem] bg-[#006a68] p-6 text-white shadow-[0_12px_32px_-12px_rgba(23,34,34,0.2)]">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="material-symbols-outlined text-2xl text-[#E7F653]">qr_code_2</span>
                        <div>
                            <h2 class="text-base font-extrabold">QR Code Inventaris</h2>
                            <p class="text-xs text-white/70">Identitas digital barang</p>
                        </div>
                    </div>

                    <div class="mb-5 flex justify-center rounded-2xl bg-white p-5">
                        <div class="flex h-36 w-36 flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 text-center text-gray-400">
                            <span class="material-symbols-outlined text-5xl">qr_code_2</span>
                            <span class="mt-2 text-[10px] font-bold uppercase tracking-wider">QR setelah disimpan</span>
                        </div>
                    </div>

                    <p class="text-xs leading-relaxed text-white/80">
                        QR Code akan dibuat secara otomatis setelah barang berhasil disimpan. Kode ini dapat digunakan untuk mengakses identitas barang dan proses pemindaian inventaris.
                    </p>
                </section>

                <div class="space-y-3">
                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-primary-container px-6 py-4 text-sm font-extrabold text-on-primary-container shadow-lg transition hover:brightness-95">
                        <span class="material-symbols-outlined">save</span>
                        Simpan Barang & Buat QR
                    </button>

                    <a href="{{ route('admin.katalog') }}"
                        class="flex w-full items-center justify-center rounded-full bg-white/80 px-6 py-3 text-sm font-bold text-on-surface transition hover:bg-white">
                        Batalkan
                    </a>
                </div>
            </div>
        </div>
    </form>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const unitSelect = document.getElementById('unit_kerja_id');
    const picSelect = document.getElementById('user_id');
    const jenisRadios = document.querySelectorAll('input[name="jenis_penggunaan"]');
    const picRequiredMark = document.getElementById('picRequiredMark');
    const picHint = document.getElementById('picHint');
    const noWaPicContainer = document.getElementById('noWaPicContainer');
    const noWaPicInput = document.getElementById('no_wa_pic');
    const waRequiredMark = document.getElementById('waRequiredMark');
    const waHint = document.getElementById('waHint');

    const fotoInput = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');
    const ikonUpload = document.getElementById('ikonUpload');
    const teksUpload = document.getElementById('teksUpload');
    const errorFoto = document.getElementById('errorFoto');

    const semuaPic = Array.from(picSelect.options).slice(1).map(option => ({
        value: option.value,
        text: option.text,
        unit: option.dataset.unit
    }));

    function getJenisPenggunaan() {
        return document.querySelector('input[name="jenis_penggunaan"]:checked')?.value || 'Individu';
    }

    function updateFieldJenisPenggunaan() {
        const isIndividu = getJenisPenggunaan() === 'Individu';

        picSelect.required = isIndividu;
        noWaPicInput.required = isIndividu;

        picRequiredMark.classList.toggle('hidden', !isIndividu);
        waRequiredMark.classList.toggle('hidden', !isIndividu);

        picHint.textContent = isIndividu
            ? 'PIC wajib dipilih untuk penggunaan individu.'
            : 'PIC bersifat opsional untuk penggunaan bersama.';

        waHint.textContent = isIndividu
            ? 'Masukkan nomor WhatsApp aktif PIC barang.'
            : 'Nomor WhatsApp PIC tidak wajib untuk penggunaan bersama.';

        noWaPicContainer.classList.toggle('hidden', !isIndividu);
        noWaPicInput.disabled = !isIndividu;

        if (!isIndividu) {
            noWaPicInput.required = false;
        }
    }

    function filterPic() {
        const unitId = unitSelect.value;
        const selectedPic = picSelect.value;

        picSelect.innerHTML = '<option value="">Pilih PIC</option>';

        semuaPic.forEach(pic => {
            if (!unitId || pic.unit === unitId) {
                const option = document.createElement('option');
                option.value = pic.value;
                option.textContent = pic.text;
                option.dataset.unit = pic.unit;
                picSelect.appendChild(option);
            }
        });

        if (semuaPic.some(pic => pic.value === selectedPic && (!unitId || pic.unit === unitId))) {
            picSelect.value = selectedPic;
        }
    }

    unitSelect.addEventListener('change', filterPic);
    jenisRadios.forEach(radio => radio.addEventListener('change', updateFieldJenisPenggunaan));

    filterPic();
    updateFieldJenisPenggunaan();

    fotoInput.addEventListener('change', function () {
        const file = this.files[0];
        errorFoto.classList.add('hidden');

        if (!file) return;

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            errorFoto.textContent = 'Format foto harus JPG, PNG, atau WEBP.';
            errorFoto.classList.remove('hidden');
            this.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            errorFoto.textContent = 'Ukuran foto maksimal 5 MB.';
            errorFoto.classList.remove('hidden');
            this.value = '';
            return;
        }

        previewFoto.src = URL.createObjectURL(file);
        previewFoto.classList.remove('hidden');
        ikonUpload.classList.add('hidden');
        teksUpload.textContent = file.name;
    });
});
</script>
@endsection
