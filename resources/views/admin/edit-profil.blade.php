@php
    $isAdmin = auth()->user()->isAdmin();
    $homeRoute = $isAdmin ? route('admin.dashboard') : route('staf.scan-qr');
    $updateRoute = $isAdmin ? route('admin.profil.update') : route('staf.profil.update');
@endphp

@extends($isAdmin ? 'layouts.admin' : 'layouts.staff')

@section('title', 'Edit Profil - Inventra')

@section('content')
<main class="mx-auto w-full max-w-7xl px-4 sm:px-6 pb-24 lg:pb-16 pt-4 lg:pt-20 lg:px-10">

    {{-- Breadcrumb --}}
<div class="mx-auto mb-6 w-full max-w-xl">
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-on-surface-variant">
        <a href="{{ $homeRoute }}" class="hover:text-secondary">
            {{ $isAdmin ? 'Manajemen Aset Unit Kerja' : 'Beranda Staf' }}
        </a>
        <span>/</span>
        <span class="text-secondary">Edit Profil</span>
    </div>
</div>

{{-- Heading --}}
<div class="mx-auto mb-8 w-full max-w-xl">
    <h1 class="text-3xl font-extrabold tracking-tight text-on-surface md:text-4xl">
        Edit Profil
    </h1>

    <p class="mt-2 max-w-xl text-sm text-on-surface-variant">
        Perbarui informasi nama dan foto profil akun Anda.
    </p>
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

    {{-- Success Message --}}
    @if (session('success'))
        <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Edit Profil --}}
    <form
        action="{{ $updateRoute }}"
        method="POST"
        enctype="multipart/form-data"
        id="profileForm"
    >
        @csrf
        @method('PUT')

        {{-- Card Profil --}}
        <section class="mx-auto w-full max-w-xl rounded-[2rem] bg-white p-6 shadow-[0_12px_32px_-12px_rgba(23,34,34,0.12)] md:p-8">

            <div class="flex flex-col gap-8">

                {{-- Foto Profil --}}
                <div class="flex flex-col items-center">

                    <div class="relative h-36 w-36 overflow-hidden rounded-full bg-surface-container-low">

                        {{-- Foto Profil --}}
                        <img
                            id="profilePreview"
                            src="{{ auth()->user()->foto ? Storage::url(auth()->user()->foto) : '' }}"
                            alt="Foto profil"
                            class="{{ auth()->user()->foto ? '' : 'hidden' }} h-full w-full rounded-full object-cover"
                            style="object-position: {{ auth()->user()->foto_position ?? 50 }}% {{ auth()->user()->foto_position_y ?? 50 }}%;"
                        >

                        {{-- Placeholder --}}
                        <div
                            id="profilePlaceholder"
                            class="{{ auth()->user()->foto ? 'hidden' : '' }} flex h-full w-full items-center justify-center rounded-full bg-surface-container-high text-on-surface-variant"
                        >
                            <span class="material-symbols-outlined text-6xl">
                                person
                            </span>
                        </div>

                    </div>

                    {{-- Edit Foto --}}
                    <button
                        type="button"
                        id="openPhotoEditor"
                        class="mt-3 text-sm font-bold text-secondary transition hover:underline"
                    >
                        Edit foto
                    </button>

                    <p class="mt-1 text-xs text-on-surface-variant">
                        JPG, PNG, atau WEBP · Maksimal 2 MB
                    </p>

                    @error('foto')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Foto --}}
                <input
                    type="file"
                    name="foto"
                    id="fotoInput"
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                >

                {{-- Posisi Foto --}}
                <input
                    type="hidden"
                    name="foto_position"
                    id="fotoPositionX"
                    value="{{ old('foto_position', auth()->user()->foto_position ?? 50) }}"
                >

                <input
                    type="hidden"
                    name="foto_position_y"
                    id="fotoPositionY"
                    value="{{ old('foto_position_y', auth()->user()->foto_position_y ?? 50) }}"
                >

                {{-- Nama --}}
                {{-- Nama --}}
<div class="flex flex-col items-center gap-2">

    <label
        for="name"
        class="text-center text-xs font-bold uppercase tracking-wider text-on-surface-variant"
    >
        Nama Lengkap
    </label>

    <input
        type="text"
        name="name"
        id="name"
        value="{{ old('name', auth()->user()->name) }}"
        required
        maxlength="255"
        placeholder="Masukkan nama lengkap"
        class="rounded-xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-center text-sm font-medium text-on-surface outline-none transition focus:border-secondary focus:ring-2 focus:ring-secondary/10"
        style="width: 280px; max-width: 100%;"
    >

    @error('name')
        <p class="text-center text-xs text-red-600">{{ $message }}</p>
    @enderror

</div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                    <a
                        href="{{ $homeRoute }}"
                        class="inline-flex items-center justify-center rounded-full bg-surface-container-low px-6 py-3 text-sm font-bold text-on-surface transition hover:bg-surface-container-high"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-primary-container px-6 py-3 text-sm font-extrabold text-on-primary-container shadow-sm transition hover:brightness-95"
                    >
                        <span class="material-symbols-outlined text-lg">save</span>
                        Simpan Perubahan
                    </button>

                </div>

            </div>
        </section>
    </form>
</main>

{{-- Modal Edit Foto --}}
<div
    id="photoEditorModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
>
    <div
        class="w-full max-w-lg rounded-[2rem] bg-white p-5 shadow-2xl sm:p-7"
        role="dialog"
        aria-modal="true"
        aria-labelledby="photoEditorTitle"
    >

        {{-- Modal Header --}}
        <div class="mb-6 flex items-start justify-between gap-4">
            <div>
                <h2
                    id="photoEditorTitle"
                    class="text-lg font-extrabold text-on-surface"
                >
                    Edit Foto Profil
                </h2>

                <p class="mt-1 text-xs text-on-surface-variant">
                    Geser foto untuk mengatur posisi di dalam lingkaran.
                </p>
            </div>

            <button
                type="button"
                id="cancelPhotoEdit"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-surface-container-low text-on-surface-variant transition hover:bg-surface-container-high"
                aria-label="Tutup editor foto"
            >
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        {{-- Crop Area --}}
        <div class="flex flex-col items-center">

            <div
                id="photoCropper"
                class="relative aspect-square w-[min(85vw,24rem)] touch-none cursor-grab overflow-hidden rounded-full bg-surface-container-low active:cursor-grabbing"
            >

                {{-- Crop Preview --}}
                <img
                    id="cropPreview"
                    src="{{ auth()->user()->foto ? Storage::url(auth()->user()->foto) : '' }}"
                    alt="Preview crop foto"
                    class="{{ auth()->user()->foto ? '' : 'hidden' }} pointer-events-none h-full w-full select-none object-cover"
                    draggable="false"
                    style="object-position: {{ auth()->user()->foto_position ?? 50 }}% {{ auth()->user()->foto_position_y ?? 50 }}%;"
                >

                {{-- Crop Placeholder --}}
                <div
                    id="cropPlaceholder"
                    class="{{ auth()->user()->foto ? 'hidden' : '' }} pointer-events-none flex h-full w-full items-center justify-center text-on-surface-variant"
                >
                    <span class="material-symbols-outlined text-8xl">
                        person
                    </span>
                </div>

                {{-- Circular Crop Border --}}
                <div class="pointer-events-none absolute inset-0 rounded-full border-[3px] border-white/90 shadow-[inset_0_0_0_1px_rgba(0,0,0,0.08)]"></div>

            </div>

            <p class="mt-4 text-center text-xs text-on-surface-variant">
                Tahan dan geser foto untuk menyesuaikan posisi.
            </p>

            {{-- Choose Photo --}}
            <button
                type="button"
                id="choosePhoto"
                class="mt-4 inline-flex items-center gap-2 rounded-full bg-secondary/10 px-5 py-3 text-sm font-bold text-secondary transition hover:bg-secondary/15"
            >
                <span class="material-symbols-outlined text-lg">add_a_photo</span>
                Pilih foto lain
            </button>

        </div>

        {{-- Modal Actions --}}
        <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

            <button
                type="button"
                id="cancelPhotoEditButton"
                class="rounded-full bg-surface-container-low px-6 py-3 text-sm font-bold text-on-surface transition hover:bg-surface-container-high"
            >
                Batal
            </button>

            <button
                type="button"
                id="finishPhotoEdit"
                class="rounded-full bg-primary-container px-6 py-3 text-sm font-extrabold text-on-primary-container transition hover:brightness-95"
            >
                Selesai
            </button>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('photoEditorModal');
    const openButton = document.getElementById('openPhotoEditor');
    const cancelButton = document.getElementById('cancelPhotoEdit');
    const cancelButtonBottom = document.getElementById('cancelPhotoEditButton');
    const finishButton = document.getElementById('finishPhotoEdit');
    const choosePhotoButton = document.getElementById('choosePhoto');

    const cropper = document.getElementById('photoCropper');
    const cropPreview = document.getElementById('cropPreview');
    const cropPlaceholder = document.getElementById('cropPlaceholder');

    const profilePreview = document.getElementById('profilePreview');
    const profilePlaceholder = document.getElementById('profilePlaceholder');

    const input = document.getElementById('fotoInput');
    const positionX = document.getElementById('fotoPositionX');
    const positionY = document.getElementById('fotoPositionY');

    let x = Number(positionX.value);
    let y = Number(positionY.value);

    let dragging = false;
    let lastX = 0;
    let lastY = 0;

    let originalX = x;
    let originalY = y;
    let originalProfileSrc = profilePreview.src;
    let originalCropSrc = cropPreview.src;
    let originalProfileVisible = !profilePreview.classList.contains('hidden');
    let originalCropVisible = !cropPreview.classList.contains('hidden');

    function updateCrop() {
        const objectPosition = `${x}% ${y}%`;

        cropPreview.style.objectPosition = objectPosition;
        profilePreview.style.objectPosition = objectPosition;

        positionX.value = Math.round(x);
        positionY.value = Math.round(y);
    }

    function saveOriginalState() {
        originalX = x;
        originalY = y;

        originalProfileSrc = profilePreview.src;
        originalCropSrc = cropPreview.src;

        originalProfileVisible = !profilePreview.classList.contains('hidden');
        originalCropVisible = !cropPreview.classList.contains('hidden');
    }

    function openEditor() {
        saveOriginalState();
        updateCrop();

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditor() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        dragging = false;
    }

    function cancelEditor() {
        x = originalX;
        y = originalY;

        profilePreview.src = originalProfileSrc;
        cropPreview.src = originalCropSrc;

        profilePreview.classList.toggle('hidden', !originalProfileVisible);
        cropPreview.classList.toggle('hidden', !originalCropVisible);

        profilePlaceholder.classList.toggle('hidden', originalProfileVisible);
        cropPlaceholder.classList.toggle('hidden', originalCropVisible);

        positionX.value = originalX;
        positionY.value = originalY;

        updateCrop();

        input.value = '';

        closeEditor();
    }

    function finishEditor() {
        updateCrop();
        closeEditor();
    }

    openButton.addEventListener('click', openEditor);

    cancelButton.addEventListener('click', cancelEditor);
    cancelButtonBottom.addEventListener('click', cancelEditor);

    finishButton.addEventListener('click', finishEditor);

    choosePhotoButton.addEventListener('click', function () {
        input.click();
    });

    input.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            alert('Format foto harus JPG, PNG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            const imageUrl = event.target.result;

            cropPreview.src = imageUrl;
            profilePreview.src = imageUrl;

            cropPreview.classList.remove('hidden');
            profilePreview.classList.remove('hidden');

            cropPlaceholder.classList.add('hidden');
            profilePlaceholder.classList.add('hidden');

            x = 50;
            y = 50;

            updateCrop();

            saveOriginalState();

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        reader.readAsDataURL(file);
    });

    function getImageOverflow() {
        const rect = cropper.getBoundingClientRect();

        if (!cropPreview.naturalWidth || !cropPreview.naturalHeight) {
            return {
                horizontal: 0,
                vertical: 0
            };
        }

        const scale = Math.max(
            rect.width / cropPreview.naturalWidth,
            rect.height / cropPreview.naturalHeight
        );

        const displayedWidth = cropPreview.naturalWidth * scale;
        const displayedHeight = cropPreview.naturalHeight * scale;

        return {
            horizontal: Math.max(0, displayedWidth - rect.width),
            vertical: Math.max(0, displayedHeight - rect.height)
        };
    }

    cropper.addEventListener('pointerdown', function (event) {
        if (cropPreview.classList.contains('hidden')) return;

        dragging = true;

        lastX = event.clientX;
        lastY = event.clientY;

        cropper.setPointerCapture(event.pointerId);
    });

    cropper.addEventListener('pointermove', function (event) {
        if (!dragging) return;

        const deltaX = event.clientX - lastX;
        const deltaY = event.clientY - lastY;

        lastX = event.clientX;
        lastY = event.clientY;

        const overflow = getImageOverflow();

        if (overflow.horizontal > 0) {
            x -= (deltaX / overflow.horizontal) * 100;
        }

        if (overflow.vertical > 0) {
            y -= (deltaY / overflow.vertical) * 100;
        }

        x = Math.max(0, Math.min(100, x));
        y = Math.max(0, Math.min(100, y));

        updateCrop();
    });

    function stopDragging() {
        dragging = false;
    }

    cropper.addEventListener('pointerup', stopDragging);
    cropper.addEventListener('pointercancel', stopDragging);
    cropper.addEventListener('lostpointercapture', stopDragging);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            cancelEditor();
        }
    });

    updateCrop();
});
</script>
@endsection
