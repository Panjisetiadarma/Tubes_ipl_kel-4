<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Penghuni') — koStay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        kostay: {
                            primary: '#EAA75D',
                            primaryHover: '#F2B570',
                            secondary: '#4E878C',
                            secondaryLight: '#72A4A8',
                            tertiary: '#FBE6CD',
                            sandMuted: '#C7B49E',
                            neutral: '#0D191B',
                            surface: '#122124',
                            card: '#16272B',
                            cardHover: '#1B2F34',
                            cardBorder: '#20363B',
                            subtext: '#9DB2B5',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-kostay-neutral text-white font-sans antialiased min-h-screen selection:bg-kostay-primary selection:text-kostay-neutral">

    @php
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    @endphp

    <!-- Mobile Backdrop -->
    <div id="sidebarBackdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden"></div>

    <!-- Left Sidebar -->
    <aside id="tenantSidebar" class="fixed inset-y-0 left-0 z-50 w-[16.5rem] bg-kostay-surface border-r border-kostay-cardBorder flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
        <!-- Brand Header -->
        <div class="px-5 py-5 border-b border-kostay-cardBorder flex items-center justify-between">
            <a href="{{ route('tenant.dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-kostay-primary flex items-center justify-center text-kostay-neutral shadow-md shadow-kostay-primary/20 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <div>
                    <span class="text-lg font-extrabold tracking-tight text-white">koStay</span>
                    <span class="block text-[10px] font-semibold text-kostay-secondaryLight tracking-wider uppercase -mt-0.5">Portal Penghuni</span>
                </div>
            </a>

            <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-kostay-subtext hover:text-white hover:bg-kostay-card">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto">
            @php
                $isBeranda = request()->routeIs('tenant.dashboard') || request()->routeIs('tenant.requests.*');
                $isTagihan = request()->routeIs('tenant.invoices.*') || request()->routeIs('tenant.payments.*');
                $isKeluhan = request()->routeIs('tenant.complaints.*');
            @endphp

            <a href="{{ route('tenant.dashboard') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isBeranda ? 'bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30 font-semibold' : 'text-kostay-subtext hover:bg-kostay-card hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0 {{ $isBeranda ? 'text-kostay-primary' : 'text-kostay-subtext' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Beranda</span>
                </span>
            </a>

            <a href="{{ route('tenant.invoices.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isTagihan ? 'bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30 font-semibold' : 'text-kostay-subtext hover:bg-kostay-card hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0 {{ $isTagihan ? 'text-kostay-primary' : 'text-kostay-subtext' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Tagihan</span>
                </span>
                @if ($unpaidInvoicesCount > 0)
                    <span class="px-2 py-0.5 rounded-md text-xs font-bold {{ $isTagihan ? 'bg-kostay-primary text-kostay-neutral' : 'bg-kostay-card text-kostay-primary border border-kostay-primary/30' }}">
                        {{ $unpaidInvoicesCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('tenant.complaints.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isKeluhan ? 'bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30 font-semibold' : 'text-kostay-subtext hover:bg-kostay-card hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0 {{ $isKeluhan ? 'text-kostay-primary' : 'text-kostay-subtext' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                    <span>Keluhan</span>
                </span>
                @if ($openComplaintsCount > 0)
                    <span class="px-2 py-0.5 rounded-md text-xs font-bold {{ $isKeluhan ? 'bg-kostay-primary text-kostay-neutral' : 'bg-kostay-card text-kostay-secondaryLight border border-kostay-secondary/30' }}">
                        {{ $openComplaintsCount }}
                    </span>
                @endif
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="px-5 py-4 border-t border-kostay-cardBorder space-y-3">
            <div>
                <p class="text-xs font-semibold text-kostay-tertiary">Kost koStay</p>
                <p class="text-[11px] text-kostay-subtext mt-0.5">Jatuh tempo tiap tanggal {{ $dueDay }}</p>
            </div>

            <div class="pt-3 border-t border-kostay-cardBorder/70 flex items-center justify-between text-xs">
                <a href="{{ route('home') }}" class="text-kostay-subtext hover:text-kostay-tertiary transition-colors">
                    Beranda Utama
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-kostay-primary hover:text-kostay-primaryHover font-semibold transition-colors cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    @php
        $isProfil = request()->routeIs('tenant.profile.*');
        $defaultBreadcrumb = match (true) {
            request()->routeIs('tenant.profile.*') => 'Profil',
            request()->routeIs('tenant.invoices.*') || request()->routeIs('tenant.payments.*') => 'Tagihan',
            request()->routeIs('tenant.complaints.*') => 'Keluhan',
            request()->routeIs('tenant.requests.*') => 'Pengajuan',
            default => 'Beranda',
        };
    @endphp
    <div class="lg:pl-[16.5rem] min-h-screen flex flex-col">
        <!-- Topbar (Desktop & Mobile — Konsisten dengan Admin) -->
        <header class="sticky top-0 z-30 h-16 bg-kostay-surface/95 backdrop-blur border-b border-kostay-cardBorder px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl bg-kostay-card border border-kostay-cardBorder text-kostay-tertiary hover:border-kostay-secondary cursor-pointer" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm truncate">
                    <a href="{{ route('tenant.dashboard') }}" class="text-kostay-secondaryLight hover:text-kostay-tertiary font-medium transition-colors">koStay</a>
                    <span class="text-kostay-secondary">/</span>
                    <span class="font-bold text-kostay-tertiary truncate">@yield('breadcrumb', $defaultBreadcrumb)</span>
                </nav>
            </div>

            <!-- Tenant Profile (Pojok Kanan Atas) -->
            <a href="{{ route('tenant.profile.index') }}"
               title="Profil Penghuni"
               class="group flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl border transition-colors shrink-0 {{ $isProfil ? 'bg-kostay-primary/15 border-kostay-primary/40' : 'border-transparent hover:bg-kostay-card hover:border-kostay-cardBorder' }}">
                <div class="w-9 h-9 rounded-full bg-kostay-card text-kostay-tertiary flex items-center justify-center font-extrabold text-xs shrink-0 ring-2 ring-kostay-primary/60 group-hover:ring-kostay-primary transition-all">
                    {{ $initials ?: 'P' }}
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-xs font-bold text-kostay-tertiary group-hover:text-kostay-primary transition-colors">{{ $user->name }}</p>
                    <p class="text-[11px] font-medium text-kostay-secondaryLight mt-0.5">
                        @if ($room)
                            Kamar {{ $room->room_number }} &middot; {{ $room->room_type }}
                        @else
                            Penghuni Kost
                        @endif
                    </p>
                </div>
            </a>
        </header>

        <!-- Page Body -->
        <main class="flex-1 p-5 sm:p-7 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
            @if (session('success'))
                <div class="p-4 rounded-xl bg-kostay-secondary/15 border border-kostay-secondary/40 text-kostay-tertiary text-sm flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-kostay-subtext hover:text-white cursor-pointer">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm flex items-center justify-between gap-3">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-300/70 hover:text-white cursor-pointer">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>&bull; {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Reusable Payment Proof Upload Modal -->
    <div id="paymentModal"
         onclick="if (event.target === this) closePaymentModal()"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div class="bg-kostay-card border border-kostay-cardBorder rounded-2xl w-full max-w-md max-h-[92vh] overflow-y-auto shadow-2xl shadow-black/60">
            <!-- Header -->
            <div class="px-6 pt-6 pb-2 flex items-center justify-between gap-3">
                <h3 class="text-lg font-extrabold text-white tracking-tight">Kirim Bukti Pembayaran</h3>
                <button type="button"
                        onclick="closePaymentModal()"
                        aria-label="Tutup modal pembayaran"
                        class="p-1.5 rounded-lg text-kostay-subtext hover:text-white hover:bg-kostay-surface transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @if ($unpaidInvoices->isNotEmpty())
                @php
                    $firstUnpaid = $unpaidInvoices->first();
                    $firstUnpaidLabel = $firstUnpaid->invoice_code . ' — Rp ' . number_format($firstUnpaid->amount_due, 0, ',', '.');
                @endphp
                <form id="paymentModalForm" action="{{ route('tenant.invoices.pay', $firstUnpaid) }}" method="POST" enctype="multipart/form-data" class="p-6 pt-4 space-y-4">
                    @csrf

                    <!-- 1. Tagihan -->
                    <div>
                        <label for="paymentInvoiceSelect" class="block text-sm font-bold text-kostay-tertiary mb-2">Tagihan</label>

                        <div id="paymentInvoiceStaticBox" class="w-full px-4 py-3 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-sm font-bold text-white">
                            {{ $firstUnpaidLabel }}
                        </div>

                        <div id="paymentInvoiceSelectWrapper" class="relative hidden">
                            <select
                                id="paymentInvoiceSelect"
                                onchange="updatePaymentAction(this)"
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-sm font-bold text-white focus:outline-none focus:border-kostay-primary focus:ring-1 focus:ring-kostay-primary transition-colors cursor-pointer"
                            >
                                @foreach ($unpaidInvoices as $inv)
                                    @php
                                        $invLabel = $inv->invoice_code . ' — Rp ' . number_format($inv->amount_due, 0, ',', '.');
                                    @endphp
                                    <option
                                        value="{{ $inv->id }}"
                                        data-action="{{ route('tenant.invoices.pay', $inv) }}"
                                        data-label="{{ $invLabel }}"
                                    >
                                        {{ $invLabel }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="w-4 h-4 text-kostay-subtext pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- 2. Metode Pembayaran (Transfer Bank & QRIS saja) -->
                    <div class="space-y-2.5">
                        <label for="payment_method" class="block text-sm font-bold text-kostay-tertiary">Metode Pembayaran</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-kostay-primary">
                                <!-- Bank Icon -->
                                <svg id="iconTransferBank" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 10h18M4 10l8-6 8 6M6 10v7m4-7v7m4-7v7m4-7v7M3 20h18M4 17h16"/>
                                </svg>
                                <!-- QRIS Icon -->
                                <svg id="iconQris" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m2 0h2m-6-3v2m4 2v2m-2 2h2"/>
                                </svg>
                            </span>
                            <select
                                id="payment_method"
                                name="payment_method"
                                onchange="updatePaymentMethodIcon(this.value)"
                                required
                                class="w-full appearance-none pl-11 pr-10 py-3 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm font-medium text-white focus:outline-none focus:border-kostay-primary focus:ring-1 focus:ring-kostay-primary transition-colors cursor-pointer"
                            >
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                            <svg class="w-4 h-4 text-kostay-subtext pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>

                        <!-- Info Rekening Transfer Bank: BCA (8172-9634-5677) -->
                        <div id="modalTransferBankInfo" class="px-4 py-3 rounded-xl bg-kostay-surface border border-kostay-cardBorder flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30">
                                        BCA
                                    </span>
                                    <span class="text-xs font-semibold text-kostay-subtext">Rekening Pembayaran koStay</span>
                                </div>
                                <p class="font-mono text-sm font-extrabold text-kostay-tertiary tracking-wide mt-1">
                                    BCA (8172-9634-5677)
                                </p>
                            </div>
                            <button
                                type="button"
                                onclick="copyBcaAccountNumber('817296345677', this)"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold bg-kostay-card hover:bg-kostay-cardHover text-kostay-primary border border-kostay-cardBorder transition-colors shrink-0 cursor-pointer"
                            >
                                Salin
                            </button>
                        </div>

                        <!-- Info Gambar QRIS koStay -->
                        <div id="modalQrisInfo" class="hidden p-3.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder space-y-2.5 text-center">
                            <div class="flex items-center justify-between gap-2 text-left">
                                <span class="text-xs font-bold text-kostay-tertiary">Scan QRIS koStay</span>
                                <a
                                    href="{{ asset('images/payments/qris-kostay.jpg') }}"
                                    download="QRIS-koStay.jpg"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-kostay-card hover:bg-kostay-cardHover text-kostay-primary border border-kostay-cardBorder transition-colors"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <span>Unduh QRIS</span>
                                </a>
                            </div>
                            <a href="{{ asset('images/payments/qris-kostay.jpg') }}" target="_blank" title="Klik untuk memperbesar QRIS" class="block">
                                <img
                                    src="{{ asset('images/payments/qris-kostay.jpg') }}"
                                    alt="QRIS koStay"
                                    class="w-full max-w-[230px] mx-auto rounded-xl object-contain bg-white p-1.5 shadow-md"
                                >
                            </a>
                        </div>
                    </div>

                    <!-- 3. Tanggal Bayar -->
                    <div>
                        <label for="payment_date" class="block text-sm font-bold text-kostay-tertiary mb-2">Tanggal Bayar</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-kostay-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input
                                id="payment_date"
                                name="payment_date"
                                type="date"
                                value="{{ now()->format('Y-m-d') }}"
                                required
                                class="w-full pl-11 pr-4 py-3 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm font-medium text-white focus:outline-none focus:border-kostay-primary focus:ring-1 focus:ring-kostay-primary transition-colors [color-scheme:dark]"
                            >
                        </div>
                    </div>

                    <!-- 4. Choose File (Dashed Dropzone) -->
                    <div>
                        <label for="proof_file" class="block text-sm font-bold text-kostay-tertiary mb-2">Choose File</label>
                        <label
                            id="paymentProofDropzone"
                            for="proof_file"
                            class="flex items-center justify-center gap-2.5 w-full px-4 py-3.5 rounded-xl border-2 border-dashed border-kostay-cardBorder hover:border-kostay-primary/70 bg-kostay-neutral/60 cursor-pointer transition-all"
                        >
                            <input
                                id="proof_file"
                                name="proof_file"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required
                                class="sr-only"
                                onchange="handlePaymentProofChange(this)"
                            >
                            <svg class="w-5 h-5 text-kostay-subtext shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v10"/>
                            </svg>
                            <span id="paymentProofLabel" class="text-sm font-medium text-kostay-subtext truncate">
                                Pilih file (JPG, PNG, PDF maks. 4MB)
                            </span>
                        </label>
                    </div>

                    <!-- 5. Submit Button -->
                    <div class="pt-1.5">
                        <button type="submit" class="w-full py-3.5 px-5 rounded-xl text-sm font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-lg shadow-kostay-primary/20 transition-all cursor-pointer">
                            Kirim Bukti
                        </button>
                    </div>
                </form>
            @else
                <div class="p-6 pt-4 text-center space-y-4">
                    <div class="w-12 h-12 rounded-full bg-kostay-secondary/20 text-kostay-secondaryLight flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">Tidak Ada Tagihan Belum Lunas</p>
                        <p class="text-xs text-kostay-subtext mt-1">Semua tagihan sewa Anda saat ini sudah dibayar atau sedang dalam proses verifikasi.</p>
                    </div>
                    <button type="button" onclick="closePaymentModal()" class="w-full py-3 rounded-xl text-xs font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral cursor-pointer transition-colors">
                        Tutup
                    </button>
                </div>
            @endif
        </div>
    </div>

    <script>
        function toggleSidebar(open) {
            const sidebar = document.getElementById('tenantSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function openPaymentModal(invoiceId = null) {
            const modal = document.getElementById('paymentModal');
            const select = document.getElementById('paymentInvoiceSelect');
            const selectWrapper = document.getElementById('paymentInvoiceSelectWrapper');
            const staticBox = document.getElementById('paymentInvoiceStaticBox');

            if (select) {
                if (invoiceId) {
                    select.value = String(invoiceId);
                    updatePaymentAction(select);
                    if (staticBox && selectWrapper) {
                        staticBox.classList.remove('hidden');
                        selectWrapper.classList.add('hidden');
                    }
                } else {
                    updatePaymentAction(select);
                    const hasMultiple = select.options.length > 1;
                    if (staticBox && selectWrapper) {
                        staticBox.classList.toggle('hidden', hasMultiple);
                        selectWrapper.classList.toggle('hidden', !hasMultiple);
                    }
                }
            }

            const methodSelect = document.getElementById('payment_method');
            if (methodSelect) {
                updatePaymentMethodIcon(methodSelect.value);
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closePaymentModal() {
            const modal = document.getElementById('paymentModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function updatePaymentAction(selectEl) {
            const form = document.getElementById('paymentModalForm');
            const staticBox = document.getElementById('paymentInvoiceStaticBox');
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            if (form && selectedOption) {
                form.action = selectedOption.dataset.action;
                if (staticBox) {
                    staticBox.textContent = selectedOption.dataset.label;
                }
            }
        }

        function updatePaymentMethodIcon(method) {
            const bankIcon = document.getElementById('iconTransferBank');
            const qrisIcon = document.getElementById('iconQris');
            const bankInfo = document.getElementById('modalTransferBankInfo');
            const qrisInfo = document.getElementById('modalQrisInfo');
            const isQris = method === 'QRIS';

            if (bankIcon && qrisIcon) {
                bankIcon.classList.toggle('hidden', isQris);
                qrisIcon.classList.toggle('hidden', !isQris);
            }

            if (bankInfo && qrisInfo) {
                bankInfo.classList.toggle('hidden', isQris);
                qrisInfo.classList.toggle('hidden', !isQris);
            }
        }

        function copyBcaAccountNumber(accountDigits, btnEl) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(accountDigits);
            }
            const original = btnEl.textContent.trim();
            btnEl.textContent = 'Tersalin!';
            setTimeout(() => {
                btnEl.textContent = original;
            }, 1500);
        }

        function handlePaymentProofChange(input) {
            const label = document.getElementById('paymentProofLabel');
            const dropzone = document.getElementById('paymentProofDropzone');
            if (!label || !dropzone) return;

            if (input.files && input.files.length > 0) {
                label.textContent = input.files[0].name;
                label.classList.remove('text-kostay-subtext');
                label.classList.add('text-white', 'font-semibold');
                dropzone.classList.add('border-kostay-primary/70', 'bg-kostay-surface/60');
            } else {
                label.textContent = 'Pilih file (JPG, PNG, PDF maks. 4MB)';
                label.classList.add('text-kostay-subtext');
                label.classList.remove('text-white', 'font-semibold');
                dropzone.classList.remove('border-kostay-primary/70', 'bg-kostay-surface/60');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const params = new URLSearchParams(window.location.search);
            const autoPayId = params.get('bayar');
            if (autoPayId && document.getElementById('paymentModalForm')) {
                openPaymentModal(autoPayId);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
