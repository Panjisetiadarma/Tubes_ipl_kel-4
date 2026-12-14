@php
    $isVerifiedPaid = ($status === 'Lunas') && !($isDemoMode ?? false);
    $isWaitingVerification = ($status === 'Menunggu Verifikasi') && !($isDemoMode ?? false);

    $receiptBadgeText = match (true) {
        $isVerifiedPaid => 'LUNAS & TERVERIFIKASI',
        $isWaitingVerification => 'MENUNGGU VERIFIKASI ADMIN',
        ($isDemoMode ?? false) => 'CONTOH STRUK HASIL AKHIR',
        default => 'PRATINJAU STRUK (BELUM LUNAS)',
    };

    $receiptBadgeClass = match (true) {
        $isVerifiedPaid => 'bg-kostay-secondary/20 text-kostay-secondaryLight border-kostay-secondary/45',
        $isWaitingVerification => 'bg-kostay-primary/15 text-kostay-primary border-kostay-primary/35',
        default => 'bg-kostay-surface text-kostay-tertiary border-kostay-cardBorder',
    };
@endphp

<div id="struk-akhir" class="receipt-printable bg-kostay-card border border-kostay-cardBorder rounded-2xl overflow-hidden shadow-xl shadow-black/25">
    <!-- Top Accent Strip -->
    <div class="h-1.5 w-full bg-gradient-to-r from-kostay-primary via-kostay-tertiary to-kostay-secondary"></div>

    <!-- Header Struk -->
    <div class="p-6 sm:p-8 border-b border-dashed border-kostay-cardBorder flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-kostay-primary flex items-center justify-center text-kostay-neutral shadow-md shadow-kostay-primary/20 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-extrabold text-white tracking-tight">koStay</h2>
                    <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-0.5 rounded bg-kostay-surface text-kostay-secondaryLight border border-kostay-cardBorder">
                        Struk Resmi
                    </span>
                </div>
                <p class="text-xs text-kostay-subtext mt-0.5">Jl. Terusan Jenderal Sudirman, Cimahi, Jawa Barat</p>
            </div>
        </div>

        <div class="sm:text-right space-y-1.5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wide border {{ $receiptBadgeClass }}">
                @if ($isVerifiedPaid)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @endif
                <span>{{ $receiptBadgeText }}</span>
            </span>
            <p class="text-xs font-mono text-kostay-tertiary">No. Struk: {{ $receiptCode }}</p>
        </div>
    </div>

    <!-- Detail Penghuni & Transaksi -->
    <div class="p-6 sm:p-8 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="p-4 rounded-2xl bg-kostay-surface/80 border border-kostay-cardBorder space-y-2.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-primary">Informasi Penghuni</p>
                <div class="grid grid-cols-2 gap-y-2 text-xs">
                    <span class="text-kostay-subtext">Nama Penghuni</span>
                    <span class="font-semibold text-white text-right">{{ $tenantName }}</span>

                    <span class="text-kostay-subtext">Email Akun</span>
                    <span class="font-medium text-kostay-tertiary text-right truncate">{{ $tenantEmail }}</span>

                    <span class="text-kostay-subtext">No. Telepon</span>
                    <span class="font-medium text-kostay-tertiary text-right">{{ $tenantPhone ?: '-' }}</span>

                    <span class="text-kostay-subtext">Unit Kamar</span>
                    <span class="font-semibold text-kostay-secondaryLight text-right">Kamar {{ $roomNumber }} &middot; {{ $roomType }}</span>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-kostay-surface/80 border border-kostay-cardBorder space-y-2.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Detail Transaksi</p>
                <div class="grid grid-cols-2 gap-y-2 text-xs">
                    <span class="text-kostay-subtext">Kode Tagihan</span>
                    <span class="font-mono font-bold text-white text-right">{{ $invoiceCode }}</span>

                    <span class="text-kostay-subtext">Periode Sewa</span>
                    <span class="font-semibold text-kostay-tertiary text-right">{{ $periodLabel }}</span>

                    <span class="text-kostay-subtext">Metode Pembayaran</span>
                    <span id="receiptPaymentMethodText" class="font-semibold text-kostay-primary text-right">{{ $paymentMethodLabel }}</span>

                    <span class="text-kostay-subtext">Tanggal Bayar</span>
                    <span class="font-medium text-white text-right">{{ $paymentDateLabel }}</span>
                </div>
            </div>
        </div>

        <!-- Tabel Rincian Struk -->
        <div class="rounded-2xl bg-kostay-surface/70 border border-kostay-cardBorder overflow-hidden">
            <div class="px-5 py-3 bg-kostay-surface border-b border-kostay-cardBorder flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-kostay-subtext">
                <span>Rincian Pembayaran</span>
                <span>Nominal</span>
            </div>

            <div class="p-5 space-y-3 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="font-semibold text-white">Sewa Kamar {{ $roomNumber }} ({{ $roomType }})</p>
                        <p class="text-xs text-kostay-subtext">Periode {{ $periodLabel }} &middot; Tenggat {{ $dueDateLabel }}</p>
                    </div>
                    <span class="font-semibold text-kostay-tertiary tabular-nums">
                        Rp {{ number_format($roomMonthlyPrice, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex items-center justify-between gap-4 text-xs sm:text-sm">
                    <span class="text-kostay-subtext">Layanan Wi-Fi 512 Mbps &amp; Kebersihan Area Umum</span>
                    <span class="font-medium text-kostay-secondaryLight">Termasuk (Rp 0)</span>
                </div>

                @if (abs($extraAdjustment) > 0.01)
                    <div class="flex items-center justify-between gap-4 text-xs sm:text-sm">
                        <span class="text-kostay-subtext">Penyesuaian / Biaya Tambahan</span>
                        <span class="font-semibold text-white tabular-nums">
                            Rp {{ number_format($extraAdjustment, 0, ',', '.') }}
                        </span>
                    </div>
                @endif

                <div class="pt-3.5 mt-3.5 border-t border-dashed border-kostay-cardBorder flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs uppercase tracking-wider font-bold text-kostay-subtext">
                            {{ $isVerifiedPaid ? 'Total Telah Dibayar' : 'Total Tagihan' }}
                        </p>
                        <p class="text-[11px] text-kostay-subtext mt-0.5">
                            Diverifikasi oleh: <span class="text-kostay-tertiary font-semibold">{{ $isVerifiedPaid ? $verifierName : 'Menunggu Verifikasi Pengelola' }}</span>
                        </p>
                    </div>
                    <p class="text-2xl font-extrabold text-kostay-primary tabular-nums">
                        Rp {{ number_format($totalAmount, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer Struk & Tombol Cetak -->
        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3 text-xs text-kostay-subtext">
                <div class="w-9 h-9 rounded-xl bg-kostay-surface border border-kostay-cardBorder flex items-center justify-center text-kostay-secondaryLight shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-kostay-tertiary">Validasi Digital koStay</p>
                    <p class="text-[11px] text-kostay-subtext">
                        @if ($isVerifiedPaid)
                            Struk ini sah sebagai bukti pelunasan sewa kamar resmi.
                        @else
                            Struk akan berubah menjadi resmi &amp; terverifikasi setelah admin mengonfirmasi pembayaran.
                        @endif
                    </p>
                </div>
            </div>

            <div class="no-print flex flex-wrap items-center gap-2.5">
                @if (!empty($proofUrl))
                    <a
                        href="{{ $proofUrl }}"
                        target="_blank"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-secondaryLight border border-kostay-cardBorder transition-colors"
                    >
                        <span>Lihat Bukti</span>
                    </a>
                @endif

                @if (!empty($standaloneReceiptUrl) && !request()->routeIs('tenant.invoices.receipt'))
                    <a
                        href="{{ $standaloneReceiptUrl }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-tertiary border border-kostay-cardBorder transition-colors"
                    >
                        <span>Buka Mode Struk</span>
                    </a>
                @endif

                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-md shadow-kostay-primary/20 transition-all cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Cetak / Simpan Struk</span>
                </button>
            </div>
        </div>
    </div>
</div>
