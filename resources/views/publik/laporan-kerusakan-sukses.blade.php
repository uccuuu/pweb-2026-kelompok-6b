
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Berhasil Dikirim - Inventra</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'on-surface': '#151c27',
                        'secondary': '#006a68',
                        'secondary-container': '#92efed',
                        'tertiary': '#556160',
                        'tertiary-container': '#e2eeed',
                        'surface-container': '#e7eefe',
                        'surface-container-low': '#f0f3ff',
                        'surface-container-high': '#e2e8f8',
                    },
                    fontFamily: {
                        jakarta: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        };
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        ::-webkit-scrollbar {
            display: none;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

@php
    $fotoBarang = $barang->foto
        ? \Illuminate\Support\Facades\Storage::url($barang->foto)
        : null;

    $nomorWhatsapp = $barang->pic?->nomor_whatsapp
        ? preg_replace('/\D+/', '', $barang->pic->nomor_whatsapp)
        : '';

    if (str_starts_with($nomorWhatsapp, '0')) {
        $nomorWhatsapp = '62' . substr($nomorWhatsapp, 1);
    } elseif ($nomorWhatsapp !== '' && !str_starts_with($nomorWhatsapp, '62')) {
        $nomorWhatsapp = '62' . $nomorWhatsapp;
    }

    $pesanWhatsapp = 'Halo, saya ingin menghubungi PIC terkait laporan kerusakan barang '
        . $barang->nama
        . ' dengan kode inventaris '
        . $barang->kode_inventaris
        . '. Nomor laporan: #' . $laporan->id
        . '. Mohon informasi lebih lanjut. Terima kasih.';

    $lokasiBarang = $barang->lokasi_penempatan ?: 'Lokasi belum ditentukan';

    $tanggalWaktu = $laporan->waktu_lapor ?? $laporan->created_at;

    $statusLaporan = $laporan->status ?? 'Baru';
@endphp

<body class="min-h-full bg-[#e8efec] text-on-surface selection:bg-secondary-container">

    <main class="min-h-screen flex items-center justify-center px-4 py-10 sm:px-6 relative overflow-hidden">

        <!-- Background Decoration -->
        <div class="absolute -top-32 -right-24 w-96 h-96 rounded-full bg-[#d8e9c1]/60 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-24 w-96 h-96 rounded-full bg-[#c6e5df]/70 blur-3xl pointer-events-none"></div>

        <div class="relative w-full max-w-2xl">

            <!-- Brand -->
            <div class="flex justify-center mb-6">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-1 bg-white/80 backdrop-blur-md px-5 py-2.5 rounded-full border border-white shadow-sm no-underline"
                >
                    <span class="text-lg font-extrabold tracking-tight text-on-surface">
                        Inventra<span class="text-[#5c6300]">.</span>
                    </span>
                    <span class="text-[10px] uppercase tracking-wider font-bold text-secondary ml-1">
                        Akses Publik
                    </span>
                </a>
            </div>

            <!-- Success Card -->
            <section class="bg-white rounded-[30px] p-5 sm:p-9 shadow-[0_15px_60px_-20px_rgba(0,80,75,0.18)]">

                <!-- Success Icon -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full bg-[#e6f6ed] flex items-center justify-center mb-5">
                        <div class="w-14 h-14 rounded-full bg-[#c9efda] flex items-center justify-center">
                            <span class="material-symbols-outlined text-[38px] text-[#16834b]">
                                check_circle
                            </span>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#e8f6ed] text-[#187344] text-[10px] font-extrabold uppercase tracking-wider">
                        <span class="material-symbols-outlined text-sm">verified</span>
                        Tiket Terkirim
                    </span>

                    <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold tracking-tight text-on-surface leading-tight">
                        Laporan Kerusakan Berhasil Dikirim
                    </h1>

                    <p class="mt-3 max-w-md text-sm leading-relaxed text-tertiary">
                        Terima kasih telah membantu menjaga inventaris. Laporan Anda telah berhasil dicatat dan akan ditindaklanjuti oleh pengelola inventaris.
                    </p>
                </div>

                <!-- Report Summary -->
                <div class="mt-8 rounded-2xl border border-[#e6ebee] overflow-hidden">

                    <div class="px-4 sm:px-5 py-4 bg-surface-container-low flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary">receipt_long</span>
                            <span class="text-xs font-extrabold text-on-surface">
                                Ringkasan Laporan
                            </span>
                        </div>

                        <span class="text-[10px] font-bold text-secondary">
                            #{{ $laporan->id }}
                        </span>
                    </div>

                    <div class="p-4 sm:p-5 flex flex-col gap-5">

                        <!-- Asset Identity -->
                        <div class="flex items-center gap-3">
                            <div class="w-16 h-16 rounded-xl bg-surface-container-low overflow-hidden shrink-0 flex items-center justify-center">
                                @if ($fotoBarang)
                                    <img
                                        src="{{ $fotoBarang }}"
                                        alt="Foto {{ $barang->nama }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <span class="material-symbols-outlined text-3xl text-tertiary">
                                        devices
                                    </span>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <span class="text-[10px] font-bold text-secondary uppercase tracking-wider">
                                    {{ $barang->kode_inventaris }}
                                </span>

                                <h2 class="text-sm sm:text-base font-extrabold text-on-surface mt-1">
                                    {{ $barang->nama }}
                                </h2>

                                <p class="text-xs text-tertiary mt-1">
                                    {{ $lokasiBarang }}
                                    @if ($barang->unitKerja)
                                        • {{ $barang->unitKerja->nama }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="h-px bg-[#edf0f2]"></div>

                        <!-- Description -->
                        <div>
                            <span class="text-[10px] uppercase tracking-wider font-extrabold text-tertiary">
                                Deskripsi Kerusakan
                            </span>

                            <p class="mt-2 text-sm leading-relaxed text-on-surface whitespace-pre-line break-words">{{ $laporan->deskripsi }}</p>
                        </div>

                        <div class="h-px bg-[#edf0f2]"></div>

                        <!-- Report Metadata -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider font-bold text-tertiary">
                                    Waktu Laporan
                                </span>

                                <div class="flex items-center gap-2 mt-1.5">
                                    <span class="material-symbols-outlined text-base text-secondary">
                                        calendar_month
                                    </span>

                                    @if ($tanggalWaktu)
                                        <time
                                            class="waktu-lokal text-xs font-semibold text-on-surface"
                                            datetime="{{ $tanggalWaktu->utc()->toIso8601String() }}">
                                            {{ $tanggalWaktu->utc()->format('d F Y, H:i') }} UTC
                                        </time>
                                    @else
                                    <span class="text-xs font-semibold text-on-surface">
                                        Tidak tersedia
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <span class="text-[10px] uppercase tracking-wider font-bold text-tertiary">
                                    Status Laporan
                                </span>

                                <div class="flex items-center gap-2 mt-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span class="text-xs font-bold text-amber-700">
                                        {{ $statusLaporan }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Information Notice -->
                <div class="mt-5 p-4 rounded-2xl bg-[#edf7f5] border border-[#d8ece7] flex items-start gap-3">
                    <span class="material-symbols-outlined text-secondary text-xl shrink-0">
                        info
                    </span>

                    <div>
                        <p class="text-xs font-extrabold text-on-surface">
                            Apa yang terjadi selanjutnya?
                        </p>

                        <p class="text-[11px] leading-relaxed text-tertiary mt-1">
                            Laporan ini telah tersimpan dalam sistem Inventra dan dapat ditinjau oleh pengelola inventaris. Simpan nomor laporan
                            <span class="font-bold text-on-surface">#{{ $laporan->id }}</span>
                            jika diperlukan untuk keperluan koordinasi.
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-7 flex flex-col gap-3">

                    <a
                        href="{{ route('publik.barang.show', $barang->qr_token) }}"
                        class="w-full bg-[#e7f653] text-[#1a1d00] py-4 px-6 rounded-full flex items-center justify-center gap-2 text-sm font-extrabold shadow-sm hover:brightness-95 active:scale-[0.99] transition-all no-underline"
                    >
                        <span class="material-symbols-outlined text-xl">arrow_back</span>
                        Kembali ke Informasi Barang
                    </a>

                    @if ($nomorWhatsapp)
                        <a
                            href="https://wa.me/{{ $nomorWhatsapp }}?text={{ urlencode($pesanWhatsapp) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full bg-white border border-[#dce5e3] text-secondary py-3.5 px-6 rounded-full flex items-center justify-center gap-2 text-sm font-bold hover:bg-[#f5faf8] transition-all no-underline"
                        >
                            <span class="material-symbols-outlined text-xl">chat</span>
                            Hubungi PIC via WhatsApp
                            <span class="material-symbols-outlined text-base">arrow_outward</span>
                        </a>
                    @else
                        <div class="w-full bg-surface-container-low text-tertiary py-3.5 px-6 rounded-full flex items-center justify-center gap-2 text-xs font-semibold">
                            <span class="material-symbols-outlined text-lg">info</span>
                            Kontak WhatsApp PIC belum tersedia
                        </div>
                    @endif
                </div>

                <!-- Ticket Footer -->
                <div class="mt-7 pt-5 border-t border-[#edf0f2] flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-tertiary">
                        <span class="material-symbols-outlined text-sm">fingerprint</span>
                        <span class="text-[10px]">
                            ID Laporan:
                            <span class="font-bold text-on-surface">#{{ $laporan->id }}</span>
                        </span>
                    </div>

                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-[#187344]">
                        <span class="material-symbols-outlined text-sm">check_circle</span>
                        Berhasil dicatat oleh Inventra
                    </span>
                </div>
            </section>

            <!-- Bottom Caption -->
            <p class="text-center text-[10px] text-[#596c68] mt-6">
                Inventra — Sistem Inventaris Barang Unit Kerja Berbasis QR Code
            </p>
        </div>
    </main>

    <script>
        document.querySelectorAll('.waktu-lokal').forEach((element) => {
            const waktuUTC = new Date(element.getAttribute('datetime'));

            element.textContent = new Intl.DateTimeFormat('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hourCycle: 'h23'
            }).format(waktuUTC);
        });
    </script>
</body>
</html>
