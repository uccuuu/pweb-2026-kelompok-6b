@php
    $barang = $laporan->barang;
    $waktu = $laporan->waktu_lapor ?? $laporan->created_at;
    $statusSaatIni = $laporan->normalized_status;
    $mainStatuses = \App\Models\LaporanKerusakan::mainStatuses();
    $currentStepIndex = array_search($statusSaatIni, $mainStatuses, true);
    $isRejected = $statusSaatIni === \App\Models\LaporanKerusakan::STATUS_DITOLAK;
    $allowedNext = $laporan->allowedNextStatuses();
    $kodeTiket = 'REP-' . ($waktu?->format('Y') ?? now()->format('Y')) . '-' . str_pad($laporan->id, 3, '0', STR_PAD_LEFT);
@endphp

<main class="w-full pt-4 lg:pt-20 pb-28 lg:pb-16 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-10">

        {{-- Top Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex flex-col gap-2 min-w-0">
                <a href="{{ $backUrl }}"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-secondary hover:underline self-start">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Kembali ke Daftar Laporan Kerusakan
                </a>

                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="font-headline-md sm:font-headline-lg text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight break-words">
                        Detail Laporan Kerusakan {{ $kodeTiket }}
                    </h1>
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $laporan->statusBadgeClass() }}">
                        {{ $statusSaatIni }}
                    </span>
                </div>
            </div>

            @if ($isAdmin && $barang)
                <a href="{{ route('admin.barang.edit', $barang) }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-surface-container-lowest hover:bg-surface-container-high text-on-surface text-xs font-bold shadow-sm transition-all self-start sm:self-auto shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-secondary">edit</span>
                    Ubah Data / Kondisi Barang
                </a>
            @endif
        </div>

        {{-- Flash & Validation Alerts --}}
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-800 shadow-sm">
                <span class="material-symbols-outlined text-[20px] text-emerald-600 shrink-0">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800 shadow-sm">
                <p class="font-bold mb-1">Perubahan status belum dapat diproses:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Progress 4 Tahap Utama atau Banner Penolakan --}}
        <section class="bg-surface-container-lowest rounded-3xl p-5 sm:p-6 shadow-sm mb-6">
            @if ($isRejected)
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-error-container/60 text-on-error-container">
                    <span class="material-symbols-outlined text-[24px] shrink-0 mt-0.5">cancel</span>
                    <div class="min-w-0">
                        <p class="font-bold text-sm">Laporan Kerusakan Ditolak</p>
                        <p class="text-xs sm:text-sm mt-1 break-words">
                            Alasan penolakan: {{ $laporan->catatan_penanganan ?: '-' }}
                        </p>
                    </div>
                </div>
            @else
                <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-4">
                    Alur Penanganan Kerusakan (4 Tahap Utama)
                </p>
                <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    @foreach ($mainStatuses as $idx => $stepLabel)
                        @php
                            $isCompleted = $currentStepIndex !== false && $idx < $currentStepIndex;
                            $isCurrent = $currentStepIndex !== false && $idx === $currentStepIndex;
                        @endphp
                        <li class="flex items-center gap-3 p-3.5 rounded-2xl {{ $isCurrent ? 'bg-secondary-container/40 border border-secondary/30' : ($isCompleted ? 'bg-emerald-50 border border-emerald-200/70' : 'bg-surface-container-low') }}">
                            <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 {{ $isCurrent ? 'bg-secondary text-on-secondary' : ($isCompleted ? 'bg-emerald-600 text-white' : 'bg-surface-container-high text-on-surface-variant') }}">
                                @if ($isCompleted)
                                    <span class="material-symbols-outlined text-[16px]">check</span>
                                @else
                                    {{ $idx + 1 }}
                                @endif
                            </span>
                            <span class="text-xs sm:text-sm font-bold {{ $isCurrent || $isCompleted ? 'text-on-surface' : 'text-on-surface-variant' }}">
                                {{ $stepLabel }}
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Kolom Kiri --}}
            <div class="lg:col-span-7 flex flex-col gap-6 min-w-0">
                {{-- Informasi Barang --}}
                <section class="bg-surface-container-lowest rounded-3xl p-5 sm:p-6 shadow-sm flex flex-col gap-4">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-on-surface-variant">
                        Informasi Barang
                    </h2>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 p-4 rounded-2xl bg-surface-container-low">
                        @if ($barang?->foto_url)
                            <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama }}"
                                class="w-20 h-20 rounded-2xl object-cover shrink-0 bg-surface-container">
                        @else
                            <div class="w-20 h-20 rounded-2xl bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-4xl">inventory_2</span>
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface">
                                    {{ $barang?->kode_inventaris ?? '-' }}
                                </span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-secondary-container/40 text-on-surface">
                                    {{ $barang?->jenis_penggunaan ?? '-' }}
                                </span>
                                @if ($barang?->kondisi)
                                    <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant">
                                        Kondisi: {{ $barang->kondisi }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-base sm:text-lg font-bold text-on-surface mt-2 break-words">
                                {{ $barang?->nama ?? 'Barang tidak ditemukan' }}
                            </h3>

                            <p class="text-xs text-on-surface-variant mt-1 break-words">
                                Unit Kerja: <strong class="text-on-surface">{{ $barang?->unitKerja?->nama ?? '-' }}</strong>
                                • PIC: <strong class="text-on-surface">{{ $barang?->pic?->name ?? 'Belum ditentukan' }}</strong>
                            </p>
                            <p class="text-xs text-on-surface-variant mt-0.5 break-words">
                                Lokasi Penempatan: {{ $barang?->lokasi_penempatan ?: 'Belum ditentukan' }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Detail Laporan Kerusakan --}}
                <section class="bg-surface-container-lowest rounded-3xl p-5 sm:p-6 shadow-sm flex flex-col gap-4">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-on-surface-variant">
                        Detail Laporan Kerusakan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-surface-container-low">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Pelapor</span>
                            <p class="text-sm font-bold text-on-surface mt-1 break-words">
                                {{ $laporan->pelapor?->name ?? $laporan->nama_pelapor }}
                            </p>
                            <span class="text-[11px] text-on-surface-variant">
                                {{ $laporan->user_id ? 'Akun Internal' : 'Pengunjung Publik (QR)' }}
                            </span>
                        </div>

                        <div class="p-4 rounded-2xl bg-surface-container-low">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Waktu Lapor</span>
                            <p class="text-sm font-semibold text-on-surface mt-1">{{ $waktu ? $waktu->format('d M Y, H:i') : '-' }}</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-surface-container-low sm:col-span-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Terakhir Ditangani</span>
                            <p class="text-sm font-semibold text-on-surface mt-1 break-words">
                                {{ $laporan->penangan?->name ?? 'Belum ditangani' }}
                                @if ($laporan->ditangani_pada)
                                    <span class="text-xs text-on-surface-variant font-normal">
                                        • {{ $laporan->ditangani_pada->format('d M Y, H:i') }}
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-surface-container-low">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Deskripsi Kerusakan</span>
                        <p class="text-sm text-on-surface mt-1 leading-relaxed whitespace-pre-line break-words">
                            {{ $laporan->deskripsi }}
                        </p>
                    </div>

                    @if ($laporan->catatan_penanganan)
                        <div class="p-4 rounded-2xl bg-secondary-container/25 border border-secondary/20">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">
                                {{ $isRejected ? 'Alasan Penolakan' : 'Catatan Penanganan / Hasil Akhir' }}
                            </span>
                            <p class="text-sm text-on-surface mt-1 leading-relaxed whitespace-pre-line break-words">
                                {{ $laporan->catatan_penanganan }}
                            </p>
                        </div>
                    @endif
                </section>

                {{-- Riwayat Perubahan Status --}}
                <section class="bg-surface-container-lowest rounded-3xl p-5 sm:p-6 shadow-sm flex flex-col gap-4">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-on-surface-variant">
                        Riwayat Perubahan Status
                    </h2>

                    @forelse ($laporan->statusHistories as $history)
                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-surface-container-low">
                            <span class="w-2.5 h-2.5 rounded-full bg-secondary mt-1.5 shrink-0"></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-xs sm:text-sm font-bold text-on-surface break-words">
                                        @if ($history->status_sebelum)
                                            {{ $history->status_sebelum }} → {{ $history->status_sesudah }}
                                        @else
                                            Dibuat dengan status {{ $history->status_sesudah }}
                                        @endif
                                    </p>
                                    <span class="text-[11px] text-on-surface-variant">
                                        {{ $history->created_at?->format('d M Y, H:i') }}
                                    </span>
                                </div>
                                <p class="text-xs text-on-surface-variant mt-0.5">
                                    Oleh: <strong class="text-on-surface">{{ $history->user?->name ?? 'Pelapor Publik (QR)' }}</strong>
                                </p>
                                @if ($history->catatan)
                                    <p class="text-xs sm:text-sm text-on-surface mt-2 whitespace-pre-line break-words">
                                        {{ $history->catatan }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-on-surface-variant">Belum ada riwayat perubahan status tercatat.</p>
                    @endforelse
                </section>
            </div>

            {{-- Kolom Kanan: Panel Aksi Penanganan --}}
            <aside class="lg:col-span-5 flex flex-col gap-5 min-w-0">
                <section class="bg-surface-container-lowest rounded-3xl p-5 sm:p-6 shadow-sm flex flex-col gap-5">
                    <div>
                        <h2 class="text-base font-bold text-on-surface">Tindak Lanjut Kerusakan</h2>
                        <p class="text-xs text-on-surface-variant mt-1">
                            Status “Dalam Perbaikan” menunjukkan penanganan sedang berlangsung. Data kondisi barang tetap diubah secara terpisah jika diperlukan.
                        </p>
                    </div>

                    @if (empty($allowedNext))
                        <div class="p-4 rounded-2xl bg-surface-container-low text-sm text-on-surface-variant">
                            Laporan ini berstatus <strong class="text-on-surface">{{ $statusSaatIni }}</strong> dan tidak memiliki transisi status lanjutan.
                        </div>
                    @else
                        @if (in_array(\App\Models\LaporanKerusakan::STATUS_DITINJAU, $allowedNext, true))
                            <form action="{{ $statusActionUrl }}" method="POST" class="flex flex-col gap-3 p-4 rounded-2xl bg-surface-container-low">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ \App\Models\LaporanKerusakan::STATUS_DITINJAU }}">

                                <p class="text-sm font-bold text-on-surface">Tinjau Laporan</p>
                                <p class="text-xs text-on-surface-variant">
                                    Tandai bahwa laporan kerusakan sudah diperiksa oleh petugas.
                                </p>

                                <textarea name="catatan" rows="2" maxlength="2000"
                                    placeholder="Catatan pemeriksaan awal (opsional)..."
                                    class="w-full p-3 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-sm text-on-surface outline-none focus:ring-2 focus:ring-secondary/30">{{ old('status') === \App\Models\LaporanKerusakan::STATUS_DITINJAU ? old('catatan') : '' }}</textarea>

                                <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-full bg-secondary text-on-secondary text-xs font-bold shadow-sm hover:brightness-105 transition-all cursor-pointer">
                                    Tandai Ditinjau
                                </button>
                            </form>
                        @endif

                        @if (in_array(\App\Models\LaporanKerusakan::STATUS_DALAM_PERBAIKAN, $allowedNext, true))
                            <form action="{{ $statusActionUrl }}" method="POST" class="flex flex-col gap-3 p-4 rounded-2xl bg-sky-50/70 border border-sky-200/70">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ \App\Models\LaporanKerusakan::STATUS_DALAM_PERBAIKAN }}">

                                <p class="text-sm font-bold text-sky-950">Mulai Penanganan (Dalam Perbaikan)</p>
                                <p class="text-xs text-sky-900/80">
                                    Tandai bahwa penanganan atau perbaikan barang sedang berlangsung.
                                </p>

                                <textarea name="catatan" rows="2" maxlength="2000"
                                    placeholder="Catatan tindak lanjut (opsional)..."
                                    class="w-full p-3 rounded-xl bg-white border border-sky-200 text-sm text-on-surface outline-none focus:ring-2 focus:ring-sky-400/40">{{ old('status') === \App\Models\LaporanKerusakan::STATUS_DALAM_PERBAIKAN ? old('catatan') : '' }}</textarea>

                                <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-full bg-sky-700 text-white text-xs font-bold shadow-sm hover:bg-sky-800 transition-all cursor-pointer">
                                    Tandai Dalam Perbaikan
                                </button>
                            </form>
                        @endif

                        @if (in_array(\App\Models\LaporanKerusakan::STATUS_SELESAI, $allowedNext, true))
                            <form action="{{ $statusActionUrl }}" method="POST" class="flex flex-col gap-3 p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/70">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ \App\Models\LaporanKerusakan::STATUS_SELESAI }}">

                                <p class="text-sm font-bold text-emerald-950">Selesaikan Penanganan</p>
                                <p class="text-xs text-emerald-900/80">
                                    Catatan hasil akhir wajib diisi saat menandai laporan kerusakan sebagai Selesai.
                                </p>

                                <textarea name="catatan" rows="3" required minlength="5" maxlength="2000"
                                    placeholder="Tuliskan hasil akhir penanganan/perbaikan..."
                                    class="w-full p-3 rounded-xl bg-white border border-emerald-200 text-sm text-on-surface outline-none focus:ring-2 focus:ring-emerald-400/40">{{ old('status') === \App\Models\LaporanKerusakan::STATUS_SELESAI ? old('catatan') : '' }}</textarea>

                                <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-full bg-emerald-700 text-white text-xs font-bold shadow-sm hover:bg-emerald-800 transition-all cursor-pointer">
                                    Tandai Selesai
                                </button>
                            </form>
                        @endif

                        @if (in_array(\App\Models\LaporanKerusakan::STATUS_DITOLAK, $allowedNext, true))
                            <form action="{{ $statusActionUrl }}" method="POST" class="flex flex-col gap-3 p-4 rounded-2xl bg-error-container/30 border border-error/20">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ \App\Models\LaporanKerusakan::STATUS_DITOLAK }}">

                                <p class="text-sm font-bold text-on-error-container">Tolak Laporan</p>
                                <p class="text-xs text-on-error-container/80">
                                    Laporan yang ditolak tetap tersimpan dalam riwayat. Alasan penolakan wajib diisi.
                                </p>

                                <textarea name="catatan" rows="3" required minlength="5" maxlength="2000"
                                    placeholder="Tuliskan alasan penolakan laporan..."
                                    class="w-full p-3 rounded-xl bg-white border border-error/30 text-sm text-on-surface outline-none focus:ring-2 focus:ring-error/30">{{ old('status') === \App\Models\LaporanKerusakan::STATUS_DITOLAK ? old('catatan') : '' }}</textarea>

                                <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-full bg-error text-on-error text-xs font-bold shadow-sm hover:brightness-95 transition-all cursor-pointer">
                                    Tolak Laporan
                                </button>
                            </form>
                        @endif
                    @endif
                </section>
            </aside>
        </div>
    </div>
</main>
