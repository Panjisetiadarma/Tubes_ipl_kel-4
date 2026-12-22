@extends('layouts.tenant')

@section('title', 'Profil Penghuni')
@section('breadcrumb', 'Profil')

@section('content')
    @php
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'P';

        $facilitiesList = $room && $room->facilities
            ? collect(explode(',', $room->facilities))->map(fn ($item) => trim($item))->filter()->values()
            : collect(['Kamar Mandi Dalam', 'Mini Dapur', 'Exhaust Blower', 'WiFi 512 Mbps']);

        $featuredPeriodLabel = $featuredInvoice
            ? \Carbon\Carbon::create($featuredInvoice->period_year, $featuredInvoice->period_month, 1)->locale('id')->translatedFormat('F Y')
            : null;

        $rawOwnerPhone = preg_replace('/\D+/', '', (string) ($ownerPhone ?? '081234567890'));
        if (str_starts_with($rawOwnerPhone, '0')) {
            $ownerWaNumber = '62' . substr($rawOwnerPhone, 1);
        } elseif (str_starts_with($rawOwnerPhone, '62')) {
            $ownerWaNumber = $rawOwnerPhone;
        } else {
            $ownerWaNumber = '62' . $rawOwnerPhone;
        }

        $roomLabel = $room ? "Kamar {$room->room_number}" : 'Penghuni koStay';
        $ownerWaMessage = "Halo Ibu Kost koStay, saya {$user->name} ({$roomLabel}). Saya ingin menanyakan informasi terkait hunian saya.";
        $ownerWaUrl = 'https://wa.me/' . $ownerWaNumber . '?text=' . rawurlencode($ownerWaMessage);

        $hasProfileErrors = $errors->hasAny(['name', 'email', 'phone_number']);
        $hasPasswordErrors = $errors->hasAny(['current_password', 'new_password', 'new_password_confirmation']);
    @endphp

    <!-- Page Header -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-kostay-tertiary tracking-tight">
                Profil Penghuni &amp; Informasi Hunian
            </h1>
            <p class="text-xs sm:text-sm text-kostay-subtext mt-1">
                Kelola data pribadi, keamanan kata sandi, detail kontrak sewa aktif, tagihan berjalan, serta riwayat kuitansi &amp; keluhan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-center">
            <button type="button"
                    onclick="openTenantProfileModal('profile')"
                    class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-kostay-card border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary hover:border-kostay-primary/60 hover:text-kostay-primary transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Ubah Data</span>
            </button>

            <a href="{{ $ownerWaUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-kostay-card border border-kostay-secondary/40 text-xs font-bold text-kostay-secondaryLight hover:bg-kostay-secondary/15 hover:text-kostay-tertiary transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <span>Hubungi Ibu Kost</span>
            </a>
        </div>
    </section>

    <!-- 2-COLUMN DESKTOP GRID -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- LEFT COLUMN (7 cols) -->
        <div class="lg:col-span-7 space-y-5">

            <!-- Kartu Identitas Utama Penghuni -->
            <article class="bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-5">
                    <div class="flex items-center gap-4">
                        <div class="relative shrink-0">
                            <div class="w-16 h-16 sm:w-18 sm:h-18 rounded-2xl bg-gradient-to-br from-kostay-primary to-kostay-secondary p-0.5 shadow-lg shadow-kostay-primary/15">
                                <div class="w-full h-full rounded-[14px] bg-kostay-surface flex items-center justify-center text-xl font-extrabold text-kostay-primary">
                                    {{ $initials }}
                                </div>
                            </div>
                            <span class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-kostay-secondary border-2 border-kostay-card flex items-center justify-center" title="Akun Aktif">
                                <svg class="w-3 h-3 text-kostay-neutral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg sm:text-xl font-extrabold text-kostay-tertiary truncate">
                                    {{ $user->name }}
                                </h2>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30">
                                    @if ($room)
                                        Penghuni Kamar {{ $room->room_number }}
                                    @else
                                        Penghuni Kost
                                    @endif
                                </span>
                            </div>
                            <p class="text-xs text-kostay-subtext mt-1.5">
                                Akun Penghuni <span class="text-kostay-tertiary font-semibold">Kost koStay</span>
                                @if ($user->created_at)
                                    &middot; Terdaftar {{ $user->created_at->locale('id')->translatedFormat('M Y') }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-start">
                        <button type="button"
                                onclick="openTenantProfileModal('security')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-subtext hover:border-kostay-secondary hover:text-kostay-tertiary transition-colors cursor-pointer shrink-0">
                            <svg class="w-3.5 h-3.5 text-kostay-secondaryLight" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <span>Keamanan</span>
                        </button>
                        <button type="button"
                                onclick="openTenantProfileModal('profile')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary hover:border-kostay-primary/60 hover:text-kostay-primary transition-colors cursor-pointer shrink-0">
                            <svg class="w-3.5 h-3.5 text-kostay-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                            <span>Ubah Data</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-4 border-t border-kostay-cardBorder">
                    <div class="bg-kostay-surface rounded-xl p-3.5 border border-kostay-cardBorder">
                        <p class="text-[11px] text-kostay-subtext flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-kostay-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Email Akun
                        </p>
                        <p class="text-xs sm:text-sm font-bold text-kostay-tertiary mt-1.5 truncate" title="{{ $user->email }}">
                            {{ $user->email }}
                        </p>
                    </div>

                    <div class="bg-kostay-surface rounded-xl p-3.5 border border-kostay-cardBorder">
                        <p class="text-[11px] text-kostay-subtext flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-kostay-secondaryLight shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            No. HP / WhatsApp
                        </p>
                        <p class="text-xs sm:text-sm font-bold text-kostay-tertiary mt-1.5 tabular-nums">
                            {{ $user->phone_number ?: '-' }}
                        </p>
                    </div>

                    <div class="bg-kostay-surface rounded-xl p-3.5 border border-kostay-cardBorder">
                        <p class="text-[11px] text-kostay-subtext flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-kostay-secondaryLight shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Status Akun
                        </p>
                        <p class="text-xs sm:text-sm font-bold text-kostay-secondaryLight mt-1.5">
                            Aktif &amp; Terdaftar
                        </p>
                    </div>
                </div>
            </article>

            <!-- Kartu Kamar & Kontrak Sewa Aktif -->
            <article class="bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-kostay-primary/15 border border-kostay-primary/30 flex items-center justify-center text-kostay-primary shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-kostay-tertiary">Kamar &amp; Kontrak Sewa Aktif</h3>
                            <p class="text-xs text-kostay-subtext">
                                @if ($room)
                                    Kamar {{ $room->room_number }} (Tipe {{ $room->room_type }})
                                @else
                                    Belum ada kamar terdaftar
                                @endif
                            </p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $activeContract ? 'bg-kostay-secondary/15 text-kostay-secondaryLight border border-kostay-secondary/30' : 'bg-kostay-surface text-kostay-subtext border border-kostay-cardBorder' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $activeContract ? 'bg-kostay-secondaryLight' : 'bg-kostay-subtext' }}"></span>
                        {{ $activeContract?->status ?? 'Belum Aktif' }}
                    </span>
                </div>

                @if ($room && $activeContract)
                    <div class="bg-kostay-surface border border-kostay-cardBorder rounded-xl p-4 space-y-2.5 text-xs sm:text-sm">
                        <div class="flex items-center justify-between text-kostay-subtext">
                            <span>Tarif Sewa Bulanan ({{ $room->room_type }})</span>
                            <span class="font-semibold text-kostay-tertiary tabular-nums">
                                Rp {{ number_format($room->monthly_price, 0, ',', '.') }}/bulan
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-kostay-subtext">
                            <span>Uang Jaminan / Deposit</span>
                            <span class="font-semibold text-kostay-tertiary tabular-nums">
                                Rp {{ number_format($activeContract->deposit_amount, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="pt-2.5 border-t border-kostay-cardBorder flex items-center justify-between">
                            <span class="font-bold text-kostay-tertiary">Total Tagihan Rutin</span>
                            <span class="text-base font-extrabold text-kostay-primary tabular-nums">
                                Rp {{ number_format($room->monthly_price, 0, ',', '.') }}/bulan
                            </span>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-kostay-subtext mb-2.5">Fasilitas Kamar</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($facilitiesList as $facility)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-medium text-kostay-tertiary">
                                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                                    {{ $facility }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-3 border-t border-kostay-cardBorder flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-xs text-kostay-subtext">
                            Periode Kontrak:
                            <span class="text-kostay-tertiary font-semibold">
                                {{ $activeContract->start_date->locale('id')->translatedFormat('j M Y') }}
                                &ndash;
                                {{ $activeContract->end_date->locale('id')->translatedFormat('j M Y') }}
                            </span>
                        </div>
                        <button type="button"
                                disabled
                                title="Fitur unduh kontrak PDF dijadwalkan pada tahap pengembangan berikutnya"
                                class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-subtext opacity-65 cursor-not-allowed">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Unduh Kontrak PDF (Segera)</span>
                        </button>
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs text-kostay-subtext text-center">
                        Belum ada kontrak kamar aktif yang terhubung ke akun Anda.
                    </div>
                @endif
            </article>
        </div>

        <!-- RIGHT COLUMN (5 cols) -->
        <div class="lg:col-span-5 space-y-5">

            <!-- Kartu Tagihan Berjalan -->
            <article class="bg-kostay-card border border-kostay-primary/40 rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/25">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-kostay-primary/15 border border-kostay-primary/30 flex items-center justify-center text-kostay-primary shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-kostay-tertiary">Tagihan Berjalan</h3>
                            <p class="text-[11px] text-kostay-subtext">
                                {{ $featuredPeriodLabel ? 'Periode ' . $featuredPeriodLabel : 'Belum ada tagihan' }}
                            </p>
                        </div>
                    </div>

                    @if ($featuredInvoice)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $featuredInvoice->status === 'Lunas' ? 'bg-kostay-secondary/15 text-kostay-secondaryLight border border-kostay-secondary/30' : 'bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30' }}">
                            {{ $featuredInvoice->status }}
                        </span>
                    @endif
                </div>

                @if ($featuredInvoice)
                    <div class="bg-kostay-surface border border-kostay-cardBorder rounded-xl p-4 space-y-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-kostay-subtext">Nomor Invoice</span>
                            <span class="font-bold text-kostay-tertiary tabular-nums">{{ $featuredInvoice->invoice_code }}</span>
                        </div>
                        <div class="flex items-baseline justify-between pt-2 border-t border-kostay-cardBorder">
                            <span class="text-xs text-kostay-subtext">Nominal Tagihan</span>
                            <span class="text-2xl font-extrabold text-kostay-primary tabular-nums">
                                Rp {{ number_format($featuredInvoice->amount_due, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-kostay-subtext pt-1">
                            <span>Jatuh Tempo</span>
                            <span class="text-kostay-tertiary font-semibold">
                                {{ $featuredInvoice->due_date->locale('id')->translatedFormat('j M Y') }}
                            </span>
                        </div>
                    </div>

                    @if ($featuredInvoice->status === 'Belum Lunas')
                        <button type="button"
                                onclick="openPaymentModal({{ $featuredInvoice->id }})"
                                class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral text-xs sm:text-sm font-extrabold shadow-md shadow-kostay-primary/20 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span>Kirim Bukti Pembayaran</span>
                        </button>
                    @elseif ($featuredInvoice->status === 'Lunas')
                        <a href="{{ route('tenant.invoices.receipt', $featuredInvoice) }}"
                           class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs sm:text-sm font-bold text-kostay-tertiary hover:border-kostay-primary/60 hover:text-kostay-primary transition-colors">
                            <span>Lihat Struk Pembayaran</span>
                        </a>
                    @else
                        <a href="{{ route('tenant.invoices.index') }}"
                           class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs sm:text-sm font-bold text-kostay-tertiary hover:border-kostay-primary/60 hover:text-kostay-primary transition-colors">
                            <span>Lihat Daftar Tagihan</span>
                        </a>
                    @endif
                @else
                    <div class="bg-kostay-surface border border-kostay-cardBorder rounded-xl p-4 text-xs text-kostay-subtext text-center">
                        Belum ada tagihan sewa yang diterbitkan.
                    </div>
                    <a href="{{ route('tenant.invoices.index') }}"
                       class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary hover:border-kostay-primary/60 hover:text-kostay-primary transition-colors">
                        <span>Buka Halaman Tagihan</span>
                    </a>
                @endif
            </article>

            <!-- Kartu Riwayat Kuitansi & Akses Cepat Keluhan -->
            <article class="bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20 space-y-5">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-kostay-primary/15 border border-kostay-primary/30 flex items-center justify-center text-kostay-primary shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-kostay-tertiary">Riwayat Kuitansi &amp; Keluhan</h3>
                    </div>
                    <a href="{{ route('tenant.invoices.index') }}" class="text-[11px] font-semibold text-kostay-primary hover:text-kostay-primaryHover transition-colors">
                        Semua &rarr;
                    </a>
                </div>

                <!-- Kuitansi Pembayaran Sebelumnya -->
                <div>
                    <p class="text-xs font-semibold text-kostay-subtext mb-2.5">Struk Pembayaran Lunas</p>
                    <div class="space-y-2">
                        @forelse ($paidInvoices as $paid)
                            <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-kostay-surface border border-kostay-cardBorder">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-kostay-tertiary truncate tabular-nums">{{ $paid->invoice_code }}</p>
                                    <p class="text-[11px] text-kostay-subtext">
                                        {{ $paid->due_date->locale('id')->translatedFormat('j M Y') }} &middot; Rp {{ number_format($paid->amount_due, 0, ',', '.') }}
                                    </p>
                                </div>
                                <a href="{{ route('tenant.invoices.receipt', $paid) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-kostay-secondary/15 border border-kostay-secondary/30 text-[11px] font-bold text-kostay-secondaryLight hover:bg-kostay-secondary/25 transition-colors shrink-0">
                                    <span>Lihat Struk</span>
                                </a>
                            </div>
                        @empty
                            <div class="p-3 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs text-kostay-subtext text-center">
                                Belum ada riwayat struk pembayaran lunas.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Ringkasan Tiket Keluhan -->
                <div class="pt-4 border-t border-kostay-cardBorder">
                    <div class="flex items-center justify-between mb-2.5">
                        <p class="text-xs font-semibold text-kostay-subtext">Tiket Keluhan Fasilitas</p>
                        @if ($recentComplaint)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30">
                                {{ $recentComplaint->status }}
                            </span>
                        @endif
                    </div>

                    @if ($recentComplaint)
                        <div class="p-3 rounded-xl bg-kostay-surface border border-kostay-cardBorder mb-3">
                            <p class="text-xs font-bold text-kostay-tertiary truncate">{{ $recentComplaint->title }}</p>
                            <p class="text-[11px] text-kostay-subtext mt-0.5">Status: {{ $recentComplaint->status }}</p>
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs text-kostay-subtext text-center mb-3">
                            Belum ada tiket keluhan yang diajukan.
                        </div>
                    @endif

                    <a href="{{ route('tenant.complaints.index') }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary hover:border-kostay-primary/60 hover:text-kostay-primary transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        <span>Ajukan / Pantau Keluhan Fasilitas</span>
                    </a>
                </div>
            </article>
        </div>
    </section>

    <!-- =========================================================
         MODAL: UBAH DATA PROFIL & KEAMANAN AKUN (2 TAB)
    ========================================================== -->
    <div id="tenantEditProfileModal"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tenantEditProfileModalTitle">
        <div class="w-full max-w-lg bg-kostay-card border border-kostay-cardBorder rounded-2xl shadow-2xl shadow-black/60 overflow-hidden">
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-kostay-surface border-b border-kostay-cardBorder flex items-center justify-between gap-3">
                <div>
                    <h2 id="tenantEditProfileModalTitle" class="text-base font-extrabold text-kostay-tertiary">
                        Ubah Data &amp; Keamanan Akun
                    </h2>
                    <p class="text-[11px] text-kostay-subtext mt-0.5">
                        Perbarui identitas kontak Anda atau ganti kata sandi login portal penghuni.
                    </p>
                </div>
                <button type="button"
                        onclick="closeTenantProfileModal()"
                        class="p-1.5 rounded-lg text-kostay-subtext hover:text-kostay-tertiary hover:bg-kostay-card transition-colors cursor-pointer"
                        aria-label="Tutup modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Tabs -->
            <div class="px-6 pt-4 bg-kostay-card">
                <div class="grid grid-cols-2 gap-2 p-1 rounded-xl bg-kostay-neutral border border-kostay-cardBorder">
                    <button type="button"
                            id="tenantTabBtnProfile"
                            onclick="switchTenantEditTab('profile')"
                            class="py-2 px-3 rounded-lg text-xs font-bold transition-colors cursor-pointer flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Data Profil</span>
                    </button>
                    <button type="button"
                            id="tenantTabBtnSecurity"
                            onclick="switchTenantEditTab('security')"
                            class="py-2 px-3 rounded-lg text-xs font-bold transition-colors cursor-pointer flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Keamanan Akun</span>
                    </button>
                </div>
            </div>

            <!-- Tab 1: Data Profil -->
            <div id="tenantTabPanelProfile" class="p-6">
                <form action="{{ route('tenant.profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="tenant_profile_name" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Nama Lengkap</label>
                        <input id="tenant_profile_name"
                               name="name"
                               type="text"
                               value="{{ old('name', $user->name) }}"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                        @error('name')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tenant_profile_email" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Alamat Email</label>
                        <input id="tenant_profile_email"
                               name="email"
                               type="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                        @error('email')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tenant_profile_phone" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Nomor HP / WhatsApp</label>
                        <input id="tenant_profile_phone"
                               name="phone_number"
                               type="text"
                               value="{{ old('phone_number', $user->phone_number) }}"
                               placeholder="Contoh: 085690123303"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                        @error('phone_number')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-3 border-t border-kostay-cardBorder flex items-center justify-end gap-2.5">
                        <button type="button"
                                onclick="closeTenantProfileModal()"
                                class="px-4 py-2.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-subtext hover:text-kostay-tertiary transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral text-xs font-extrabold shadow-lg shadow-kostay-primary/20 transition-colors cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab 2: Keamanan Akun (Ganti Password) -->
            <div id="tenantTabPanelSecurity" class="hidden p-6">
                <form action="{{ route('tenant.profile.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="p-3 rounded-xl bg-kostay-secondary/10 border border-kostay-secondary/30 text-[11px] text-kostay-subtext flex items-center justify-between gap-2">
                        <span>Kata sandi terenkripsi menggunakan hashing Bcrypt standar Laravel.</span>
                        <span class="font-bold text-kostay-secondaryLight shrink-0">Terenkripsi</span>
                    </div>

                    <div>
                        <label for="tenant_current_password" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Password Lama</label>
                        <div class="relative">
                            <input id="tenant_current_password"
                                   name="current_password"
                                   type="password"
                                   placeholder="Masukkan password lama Anda"
                                   required
                                   class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                            <button type="button"
                                    onclick="toggleTenantPasswordField('tenant_current_password', this)"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-kostay-subtext hover:text-kostay-tertiary cursor-pointer"
                                    aria-label="Tampilkan atau sembunyikan password lama">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tenant_new_password" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Password Baru</label>
                        <div class="relative">
                            <input id="tenant_new_password"
                                   name="new_password"
                                   type="password"
                                   placeholder="Minimal 8 karakter"
                                   required
                                   class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                            <button type="button"
                                    onclick="toggleTenantPasswordField('tenant_new_password', this)"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-kostay-subtext hover:text-kostay-tertiary cursor-pointer"
                                    aria-label="Tampilkan atau sembunyikan password baru">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('new_password')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tenant_new_password_confirmation" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Konfirmasi Password Baru</label>
                        <div class="relative">
                            <input id="tenant_new_password_confirmation"
                                   name="new_password_confirmation"
                                   type="password"
                                   placeholder="Ulangi password baru"
                                   required
                                   class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                            <button type="button"
                                    onclick="toggleTenantPasswordField('tenant_new_password_confirmation', this)"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-kostay-subtext hover:text-kostay-tertiary cursor-pointer"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi password baru">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-kostay-cardBorder flex items-center justify-end gap-2.5">
                        <button type="button"
                                onclick="closeTenantProfileModal()"
                                class="px-4 py-2.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-subtext hover:text-kostay-tertiary transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral text-xs font-extrabold shadow-lg shadow-kostay-primary/20 transition-colors cursor-pointer">
                            Perbarui Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openTenantProfileModal(tab = 'profile') {
            const modal = document.getElementById('tenantEditProfileModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            switchTenantEditTab(tab);
        }

        function closeTenantProfileModal() {
            const modal = document.getElementById('tenantEditProfileModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function switchTenantEditTab(tab) {
            const btnProfile = document.getElementById('tenantTabBtnProfile');
            const btnSecurity = document.getElementById('tenantTabBtnSecurity');
            const panelProfile = document.getElementById('tenantTabPanelProfile');
            const panelSecurity = document.getElementById('tenantTabPanelSecurity');

            const activeClasses = ['bg-kostay-primary', 'text-kostay-neutral'];
            const inactiveClasses = ['text-kostay-subtext', 'hover:text-kostay-tertiary'];

            if (tab === 'security') {
                panelProfile.classList.add('hidden');
                panelSecurity.classList.remove('hidden');

                btnSecurity.classList.add(...activeClasses);
                btnSecurity.classList.remove(...inactiveClasses);
                btnProfile.classList.remove(...activeClasses);
                btnProfile.classList.add(...inactiveClasses);
            } else {
                panelSecurity.classList.add('hidden');
                panelProfile.classList.remove('hidden');

                btnProfile.classList.add(...activeClasses);
                btnProfile.classList.remove(...inactiveClasses);
                btnSecurity.classList.remove(...activeClasses);
                btnSecurity.classList.add(...inactiveClasses);
            }
        }

        function toggleTenantPasswordField(inputId, button) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            button.innerHTML = isPassword
                ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>'
                : '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>';
        }

        document.addEventListener('click', function (event) {
            const modal = document.getElementById('tenantEditProfileModal');
            if (event.target === modal) {
                closeTenantProfileModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeTenantProfileModal();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            @if ($hasPasswordErrors)
                openTenantProfileModal('security');
            @elseif ($hasProfileErrors)
                openTenantProfileModal('profile');
            @endif
        });
    </script>
@endpush
