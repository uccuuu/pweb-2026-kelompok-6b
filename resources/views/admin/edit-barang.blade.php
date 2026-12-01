
@extends('layouts.admin')

@section('title', 'Edit Barang Inventaris - Inventra')

@section('content')
<main class="mx-auto w-full max-w-7xl px-5 pb-16 pt-6 lg:px-10">

    {{-- Breadcrumb --}}
    <div class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-on-surface-variant">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-secondary">Manajemen Aset Unit Kerja</a>
        <span>/</span>
        <a href="{{ route('admin.katalog') }}" class="hover:text-secondary">Katalog Inventaris</a>
        <span>/</span>
        <span class="text-secondary">Edit Aset</span>
    </div>

    {{-- Heading --}}
    <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <span class="mb-2 inline-flex rounded-full bg-primary-container px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest text-on-primary-container">
                Manajemen Inventaris
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-on-surface md:text-4xl">
                Edit Barang Inventaris
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-on-surface-variant">
                Perbarui informasi aset inventaris yang sudah terdaftar.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.mutasi-barang.create', ['barang_id' => $barang->id]) }}"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-secondary px-5 py-3 text-sm font-bold text-on-secondary shadow-sm transition hover:brightness-105">
                <span class="material-symbols-outlined text-lg">swap_horiz</span>
                Mutasi Barang
            </a>

            <a href="{{ route('admin.katalog') }}"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-white/80 px-5 py-3 text-sm font-bold text-on-surface shadow-sm transition hover:bg-white">
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                Kembali ke Katalog
            </a>
        </div>
    </div>

    {{-- Validation Errors --}}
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

    <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" id="formTambahBarang">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

            {{-- Kolom Kiri --}}
            <div class="space-y-6 lg:col-span-2">

                {{-- Klasifikasi dan Identitas --}}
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

                    {{-- Jenis Penggunaan --}}
                    <div class="mb-6">
                        <label class="mb-3 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Jenis Penggunaan
                        </label>

                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_penggunaan" value="Individu"
                                    class="peer sr-only"
                                    {{ old('jenis_penggunaan', $barang->jenis_penggunaan) === 'Individu' ? 'checked' : '' }}>
                                <div class="rounded-2xl border-2 border-outline-variant/40 p-4 transition peer-checked:border-secondary peer-checked:bg-secondary/5">
                                    <span class="material-symbols-outlined mb-2 text-2xl text-secondary">person</span>
                                    <p class="text-sm font-bold text-on-surface">Individu</p>
                                    <p class="mt-1 text-xs text-on-surface-variant">Digunakan secara personal</p>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_penggunaan" value="Bersama"
                                    class="peer sr-only"
                                    {{ old('jenis_penggunaan', $barang->jenis_penggunaan) === 'Bersama' ? 'checked' : '' }}>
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

                    {{-- Kode Inventaris --}}
                    <div class="mb-5">
                        <label for="kode_inventaris" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Kode Inventaris
                        </label>
                        <div class="flex gap-2">
                            <input type="text" id="kode_inventaris" name="kode_inventaris"
                                value="{{ old('kode_inventaris', $barang->kode_inventaris) }}"
                                readonly
                                class="w-full rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm font-bold text-on-surface outline-none">
                        </div>
                        <p class="mt-2 text-xs text-on-surface-variant">Kode inventaris tidak dapat diubah.</p>
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-5">
                        <label for="kategori_id" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Kategori Barang <span class="text-red-500">*</span>
                        </label>
                        <select id="kategori_id" name="kategori_id" required
                            class="w-full rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm outline-none transition focus:border-secondary">
                            <option value="">Pilih kategori barang</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                        @if ($kategoris->isEmpty())
                            <p class="mt-2 text-xs text-amber-700">
                                Belum ada kategori. Tambahkan kategori terlebih dahulu melalui menu Kategori.
                            </p>
                        @endif
                        @error('kategori_id')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Barang --}}
                    <div>
                        <label for="nama" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Nama Resmi Barang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $barang->nama) }}"
                            placeholder="Contoh: Laptop, Proyektor, Meja Kerja"
                            required maxlength="255"
                            class="w-full rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm outline-none transition focus:border-secondary">
                        @error('nama')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Unit Kerja dan PIC --}}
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
                        <select id="unit_kerja_id" name="unit_kerja_id" required
                            class="w-full rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm outline-none transition focus:border-secondary">
                            <option value="">Pilih unit kerja</option>
                            @foreach ($unitKerjas as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_kerja_id', $barang->unit_kerja_id) == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->nama }}
                                </option>
                            @endforeach
                        </select>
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
                            Penanggung Jawab (PIC)
                        </label>
                        <select id="user_id" name="user_id"
                            class="w-full rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm outline-none transition focus:border-secondary">
                            <option value="">Pilih PIC (opsional)</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    data-unit="{{ $user->unit_kerja_id }}"
                                    {{ old('user_id', $barang->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}{{ $user->unitKerja ? ' - ' . $user->unitKerja->nama : '' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-xs text-on-surface-variant">Pilihan PIC akan disesuaikan dengan unit kerja yang dipilih.</p>
                        @error('user_id')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="no_wa_pic" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Nomor WhatsApp PIC
                        </label>
                        <input type="tel" id="no_wa_pic" name="no_wa_pic"
                            value="{{ old('no_wa_pic', $barang->no_wa_pic) }}"
                            placeholder="Contoh: 081234567890"
                            class="w-full rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm outline-none transition focus:border-secondary">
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

                {{-- Kondisi dan Spesifikasi --}}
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
                                    {{ old('kondisi', $barang->kondisi) === $kondisi ? 'checked' : '' }}>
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
                        <input type="date" id="tanggal_perolehan" name="tanggal_perolehan"
                            value="{{ old('tanggal_perolehan', optional($barang->tanggal_perolehan)->format('Y-m-d')) }}"
                            class="w-full rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm outline-none transition focus:border-secondary">
                        @error('tanggal_perolehan')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="lokasi_penempatan" class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Lokasi Penempatan
                        </label>
                        <input type="text" id="lokasi_penempatan" name="lokasi_penempatan"
                            value="{{ old('lokasi_penempatan', $barang->lokasi_penempatan) }}"
                            placeholder="Contoh: Ruang 201, Gedung A"
                            class="w-full rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm outline-none transition focus:border-secondary">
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
                            class="w-full rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm outline-none transition focus:border-secondary">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan --}}
            <div class="space-y-6 lg:sticky lg:top-6">

                {{-- Foto Barang --}}
                <section class="rounded-[2rem] bg-white p-6 shadow-[0_12px_32px_-12px_rgba(23,34,34,0.12)]">
                    <div class="mb-5">
                        <h2 class="text-base font-extrabold text-on-surface">Foto Barang</h2>
                        <p class="mt-1 text-xs text-on-surface-variant">Unggah foto kondisi barang</p>
                    </div>

                    <label for="foto" id="dropzone"
                        class="flex min-h-52 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-outline-variant bg-surface-container-low p-5 text-center transition hover:border-secondary hover:bg-secondary/5">
                        <img id="previewFoto"
    src="{{ $barang->foto_url ?? '' }}"
    alt="Preview foto barang"
    class="mb-3 {{ $barang->foto_url ? '' : 'hidden' }} max-h-48 w-full rounded-xl object-contain">
                        <span id="ikonUpload"
    class="material-symbols-outlined mb-3 text-4xl text-secondary {{ $barang->foto_url ? 'hidden' : '' }}">add_a_photo</span>
                        <span id="teksUpload" class="text-sm font-bold text-on-surface">{{ $barang->foto_url ? 'Foto saat ini — klik untuk mengganti' : 'Klik untuk memilih foto' }}</span>
                        <span class="mt-1 text-xs text-on-surface-variant">PNG, JPG, atau WEBP · Maksimal 5 MB</span>
                    </label>
                    <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp" class="hidden">
                    <p id="errorFoto" class="mt-2 hidden text-xs text-red-600"></p>
                    @error('foto')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </section>

                {{-- QR Code --}}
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
    QR Code ini terhubung dengan identitas barang yang sudah terdaftar. QR tetap berlaku selama token barang tidak diperbarui.
</p>
                </section>

                {{-- Tombol Aksi --}}
                <div class="space-y-3">
                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-primary-container px-6 py-4 text-sm font-extrabold text-on-primary-container shadow-lg transition hover:brightness-95">
                        <span class="material-symbols-outlined">save</span>
                        Simpan Perubahan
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

    function filterPic() {
        const unitId = unitSelect.value;
        const selectedPic = picSelect.value;

        picSelect.innerHTML = '<option value="">Pilih PIC (opsional)</option>';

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
    filterPic();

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






