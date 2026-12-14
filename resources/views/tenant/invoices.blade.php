@extends('layouts.tenant')

@section('title', 'Tagihan Sewa')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Daftar Tagihan Sewa</h1>
            <p class="text-xs text-kostay-subtext mt-1">Pantau rincian tagihan bulanan, unggah bukti pembayaran, dan cek status verifikasi.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a
                href="{{ route('tenant.payments.guide') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-tertiary border border-kostay-cardBorder transition-colors"
            >
                <svg class="w-4 h-4 text-kostay-secondaryLight" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <span>Metode &amp; Contoh Bayar</span>
            </a>

            @if ($unpaidInvoicesCount > 0)
                <button
                    type="button"
                    onclick="openPaymentModal()"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-md shadow-kostay-primary/20 transition-all cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <span>Unggah Bukti Bayar</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Summary Strip -->
    <section class="bg-kostay-card border border-kostay-cardBorder rounded-2xl overflow-hidden shadow-lg shadow-black/20">
        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-kostay-cardBorder">
            <div class="p-5 sm:px-6">
                <p class="text-xs font-medium text-kostay-subtext">Total Belum Dibayar</p>
                <p class="text-2xl font-extrabold text-kostay-tertiary mt-1.5">
                    Rp {{ number_format($summary['unpaid_total'], 0, ',', '.') }}
                </p>
                <p class="text-xs text-rose-300 mt-1">{{ $summary['unpaid_count'] }} tagihan aktif</p>
            </div>
            <div class="p-5 sm:px-6">
                <p class="text-xs font-medium text-kostay-subtext">Menunggu Verifikasi</p>
                <p class="text-2xl font-extrabold text-kostay-primary mt-1.5">{{ $summary['pending_count'] }}</p>
                <p class="text-xs text-kostay-subtext mt-1">Sedang diperiksa pengelola</p>
            </div>
            <div class="p-5 sm:px-6">
                <p class="text-xs font-medium text-kostay-subtext">Tagihan Lunas</p>
                <p class="text-2xl font-extrabold text-kostay-secondaryLight mt-1.5">{{ $summary['paid_count'] }}</p>
                <p class="text-xs text-kostay-subtext mt-1">Riwayat pembayaran terverifikasi</p>
            </div>
        </div>
    </section>

    <!-- Search & Filter Bar (Styled like Image 2 Search Input) -->
    <form method="GET" action="{{ route('tenant.invoices.index') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <svg class="w-4 h-4 text-kostay-subtext absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari kode tagihan (misal: INV-202611-0001)..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-kostay-card border border-kostay-cardBorder text-sm text-white placeholder-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors"
            >
        </div>

        <select
            name="status"
            onchange="this.form.submit()"
            class="px-4 py-2.5 rounded-xl bg-kostay-card border border-kostay-cardBorder text-sm text-kostay-tertiary focus:outline-none focus:border-kostay-primary"
        >
            <option value="">Semua Status</option>
            <option value="Belum Lunas" @selected($statusFilter === 'Belum Lunas')>Belum Lunas</option>
            <option value="Menunggu Verifikasi" @selected($statusFilter === 'Menunggu Verifikasi')>Menunggu Verifikasi</option>
            <option value="Lunas" @selected($statusFilter === 'Lunas')>Lunas</option>
        </select>

        <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-tertiary border border-kostay-cardBorder transition-colors cursor-pointer">
            Cari
        </button>
    </form>

    <!-- Invoices List -->
    <section class="bg-kostay-card border border-kostay-cardBorder rounded-2xl overflow-hidden shadow-lg shadow-black/20">
        @if ($invoices->isEmpty())
            <div class="p-12 text-center space-y-2">
                <p class="text-sm font-bold text-white">Tidak ada tagihan ditemukan</p>
                <p class="text-xs text-kostay-subtext">Coba ubah filter status atau kata kunci pencarian Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-kostay-cardBorder text-[11px] font-semibold uppercase tracking-wider text-kostay-subtext bg-kostay-surface/60">
                            <th class="px-6 py-3.5">Kode &amp; Periode</th>
                            <th class="px-6 py-3.5">Kamar</th>
                            <th class="px-6 py-3.5">Jatuh Tempo</th>
                            <th class="px-6 py-3.5">Nominal</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-kostay-cardBorder/80 text-sm">
                        @foreach ($invoices as $invoice)
                            @php
                                $periodText = \Carbon\Carbon::create($invoice->period_year, $invoice->period_month, 1)->locale('id')->translatedFormat('F Y');
                                $latestPayment = $invoice->payments->sortByDesc('payment_date')->first();

                                $badgeClass = match ($invoice->status) {
                                    'Belum Lunas' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                                    'Menunggu Verifikasi' => 'bg-kostay-primary/15 text-kostay-primary border-kostay-primary/30',
                                    default => 'bg-kostay-secondary/20 text-kostay-secondaryLight border-kostay-secondary/40',
                                };
                            @endphp
                            <tr class="hover:bg-kostay-surface/40 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-white">{{ $invoice->invoice_code }}</p>
                                    <p class="text-xs text-kostay-subtext mt-0.5">{{ $periodText }}</p>
                                </td>
                                <td class="px-6 py-4 text-kostay-tertiary">
                                    Kamar {{ $invoice->contract?->room?->room_number ?? '-' }}
                                    <span class="block text-xs text-kostay-subtext">{{ $invoice->contract?->room?->room_type ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 text-kostay-subtext">
                                    {{ $invoice->due_date->locale('id')->translatedFormat('j M Y') }}
                                </td>
                                <td class="px-6 py-4 font-bold text-kostay-tertiary">
                                    Rp {{ number_format($invoice->amount_due, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                        {{ $invoice->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                        <a
                                            href="{{ route('tenant.invoices.show', $invoice) }}"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-kostay-surface hover:bg-kostay-cardHover border border-kostay-cardBorder text-kostay-tertiary transition-colors"
                                        >
                                            <span>{{ $invoice->status === 'Lunas' ? 'Detail & Struk' : 'Detail & Metode' }}</span>
                                        </a>

                                        @if ($invoice->status === 'Belum Lunas')
                                            <button
                                                type="button"
                                                onclick="openPaymentModal({{ $invoice->id }})"
                                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral transition-colors cursor-pointer"
                                            >
                                                <span>Bayar</span>
                                                <span aria-hidden="true">&rarr;</span>
                                            </button>
                                        @elseif ($latestPayment)
                                            <a
                                                href="{{ asset('storage/' . $latestPayment->proof_file) }}"
                                                target="_blank"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold border border-kostay-cardBorder text-kostay-secondaryLight hover:border-kostay-secondary hover:text-white transition-colors"
                                            >
                                                <span>Lihat Bukti</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
