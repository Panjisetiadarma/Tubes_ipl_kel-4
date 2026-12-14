@extends('layouts.tenant')

@section('title', 'Metode Pembayaran & Struk')

@section('content')
    @php
        $displayRoom = $invoice?->contract?->room ?? $room;
        $roomNumber = $displayRoom?->room_number ?? 'B01';
        $roomType = $displayRoom?->room_type ?? 'Eksklusif';
        $roomFacilities = $displayRoom?->facilities ?? 'AC Inverter, Water Heater, Kamar Mandi Dalam, WiFi 512 Mbps';
        $roomImage = $roomType === 'Eksklusif'
            ? asset('images/rooms/type2_room.jpg')
            : asset('images/rooms/type1_room.jpg');

        $invoiceCode = $invoice?->invoice_code ?? 'INV-202612-CONTOH';
        $status = $invoice?->status ?? 'Belum Lunas';
        $periodLabel = $invoice
            ? \Carbon\Carbon::create($invoice->period_year, $invoice->period_month, 1)->locale('id')->translatedFormat('F Y')
            : now()->locale('id')->translatedFormat('F Y');

        $createdDateLabel = $invoice?->created_at
            ? $invoice->created_at->locale('id')->translatedFormat('j M Y')
            : now()->startOfMonth()->locale('id')->translatedFormat('j M Y');

        $dueDateLabel = $invoice?->due_date
            ? $invoice->due_date->locale('id')->translatedFormat('j M Y')
            : now()->startOfMonth()->addDays(9)->locale('id')->translatedFormat('j M Y');

        $latestPayment = $invoice?->payments?->sortByDesc('payment_date')->first();
        $paymentDateLabel = $latestPayment?->payment_date
            ? $latestPayment->payment_date->locale('id')->translatedFormat('j M Y, H:i')
            : 'Belum dibayar';

        $paymentMethodLabel = $latestPayment?->payment_method ?? 'Transfer Bank';
        $verifierName = $latestPayment?->verifiedByUser?->name ?? 'Admin koStay';
        $proofUrl = $latestPayment?->proof_file ? asset('storage/' . $latestPayment->proof_file) : null;

        $totalAmount = (float) ($invoice?->amount_due ?? ($displayRoom?->monthly_price ?? 2000000));
        $roomMonthlyPrice = (float) ($displayRoom?->monthly_price ?? $totalAmount);
        $extraAdjustment = $totalAmount - $roomMonthlyPrice;

        $statusPillClass = match ($status) {
            'Lunas' => 'bg-kostay-secondary/20 text-kostay-secondaryLight border-kostay-secondary/40',
            'Menunggu Verifikasi' => 'bg-kostay-primary/15 text-kostay-primary border-kostay-primary/35',
            default => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
        };

        $actionBtnText = match ($status) {
            'Lunas' => 'Pembayaran Lunas',
            'Menunggu Verifikasi' => 'Menunggu Verifikasi',
            default => 'Siap Dibayar',
        };

        $actionBtnClass = match ($status) {
            'Lunas' => 'bg-kostay-secondary text-white',
            'Menunggu Verifikasi' => 'bg-kostay-primary/20 text-kostay-primary border border-kostay-primary/40',
            default => 'bg-kostay-secondary text-white hover:bg-kostay-secondaryLight hover:text-kostay-neutral',
        };

        // Stepper progression: 1 (Terbit), 2 (Bukti Terkirim), 3 (Verifikasi Admin), 4 (Lunas & Struk)
        $currentStep = match ($status) {
            'Lunas' => 4,
            'Menunggu Verifikasi' => 3,
            default => 1,
        };
    @endphp

    <style>
        @media print {
            body {
                background: #ffffff !important;
                color: #111827 !important;
            }
            aside, header, .no-print, #paymentModal, #sidebarBackdrop {
                display: none !important;
            }
            .lg\:pl-\[16\.5rem\] {
                padding-left: 0 !important;
            }
            main {
                padding: 0 !important;
                max-width: 100% !important;
            }
            .receipt-printable {
                background: #ffffff !important;
                color: #111827 !important;
                border: 1px solid #d1d5db !important;
                box-shadow: none !important;
            }
            .receipt-printable * {
                color: #111827 !important;
                border-color: #d1d5db !important;
                background-color: transparent !important;
            }
        }
    </style>

    <!-- Page Header & Invoice Switcher -->
    <div class="no-print flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-kostay-subtext mb-1.5">
                <a href="{{ route('tenant.invoices.index') }}" class="hover:text-kostay-tertiary transition-colors">Daftar Tagihan</a>
                <span>/</span>
                <span class="text-kostay-primary font-semibold">{{ $invoiceCode }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Metode Pembayaran &amp; Detail Tagihan</h1>
            <p class="text-xs text-kostay-subtext mt-1">
                Ikuti contoh metode pembayaran, pantau status pelacakan tagihan, dan unduh struk resmi di hasil akhir.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if ($allInvoices->count() > 1)
                <select
                    onchange="if (this.value) window.location.href = this.value"
                    aria-label="Pilih tagihan"
                    class="px-3.5 py-2 rounded-xl bg-kostay-card border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary focus:outline-none focus:border-kostay-primary cursor-pointer"
                >
                    @foreach ($allInvoices as $invOption)
                        <option value="{{ route('tenant.invoices.show', $invOption) }}" @selected($invoice && $invOption->id === $invoice->id)>
                            {{ $invOption->invoice_code }} ({{ $invOption->status }})
                        </option>
                    @endforeach
                </select>
            @endif

            @if ($status !== 'Lunas')
                <button
                    type="button"
                    id="toggleDemoPaidBtn"
                    onclick="toggleDemoPaidPreview()"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-primary border border-kostay-primary/40 transition-colors cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span id="toggleDemoPaidLabel">Lihat Contoh Hasil Lunas</span>
                </button>
            @endif

            <a
                href="#struk-akhir"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-md shadow-kostay-primary/20 transition-all"
            >
                <span>Lihat Struk Akhir</span>
                <span aria-hidden="true">&darr;</span>
            </a>
        </div>
    </div>

    @if ($isDemoMode)
        <div class="no-print p-4 rounded-2xl bg-kostay-primary/10 border border-kostay-primary/30 text-xs sm:text-sm text-kostay-tertiary flex items-start gap-3">
            <svg class="w-5 h-5 text-kostay-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-bold text-white">Mode Contoh Pembayaran koStay</p>
                <p class="text-xs text-kostay-subtext mt-0.5">
                    Anda belum memiliki tagihan aktif di database. Tampilan di bawah memperlihatkan contoh alur pelacakan pembayaran, metode Transfer Bank / QRIS, serta hasil akhir struk digital.
                </p>
            </div>
        </div>
    @endif

    <!-- Main 2-Column Workspace: Left = Reference-style Tracking Card, Right = Payment Methods & Upload -->
    <div class="no-print grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- LEFT COLUMN: Payment Tracking & Summary Card (Mengadopsi struktur gambar referensi dengan tone koStay) -->
        <section class="lg:col-span-7 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-xl shadow-black/25 space-y-6">

            <!-- 1. Card Header (Mirrors Order ID + Status Badge | Ready Button + >) -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-5 border-b border-kostay-cardBorder">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-kostay-surface border border-kostay-cardBorder flex items-center justify-center text-kostay-primary shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base sm:text-lg font-extrabold text-white tracking-tight truncate">{{ $invoiceCode }}</h2>
                            <span id="trackingStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $statusPillClass }}">
                                {{ $status }}
                            </span>
                        </div>
                        <p class="text-xs text-kostay-subtext mt-0.5">Periode Sewa {{ $periodLabel }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-1.5">
                    <a
                        href="#struk-akhir"
                        id="trackingActionPill"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors {{ $actionBtnClass }}"
                    >
                        {{ $actionBtnText }}
                    </a>
                    <a
                        href="#struk-akhir"
                        aria-label="Lihat hasil akhir struk"
                        class="w-8 h-8 rounded-xl bg-kostay-secondary hover:bg-kostay-secondaryLight text-white hover:text-kostay-neutral flex items-center justify-center transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- 2. Payment Tracking Stepper -->
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-white">Pelacakan Pembayaran</h3>
                        <p id="trackingSubtext" class="text-xs text-kostay-subtext mt-0.5">
                            @if ($status === 'Lunas')
                                Pembayaran terverifikasi &amp; struk resmi telah terbit
                            @elseif ($status === 'Menunggu Verifikasi')
                                Bukti terkirim, sedang diperiksa pengelola
                            @else
                                Pilih metode bayar &amp; unggah bukti transfer atau QRIS
                            @endif
                        </p>
                    </div>
                    <span class="text-xs font-semibold text-kostay-subtext">
                        Tenggat: <strong class="text-kostay-tertiary">{{ $dueDateLabel }}</strong>
                    </span>
                </div>

                <!-- 4-Step Progress Track Box -->
                <div class="bg-kostay-surface/85 border border-kostay-cardBorder rounded-2xl p-4 sm:p-5">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 relative">
                        @php
                            $steps = [
                                ['num' => 1, 'title' => 'Tagihan Terbit', 'sub' => $createdDateLabel],
                                ['num' => 2, 'title' => 'Bukti Terkirim', 'sub' => $latestPayment ? $paymentDateLabel : 'Menunggu...'],
                                ['num' => 3, 'title' => 'Verifikasi Admin', 'sub' => $status === 'Lunas' ? 'Terverifikasi' : ($status === 'Menunggu Verifikasi' ? 'Sedang dicek...' : 'Menunggu...')],
                                ['num' => 4, 'title' => 'Lunas & Struk', 'sub' => $status === 'Lunas' ? 'Struk Terbit' : 'Menunggu...'],
                            ];
                        @endphp

                        @foreach ($steps as $step)
                            @php
                                $isDone = $currentStep >= $step['num'];
                                $isActive = ($currentStep + 1) === $step['num'] || ($status === 'Menunggu Verifikasi' && $step['num'] === 3);
                            @endphp
                            <div class="flex flex-col items-start sm:items-center sm:text-center relative z-10" data-step="{{ $step['num'] }}">
                                <div class="flex items-center gap-2 sm:flex-col sm:gap-2 w-full">
                                    <div class="step-dot w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold border transition-all shrink-0
                                        {{ $isDone ? 'bg-kostay-secondary border-kostay-secondary text-white shadow-sm shadow-kostay-secondary/30' : ($isActive ? 'bg-kostay-primary/20 border-kostay-primary text-kostay-primary ring-4 ring-kostay-primary/15' : 'bg-kostay-neutral border-kostay-cardBorder text-kostay-subtext') }}">
                                        @if ($isDone)
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @else
                                            <span class="w-2 h-2 rounded-full {{ $isActive ? 'bg-kostay-primary' : 'bg-kostay-cardBorder' }}"></span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold {{ $isDone || $isActive ? 'text-white' : 'text-kostay-subtext' }}">{{ $step['title'] }}</p>
                                        <p class="step-sub text-[11px] text-kostay-subtext mt-0.5 truncate">{{ $step['sub'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 3. 4-Column Metadata Strip (Mirrors Order Date | Delivery Date | Courier | Address) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-4 border-y border-kostay-cardBorder text-xs">
                <div>
                    <p class="text-kostay-subtext">Tanggal Tagihan</p>
                    <p class="font-bold text-white mt-1">{{ $createdDateLabel }}</p>
                </div>
                <div>
                    <p class="text-kostay-subtext">Tanggal Bayar</p>
                    <p id="metaPaymentDate" class="font-bold text-white mt-1">{{ $latestPayment ? $latestPayment->payment_date->locale('id')->translatedFormat('j M Y') : 'Belum dibayar' }}</p>
                </div>
                <div>
                    <p class="text-kostay-subtext">Metode Bayar</p>
                    <p class="font-bold text-kostay-primary mt-1 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-kostay-primary inline-block"></span>
                        <span id="metaPaymentMethod">{{ $paymentMethodLabel }}</span>
                    </p>
                </div>
                <div>
                    <p class="text-kostay-subtext">Unit Kamar</p>
                    <p class="font-bold text-kostay-tertiary mt-1 truncate">Kamar {{ $roomNumber }} &bull; {{ $roomType }}</p>
                </div>
            </div>

            <!-- 4. Ringkasan Pembayaran (Mirrors Order Summary) -->
            <div class="space-y-3">
                <h3 class="text-sm sm:text-base font-bold text-white">Ringkasan Pembayaran</h3>

                <div class="bg-kostay-surface/85 border border-kostay-cardBorder rounded-2xl p-5 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">Subtotal Sewa Kamar ({{ $periodLabel }})</span>
                        <span class="font-semibold text-white tabular-nums">Rp {{ number_format($roomMonthlyPrice, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">Wi-Fi 512 Mbps &amp; Kebersihan</span>
                        <span class="font-semibold text-kostay-secondaryLight">Rp 0 (Termasuk)</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-kostay-subtext">Penyesuaian / Biaya Admin</span>
                        <span class="font-semibold text-white tabular-nums">Rp {{ number_format($extraAdjustment, 0, ',', '.') }}</span>
                    </div>

                    <div class="pt-3 border-t border-kostay-cardBorder flex items-center justify-between gap-4">
                        <span class="font-bold text-kostay-tertiary">Total Tagihan</span>
                        <span class="text-xl font-extrabold text-kostay-primary tabular-nums">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- 5. Info Kamar (Mirrors Order Info + View details ->) -->
            <div class="space-y-3">
                <h3 class="text-sm sm:text-base font-bold text-white">Info Kamar Disewa</h3>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-2xl bg-kostay-surface/60 border border-kostay-cardBorder">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <img
                            src="{{ $roomImage }}"
                            alt="Kamar {{ $roomNumber }}"
                            class="w-16 h-16 rounded-xl object-cover border border-kostay-cardBorder shrink-0"
                        >
                        <div class="min-w-0">
                            <p class="font-bold text-white text-sm truncate">Kamar {{ $roomNumber }} &mdash; Tipe {{ $roomType }}</p>
                            <p class="text-xs text-kostay-subtext mt-0.5 line-clamp-2">{{ \Illuminate\Support\Str::limit($roomFacilities, 70) }}</p>
                        </div>
                    </div>

                    <div class="sm:text-right shrink-0">
                        <p class="font-extrabold text-kostay-tertiary text-sm tabular-nums">Rp {{ number_format($roomMonthlyPrice, 0, ',', '.') }}</p>
                        <p class="text-xs text-kostay-subtext mt-0.5">Durasi: 1 Bulan</p>
                    </div>
                </div>

                <a
                    href="#struk-akhir"
                    class="w-full py-3 px-4 rounded-xl bg-kostay-surface hover:bg-kostay-cardHover border border-kostay-cardBorder text-xs sm:text-sm font-bold text-kostay-tertiary flex items-center justify-center gap-2 transition-colors"
                >
                    <span>Lihat Struk Hasil Akhir</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </section>

        <!-- RIGHT COLUMN: Payment Method Selection + Examples + Upload Form -->
        <section class="lg:col-span-5 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-xl shadow-black/25 space-y-5">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-white">Pilih Metode Pembayaran</h2>
                <p class="text-xs text-kostay-subtext mt-1">
                    Pilih metode pembayaran Transfer Bank atau QRIS di bawah untuk melihat panduan &amp; contohnya.
                </p>
            </div>

            <!-- Interactive Method Switcher Tabs -->
            <div class="grid grid-cols-2 gap-2.5 p-1.5 rounded-2xl bg-kostay-surface border border-kostay-cardBorder">
                <button
                    type="button"
                    id="tabTransferBtn"
                    onclick="selectPaymentMethod('Transfer Bank')"
                    class="py-2.5 px-3 rounded-xl text-xs font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer bg-kostay-primary text-kostay-neutral shadow-md shadow-kostay-primary/20"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>Transfer Bank</span>
                </button>

                <button
                    type="button"
                    id="tabQrisBtn"
                    onclick="selectPaymentMethod('QRIS')"
                    class="py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer text-kostay-subtext hover:text-white"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m2 0h2m-6-3v2m4 2v2m-2 2h2"/>
                    </svg>
                    <span>QRIS</span>
                </button>
            </div>

            <!-- PANEL 1: TRANSFER BANK & CONTOH REKENING -->
            <div id="panelTransferBank" class="space-y-4">
                <div class="space-y-2.5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Rekening Tujuan Resmi (Contoh)</p>

                    @foreach ($paymentMethods['banks'] as $index => $bank)
                        <div
                            onclick="selectBankCard('{{ $bank['code'] }}', '{{ $bank['account_number'] }}', this)"
                            class="bank-card p-3.5 rounded-2xl border transition-all cursor-pointer {{ $index === 0 ? 'bg-kostay-surface border-kostay-primary/70 ring-1 ring-kostay-primary/30' : 'bg-kostay-surface/55 border-kostay-cardBorder hover:border-kostay-secondary/50' }}"
                        >
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30">
                                            {{ $bank['code'] }}
                                        </span>
                                        <span class="text-xs font-bold text-white truncate">{{ $bank['name'] }}</span>
                                    </div>
                                    <p class="font-mono text-sm font-extrabold text-kostay-tertiary mt-1.5">{{ $bank['account_number'] }}</p>
                                    <p class="text-[11px] text-kostay-subtext">a.n. {{ $bank['account_holder'] }} &bull; {{ $bank['tag'] }}</p>
                                </div>

                                <button
                                    type="button"
                                    onclick="event.stopPropagation(); copyAccountNumber('{{ $bank['account_number'] }}', this)"
                                    class="px-3 py-1.5 rounded-lg text-[11px] font-bold bg-kostay-card hover:bg-kostay-cardHover text-kostay-secondaryLight border border-kostay-cardBorder shrink-0 cursor-pointer transition-colors"
                                >
                                    Salin
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Contoh Panduan Transfer -->
                <div class="p-4 rounded-2xl bg-kostay-neutral/70 border border-kostay-cardBorder space-y-2.5 text-xs">
                    <p class="font-bold text-kostay-primary flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                        Contoh Pengisian Transfer
                    </p>
                    <div class="grid grid-cols-2 gap-y-1.5 text-[11px] pb-2 border-b border-kostay-cardBorder">
                        <span class="text-kostay-subtext">Bank Tujuan</span>
                        <span id="exampleSelectedBank" class="font-bold text-white text-right">BCA (8240-5519-02)</span>
                        <span class="text-kostay-subtext">Nominal Transfer</span>
                        <span class="font-bold text-kostay-tertiary text-right">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                        <span class="text-kostay-subtext">Berita Transfer</span>
                        <span class="font-mono font-bold text-kostay-secondaryLight text-right">{{ $invoiceCode }} {{ $roomNumber }}</span>
                    </div>
                    <ol class="list-decimal list-inside space-y-1 text-kostay-subtext leading-relaxed">
                        <li>Salin nomor rekening &amp; transfer tepat sesuai nominal tagihan.</li>
                        <li>Tambahkan kode <span class="text-kostay-tertiary font-mono">{{ $invoiceCode }}</span> pada berita transfer.</li>
                        <li>Simpan struk/screenshot m-Banking, lalu unggah di form di bawah.</li>
                    </ol>
                </div>
            </div>

            <!-- PANEL 2: QRIS KOSTAY & CONTOH PEMBAYARAN -->
            <div id="panelQris" class="hidden space-y-4">
                <div class="p-4 rounded-2xl bg-kostay-surface border border-kostay-secondary/45 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-kostay-secondary/20 text-kostay-secondaryLight border border-kostay-secondary/40">
                            QRIS Resmi {{ $paymentMethods['qris']['merchant_name'] }}
                        </span>
                        <a
                            href="{{ asset($paymentMethods['qris']['image']) }}"
                            download="QRIS-KOSTAY.jpg"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-kostay-card hover:bg-kostay-cardHover text-kostay-primary border border-kostay-cardBorder transition-colors"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Unduh QRIS</span>
                        </a>
                    </div>

                    <!-- Gambar QRIS koStay -->
                    <div class="rounded-2xl overflow-hidden border border-kostay-cardBorder bg-kostay-neutral p-3">
                        <img
                            src="{{ asset($paymentMethods['qris']['image']) }}"
                            alt="QRIS koStay - NMID {{ $paymentMethods['qris']['nmid'] }}"
                            class="w-full max-w-[300px] mx-auto rounded-xl object-contain bg-white shadow-lg"
                        >
                    </div>

                    <!-- Aplikasi Pendukung -->
                    <div class="flex flex-wrap gap-1.5 justify-center">
                        @foreach ($paymentMethods['qris']['supported_apps'] as $app)
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-kostay-neutral text-kostay-subtext border border-kostay-cardBorder">
                                {{ $app }}
                            </span>
                        @endforeach
                    </div>

                    <!-- Contoh Panduan Bayar QRIS -->
                    <div class="p-3.5 rounded-xl bg-kostay-neutral/75 border border-kostay-cardBorder space-y-2 text-xs">
                        <p class="font-bold text-kostay-primary flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                            Contoh Pembayaran QRIS
                        </p>
                        <div class="grid grid-cols-2 gap-y-1.5 text-[11px] pb-2 border-b border-kostay-cardBorder">
                            <span class="text-kostay-subtext">Merchant QRIS</span>
                            <span class="font-bold text-white text-right">{{ $paymentMethods['qris']['merchant_name'] }}</span>
                            <span class="text-kostay-subtext">NMID</span>
                            <span class="font-mono font-semibold text-kostay-tertiary text-right">{{ $paymentMethods['qris']['nmid'] }}</span>
                            <span class="text-kostay-subtext">Nominal Scan</span>
                            <span class="font-bold text-kostay-tertiary text-right">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                            <span class="text-kostay-subtext">Referensi</span>
                            <span class="font-mono font-bold text-kostay-secondaryLight text-right">{{ $invoiceCode }}</span>
                        </div>
                        <ol class="list-decimal list-inside space-y-1 text-[11px] text-kostay-subtext leading-relaxed">
                            <li>Buka aplikasi e-wallet atau m-Banking berlogo <strong class="text-kostay-tertiary">QRIS</strong>.</li>
                            <li>Scan kode QR <strong class="text-kostay-tertiary">koStay ({{ $paymentMethods['qris']['nmid'] }})</strong> di atas dan cek nominal tepat.</li>
                            <li>Simpan bukti pembayaran berhasil (screenshot), lalu unggah pada form di bawah.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Form Upload Bukti / Status Card -->
            @if ($invoice && $status === 'Belum Lunas')
                <form action="{{ route('tenant.invoices.pay', $invoice) }}" method="POST" enctype="multipart/form-data" class="pt-4 border-t border-kostay-cardBorder space-y-4">
                    @csrf

                    <input type="hidden" id="selectedPaymentMethodInput" name="payment_method" value="Transfer Bank">

                    <div>
                        <label for="detail_payment_date" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Tanggal Pembayaran</label>
                        <input
                            id="detail_payment_date"
                            name="payment_date"
                            type="date"
                            value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                            required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary"
                        >
                    </div>

                    <div>
                        <label for="detail_proof_file" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">
                            Unggah Bukti Pembayaran <span class="text-kostay-subtext font-normal">(JPG, PNG, PDF maks. 4MB)</span>
                        </label>
                        <input
                            id="detail_proof_file"
                            name="proof_file"
                            type="file"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required
                            class="w-full text-xs text-kostay-subtext file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-kostay-surface file:text-kostay-primary hover:file:bg-kostay-cardHover border border-kostay-cardBorder rounded-xl bg-kostay-neutral p-1.5 cursor-pointer"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-5 rounded-xl text-sm font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-lg shadow-kostay-primary/20 transition-all cursor-pointer"
                    >
                        Kirim Bukti Pembayaran &rarr;
                    </button>
                </form>
            @elseif ($invoice && $status === 'Menunggu Verifikasi')
                <div class="pt-4 border-t border-kostay-cardBorder space-y-3">
                    <div class="p-4 rounded-2xl bg-kostay-primary/10 border border-kostay-primary/30 text-xs space-y-1.5">
                        <p class="font-bold text-kostay-primary">Bukti Pembayaran Sudah Terkirim</p>
                        <p class="text-kostay-subtext leading-relaxed">
                            Pembayaran Anda via <strong class="text-white">{{ $paymentMethodLabel }}</strong> pada {{ $paymentDateLabel }} sedang diverifikasi oleh admin koStay.
                        </p>
                    </div>
                    @if ($proofUrl)
                        <a
                            href="{{ $proofUrl }}"
                            target="_blank"
                            class="w-full py-2.5 px-4 rounded-xl bg-kostay-surface hover:bg-kostay-cardHover border border-kostay-cardBorder text-xs font-bold text-kostay-secondaryLight flex items-center justify-center gap-2 transition-colors"
                        >
                            <span>Lihat Bukti yang Diunggah</span>
                        </a>
                    @endif
                </div>
            @elseif ($invoice && $status === 'Lunas')
                <div class="pt-4 border-t border-kostay-cardBorder space-y-3">
                    <div class="p-4 rounded-2xl bg-kostay-secondary/15 border border-kostay-secondary/40 text-xs space-y-1.5">
                        <p class="font-bold text-kostay-secondaryLight">Pembayaran Terverifikasi Lunas</p>
                        <p class="text-kostay-subtext leading-relaxed">
                            Tagihan ini telah dilunasi pada {{ $paymentDateLabel }} dan diverifikasi oleh <strong class="text-white">{{ $verifierName }}</strong>. Struk resmi tersedia di bawah.
                        </p>
                    </div>
                    <a
                        href="#struk-akhir"
                        class="w-full py-3 px-4 rounded-xl bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral text-xs font-extrabold flex items-center justify-center gap-2 shadow-md shadow-kostay-primary/20 transition-all"
                    >
                        <span>Lihat &amp; Cetak Struk Resmi</span>
                        <span aria-hidden="true">&darr;</span>
                    </a>
                </div>
            @endif
        </section>
    </div>

    <!-- BOTTOM SECTION: HASIL AKHIR STRUK PEMBAYARAN DIGITAL -->
    <section class="space-y-3 pt-2">
        <div class="no-print flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-extrabold text-white tracking-tight">Hasil Akhir: Struk Pembayaran</h2>
                <p class="text-xs text-kostay-subtext">
                    @if ($status === 'Lunas' && !$isDemoMode)
                        Bukti pelunasan resmi koStay yang siap dicetak atau disimpan sebagai PDF.
                    @else
                        Pratinjau tampilan struk akhir setelah pembayaran Anda diverifikasi Lunas oleh pengelola.
                    @endif
                </p>
            </div>
        </div>

        @include('tenant.partials.receipt-card', [
            'receiptCode' => 'STRUK-' . $invoiceCode,
            'invoiceCode' => $invoiceCode,
            'status' => $status,
            'isDemoMode' => $isDemoMode,
            'tenantName' => $user->name,
            'tenantEmail' => $user->email,
            'tenantPhone' => $user->phone_number,
            'roomNumber' => $roomNumber,
            'roomType' => $roomType,
            'periodLabel' => $periodLabel,
            'dueDateLabel' => $dueDateLabel,
            'paymentDateLabel' => $paymentDateLabel,
            'paymentMethodLabel' => $paymentMethodLabel,
            'verifierName' => $verifierName,
            'roomMonthlyPrice' => $roomMonthlyPrice,
            'extraAdjustment' => $extraAdjustment,
            'totalAmount' => $totalAmount,
            'proofUrl' => $proofUrl,
            'standaloneReceiptUrl' => $invoice ? route('tenant.invoices.receipt', $invoice) : null,
        ])
    </section>

    @push('scripts')
        <script>
            let demoPaidActive = false;

            function selectPaymentMethod(method) {
                const isTransfer = method === 'Transfer Bank';
                const tabTransferBtn = document.getElementById('tabTransferBtn');
                const tabQrisBtn = document.getElementById('tabQrisBtn');
                const panelTransfer = document.getElementById('panelTransferBank');
                const panelQris = document.getElementById('panelQris');
                const hiddenInput = document.getElementById('selectedPaymentMethodInput');
                const metaMethod = document.getElementById('metaPaymentMethod');
                const receiptMethod = document.getElementById('receiptPaymentMethodText');

                if (isTransfer) {
                    tabTransferBtn.className = 'py-2.5 px-3 rounded-xl text-xs font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer bg-kostay-primary text-kostay-neutral shadow-md shadow-kostay-primary/20';
                    tabQrisBtn.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer text-kostay-subtext hover:text-white';
                    panelTransfer.classList.remove('hidden');
                    panelQris.classList.add('hidden');
                } else {
                    tabQrisBtn.className = 'py-2.5 px-3 rounded-xl text-xs font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer bg-kostay-primary text-kostay-neutral shadow-md shadow-kostay-primary/20';
                    tabTransferBtn.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer text-kostay-subtext hover:text-white';
                    panelQris.classList.remove('hidden');
                    panelTransfer.classList.add('hidden');
                }

                if (hiddenInput) {
                    hiddenInput.value = method;
                }
                if (metaMethod) {
                    metaMethod.textContent = method;
                }
                if (receiptMethod) {
                    receiptMethod.textContent = method;
                }
            }

            function selectBankCard(code, accountNumber, cardEl) {
                document.querySelectorAll('.bank-card').forEach((card) => {
                    card.className = 'bank-card p-3.5 rounded-2xl border transition-all cursor-pointer bg-kostay-surface/55 border-kostay-cardBorder hover:border-kostay-secondary/50';
                });
                cardEl.className = 'bank-card p-3.5 rounded-2xl border transition-all cursor-pointer bg-kostay-surface border-kostay-primary/70 ring-1 ring-kostay-primary/30';

                const exampleBank = document.getElementById('exampleSelectedBank');
                if (exampleBank) {
                    exampleBank.textContent = `${code} (${accountNumber})`;
                }
            }

            function copyAccountNumber(text, btn) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text);
                }
                const originalText = btn.textContent;
                btn.textContent = 'Tersalin!';
                btn.classList.add('text-kostay-primary', 'border-kostay-primary/50');
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.classList.remove('text-kostay-primary', 'border-kostay-primary/50');
                }, 1500);
            }

            function toggleDemoPaidPreview() {
                demoPaidActive = !demoPaidActive;
                const btnLabel = document.getElementById('toggleDemoPaidLabel');
                const badge = document.getElementById('trackingStatusBadge');
                const pill = document.getElementById('trackingActionPill');
                const subtext = document.getElementById('trackingSubtext');
                const metaDate = document.getElementById('metaPaymentDate');

                if (demoPaidActive) {
                    btnLabel.textContent = 'Kembali ke Status Asli';
                    badge.textContent = 'Lunas (Contoh)';
                    badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border bg-kostay-secondary/20 text-kostay-secondaryLight border-kostay-secondary/40';
                    pill.textContent = 'Pembayaran Lunas';
                    pill.className = 'px-3.5 py-2 rounded-xl text-xs font-bold transition-colors bg-kostay-secondary text-white';
                    subtext.textContent = 'Simulasi: pembayaran terverifikasi & struk resmi telah terbit';
                    metaDate.textContent = '{{ now()->locale("id")->translatedFormat("j M Y") }}';

                    document.querySelectorAll('[data-step]').forEach((el) => {
                        const dot = el.querySelector('.step-dot');
                        const stepSub = el.querySelector('.step-sub');
                        dot.className = 'step-dot w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold border transition-all shrink-0 bg-kostay-secondary border-kostay-secondary text-white shadow-sm shadow-kostay-secondary/30';
                        dot.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>';
                        if (stepSub && stepSub.textContent.includes('Menunggu')) {
                            stepSub.dataset.orig = stepSub.textContent;
                            stepSub.textContent = el.dataset.step === '4' ? 'Struk Terbit' : 'Selesai';
                        }
                    });
                } else {
                    window.location.reload();
                }
            }
        </script>
    @endpush
@endsection
