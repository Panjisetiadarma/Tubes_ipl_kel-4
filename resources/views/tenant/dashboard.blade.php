@extends('layouts.tenant')

@section('title', 'Beranda Penghuni')

@section('content')
    @php
        $roomImage = $room && $room->room_type === 'Eksklusif'
            ? asset('images/rooms/type2_room.jpg')
            : asset('images/rooms/type1_room.jpg');

        $periodLabel = $featuredInvoice
            ? \Carbon\Carbon::create($featuredInvoice->period_year, $featuredInvoice->period_month, 1)->locale('id')->translatedFormat('F Y')
            : null;

        $countdownToneClass = match ($dueCountdown['tone'] ?? 'muted') {
            'amber' => 'text-kostay-primary',
            'coral' => 'text-rose-400',
            'teal' => 'text-kostay-secondaryLight',
            default => 'text-kostay-subtext',
        };
    @endphp

    <!-- Top 3-Column Segmented Summary Strip -->
    <section class="bg-kostay-card border border-kostay-cardBorder rounded-2xl overflow-hidden shadow-lg shadow-black/20">
        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-kostay-cardBorder">
            <!-- Column 1: Tanggal Masuk Kost -->
            <div class="p-5 sm:px-6 sm:py-5">
                <p class="text-xs font-medium text-kostay-subtext">Tanggal Masuk Kost</p>
                <p class="text-xl font-bold text-white mt-1.5 tracking-tight">
                    @if ($activeContract)
                        {{ $activeContract->start_date->locale('id')->translatedFormat('j F Y') }}
                    @else
                        Belum Terdaftar
                    @endif
                </p>
                <p class="text-xs text-kostay-subtext mt-1">
                    @if ($room)
                        Kamar {{ $room->room_number }} &middot; Tipe {{ $room->room_type }}
                    @else
                        Menunggu penetapan kamar
                    @endif
                </p>
            </div>

            <!-- Column 2: Tenggat Pembayaran -->
            <div class="p-5 sm:px-6 sm:py-5">
                <p class="text-xs font-medium text-kostay-subtext">Tenggat Pembayaran</p>
                <p class="text-xl font-bold text-white mt-1.5 tracking-tight">
                    @if ($featuredInvoice)
                        {{ $featuredInvoice->due_date->locale('id')->translatedFormat('j F Y') }}
                    @else
                        Tidak Ada Tagihan
                    @endif
                </p>
                <p class="text-xs mt-1 font-medium {{ $countdownToneClass }}">
                    {{ $dueCountdown['text'] ?? 'Semua kewajiban sewa terpenuhi' }}
                </p>
            </div>

            <!-- Column 3: Pengajuan Tenggat Bayar / Kirim Bukti -->
            <div class="p-5 sm:px-6 sm:py-5 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-medium text-kostay-subtext">Pengajuan Tenggat Bayar</p>
                    <p class="text-base font-bold text-kostay-tertiary mt-1.5">Wajib sertakan bukti</p>
                </div>
                <button
                    type="button"
                    onclick="openPaymentModal({{ $featuredInvoice?->status === 'Belum Lunas' ? $featuredInvoice->id : 'null' }})"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold border border-kostay-primary/60 text-kostay-primary hover:bg-kostay-primary/10 transition-colors shrink-0 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Ajukan + Bukti</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Main 2-Column Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column: Tagihan Card -->
        <section class="lg:col-span-7 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-6 shadow-lg shadow-black/20">
            @if ($featuredInvoice)
                @php
                    $isUnpaid = $featuredInvoice->status === 'Belum Lunas';
                    $isPending = $featuredInvoice->status === 'Menunggu Verifikasi';

                    $headingTitle = match ($featuredInvoice->status) {
                        'Belum Lunas' => 'Tagihan Belum Dibayar',
                        'Menunggu Verifikasi' => 'Tagihan Menunggu Verifikasi',
                        default => 'Tagihan Bulan Ini Lunas',
                    };

                    $statusBadgeClasses = match ($featuredInvoice->status) {
                        'Belum Lunas' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                        'Menunggu Verifikasi' => 'bg-kostay-primary/15 text-kostay-primary border-kostay-primary/30',
                        default => 'bg-kostay-secondary/20 text-kostay-secondaryLight border-kostay-secondary/40',
                    };

                    $statusBadgeLabel = $featuredInvoice->status === 'Belum Lunas' ? 'Belum Dibayar' : $featuredInvoice->status;
                    $roomMonthlyPrice = (float) ($featuredInvoice->contract?->room?->monthly_price ?? $featuredInvoice->amount_due);
                    $extraAdjustment = (float) $featuredInvoice->amount_due - $roomMonthlyPrice;
                @endphp

                <!-- Card Header -->
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-white">{{ $headingTitle }}</h2>
                        <p class="text-xs text-kostay-subtext mt-0.5">
                            {{ $periodLabel }} &middot; {{ $featuredInvoice->invoice_code }}
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $statusBadgeClasses }} shrink-0">
                        @if ($isUnpaid)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @elseif ($isPending)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @else
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        @endif
                        <span>{{ $statusBadgeLabel }}</span>
                    </span>
                </div>

                <!-- Amount Row -->
                <div class="mt-6 pb-5 border-b border-kostay-cardBorder flex flex-wrap items-baseline justify-between gap-2">
                    <p class="text-3xl font-extrabold text-kostay-tertiary tracking-tight">
                        Rp {{ number_format($featuredInvoice->amount_due, 0, ',', '.') }}
                    </p>
                    <p class="text-xs font-medium text-kostay-subtext">
                        Tenggat {{ $featuredInvoice->due_date->locale('id')->translatedFormat('j M Y') }}
                    </p>
                </div>

                <!-- Breakdown Rows -->
                <div class="divide-y divide-kostay-cardBorder/80 text-sm">
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">
                            Sewa Kamar {{ $featuredInvoice->contract?->room?->room_number ?? '-' }} ({{ $periodLabel }})
                        </span>
                        <span class="font-semibold text-white">
                            Rp {{ number_format($roomMonthlyPrice, 0, ',', '.') }}
                        </span>
                    </div>

                    @if (abs($extraAdjustment) > 0.01)
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <span class="text-kostay-subtext">Penyesuaian / Biaya Tambahan</span>
                            <span class="font-semibold text-white">
                                Rp {{ number_format($extraAdjustment, 0, ',', '.') }}
                            </span>
                        </div>
                    @endif

                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">Layanan Wi-Fi 512 Mbps &amp; Kebersihan</span>
                        <span class="font-medium text-kostay-secondaryLight">Termasuk</span>
                    </div>

                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">
                            Fasilitas {{ $featuredInvoice->contract?->room?->room_type === 'Eksklusif' ? 'AC Inverter & Water Heater' : 'Kamar Mandi Dalam & Kipas' }}
                        </span>
                        <span class="font-medium text-kostay-secondaryLight">Termasuk</span>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="pt-5 mt-2 border-t border-kostay-cardBorder flex items-center justify-between gap-4">
                    <a href="{{ route('tenant.invoices.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-kostay-subtext hover:text-kostay-tertiary transition-colors">
                        <span>Lihat Tagihan</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    @if ($isUnpaid)
                        <div class="flex flex-wrap items-center gap-2.5">
                            <a
                                href="{{ route('tenant.invoices.show', $featuredInvoice) }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-tertiary border border-kostay-cardBorder transition-colors"
                            >
                                <span>Metode &amp; Struk</span>
                            </a>
                            <button
                                type="button"
                                onclick="openPaymentModal({{ $featuredInvoice->id }})"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-lg shadow-kostay-primary/20 transition-all cursor-pointer"
                            >
                                <span>Bayar Sekarang</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    @else
                        <a
                            href="{{ route('tenant.invoices.show', $featuredInvoice) }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold bg-kostay-sandMuted/20 hover:bg-kostay-sandMuted/30 text-kostay-tertiary border border-kostay-cardBorder transition-all"
                        >
                            <span>Detail &amp; Struk</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                </div>
            @else
                <div class="py-12 text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-kostay-surface border border-kostay-cardBorder text-kostay-primary flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h2 class="text-base font-bold text-white">Belum Ada Tagihan Sewa</h2>
                    <p class="text-xs text-kostay-subtext max-w-sm mx-auto">
                        Tagihan sewa bulanan Anda akan muncul secara otomatis di sini begitu diterbitkan oleh pengelola kost.
                    </p>
                </div>
            @endif
        </section>

        <!-- Right Column: Kost & Room Info Card -->
        <section class="lg:col-span-5 bg-kostay-card border border-kostay-cardBorder rounded-2xl overflow-hidden shadow-lg shadow-black/20">
            <!-- Room Image Header -->
            <div class="relative h-52 w-full bg-kostay-surface overflow-hidden">
                <img
                    src="{{ $roomImage }}"
                    alt="{{ $room ? 'Kamar ' . $room->room_number : 'Kamar koStay' }}"
                    class="w-full h-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-kostay-card via-kostay-card/10 to-transparent"></div>
                @if ($room)
                    <span class="absolute top-3.5 right-3.5 px-3 py-1 rounded-full text-[11px] font-bold bg-kostay-neutral/85 backdrop-blur text-kostay-primary border border-kostay-primary/30">
                        Tipe {{ $room->room_type }}
                    </span>
                @endif
            </div>

            <!-- Room Detail Body -->
            <div class="p-6">
                <h2 class="text-lg font-bold text-white">Kost koStay</h2>
                <p class="text-xs text-kostay-subtext mt-1 leading-relaxed">
                    @if ($room)
                        Kamar {{ $room->room_number }} &middot; {{ \Illuminate\Support\Str::limit($room->facilities, 75) }}
                    @else
                        Hunian Kost Modern, Nyaman &amp; Terpercaya
                    @endif
                </p>

                <div class="mt-5 divide-y divide-kostay-cardBorder/80 text-sm">
                    <div class="py-3 flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">Penghuni</span>
                        <span class="font-semibold text-white text-right">{{ $user->name }}</span>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">Kamar &amp; Tipe</span>
                        <span class="font-semibold text-white text-right">
                            @if ($room)
                                Kamar {{ $room->room_number }} &middot; {{ $room->room_type }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">Tanggal Masuk Kost</span>
                        <span class="font-semibold text-white text-right">
                            @if ($activeContract)
                                {{ $activeContract->start_date->locale('id')->translatedFormat('j F Y') }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div class="pt-3 flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">Biaya Sewa</span>
                        <span class="font-extrabold text-kostay-tertiary text-right">
                            @if ($room)
                                Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                                <span class="text-xs font-normal text-kostay-subtext">/ bulan</span>
                            @else
                                -
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
