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
    <div id="paymentModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div class="bg-kostay-card border border-kostay-cardBorder rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-kostay-cardBorder flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white">Kirim Bukti Pembayaran</h3>
                    <p id="paymentModalSubtitle" class="text-xs text-kostay-subtext mt-0.5">Unggah bukti transfer bank atau scan QRIS koStay Anda</p>
                </div>
                <button type="button" onclick="closePaymentModal()" class="p-1.5 rounded-lg text-kostay-subtext hover:text-white hover:bg-kostay-surface cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @if ($unpaidInvoices->isNotEmpty())
                <form id="paymentModalForm" action="{{ route('tenant.invoices.pay', $unpaidInvoices->first()) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf

                    <div>
                        <label for="paymentInvoiceSelect" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Tagihan yang Dibayar</label>
                        <select
                            id="paymentInvoiceSelect"
                            onchange="updatePaymentAction(this)"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary"
                        >
                            @foreach ($unpaidInvoices as $inv)
                                <option
                                    value="{{ $inv->id }}"
                                    data-action="{{ route('tenant.invoices.pay', $inv) }}"
                                    data-label="{{ $inv->invoice_code }} — Rp {{ number_format($inv->amount_due, 0, ',', '.') }}"
                                >
                                    {{ $inv->invoice_code }} (Rp {{ number_format($inv->amount_due, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="payment_method" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Metode Bayar</label>
                            <select
                                id="payment_method"
                                name="payment_method"
                                onchange="toggleModalQrisPreview(this.value)"
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary"
                            >
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>

                        <div>
                            <label for="payment_date" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Tanggal Bayar</label>
                            <input
                                id="payment_date"
                                name="payment_date"
                                type="date"
                                value="{{ now()->format('Y-m-d') }}"
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary"
                            >
                        </div>
                    </div>

                    <div id="modalQrisPreview" class="hidden p-3 rounded-xl bg-kostay-surface border border-kostay-secondary/40 flex items-center gap-3.5">
                        <img
                            src="{{ asset('images/payments/qris-kostay.jpg') }}"
                            alt="QRIS koStay"
                            class="w-20 h-24 rounded-lg object-cover border border-kostay-cardBorder bg-white shrink-0"
                        >
                        <div class="min-w-0 text-xs space-y-1">
                            <p class="font-bold text-kostay-tertiary">QRIS koStay (NMID: ID1026612122451)</p>
                            <p class="text-[11px] text-kostay-subtext leading-relaxed">Satu QRIS untuk semua — scan via aplikasi berlogo QRIS (e-wallet atau m-Banking).</p>
                            <a href="{{ route('tenant.payments.guide') }}" class="inline-block text-[11px] font-semibold text-kostay-primary hover:underline">
                                Perbesar QRIS &rarr;
                            </a>
                        </div>
                    </div>

                    <div>
                        <label for="proof_file" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Bukti Pembayaran (JPG, PNG, PDF maks. 4MB)</label>
                        <input
                            id="proof_file"
                            name="proof_file"
                            type="file"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required
                            class="w-full text-xs text-kostay-subtext file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-kostay-surface file:text-kostay-primary hover:file:bg-kostay-cardHover border border-kostay-cardBorder rounded-xl bg-kostay-neutral p-1.5 cursor-pointer"
                        >
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2.5">
                        <button type="button" onclick="closePaymentModal()" class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-kostay-surface text-kostay-subtext hover:text-white border border-kostay-cardBorder cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-md shadow-kostay-primary/20 cursor-pointer">
                            Kirim Bukti
                        </button>
                    </div>
                </form>
            @else
                <div class="p-6 text-center space-y-4">
                    <div class="w-12 h-12 rounded-full bg-kostay-secondary/20 text-kostay-secondaryLight flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">Tidak Ada Tagihan Belum Lunas</p>
                        <p class="text-xs text-kostay-subtext mt-1">Semua tagihan sewa Anda saat ini sudah dibayar atau sedang dalam proses verifikasi.</p>
                    </div>
                    <button type="button" onclick="closePaymentModal()" class="px-5 py-2 rounded-xl text-xs font-bold bg-kostay-primary text-kostay-neutral cursor-pointer">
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

            if (select && invoiceId) {
                select.value = String(invoiceId);
                updatePaymentAction(select);
            } else if (select) {
                updatePaymentAction(select);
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
            const subtitle = document.getElementById('paymentModalSubtitle');
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            if (form && selectedOption) {
                form.action = selectedOption.dataset.action;
                subtitle.textContent = selectedOption.dataset.label;
            }
        }

        function toggleModalQrisPreview(method) {
            const preview = document.getElementById('modalQrisPreview');
            if (!preview) return;
            preview.classList.toggle('hidden', method !== 'QRIS');
        }
    </script>

    @stack('scripts')
</body>
</html>
