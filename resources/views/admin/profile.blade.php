@extends('layouts.admin')

@section('title', 'Profil Pemilik Kost')
@section('breadcrumb', 'Profil')

@section('content')
    @php
        $initials = collect(explode(' ', trim($owner->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'PK';

        $rawPhone = preg_replace('/\D+/', '', (string) ($owner->phone_number ?? '081234567890'));
        if (str_starts_with($rawPhone, '0')) {
            $waNumber = '62' . substr($rawPhone, 1);
        } elseif (str_starts_with($rawPhone, '62')) {
            $waNumber = $rawPhone;
        } else {
            $waNumber = '62' . $rawPhone;
        }

        $waMessage = 'Halo Pengelola Kost koStay, saya tertarik menyewa kamar dan ingin menanyakan ketersediaan unit.';
        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waMessage);

        $hasProfileErrors = $errors->hasAny(['name', 'email', 'phone_number']);
        $hasPasswordErrors = $errors->hasAny(['current_password', 'new_password', 'new_password_confirmation']);
        $hasTenantErrors = $errors->hasAny([
            'tenant_name',
            'tenant_email',
            'tenant_phone',
            'tenant_password',
            'tenant_password_confirmation',
            'room_id',
            'start_date',
            'end_date',
            'deposit_amount',
        ]);
    @endphp

    <!-- Page Header -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-kostay-tertiary tracking-tight">
                Profil Pengelola &amp; Pengaturan Kost
            </h1>
            <p class="text-xs sm:text-sm text-kostay-subtext mt-1">
                Kelola identitas pemilik, keamanan akun, pembuatan akun penghuni, rekening penerima sewa, dan kontak WhatsApp resmi koStay.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-center">
            <button type="button"
                    onclick="openEditProfileModal('profile')"
                    class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-kostay-card border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary hover:border-kostay-primary/60 hover:text-kostay-primary transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Ubah Data</span>
            </button>

            <button type="button"
                    onclick="openCreateTenantModal()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral text-xs font-extrabold shadow-lg shadow-kostay-primary/20 transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                <span>Buat Akun Penghuni</span>
            </button>
        </div>
    </section>

    <!-- ROW 1: IDENTITAS PEMILIK + STATISTIK RINGKAS PROPERTI -->
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">
        <!-- Identitas Pemilik Kost -->
        <article class="xl:col-span-7 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20 flex flex-col justify-between">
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
                                {{ $owner->name }}
                            </h2>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30">
                                Pemilik Kost
                            </span>
                        </div>
                        <p class="text-xs text-kostay-subtext mt-1.5">
                            Pengelola Utama Properti <span class="text-kostay-tertiary font-semibold">Kost koStay</span>
                            @if ($owner->created_at)
                                &middot; Bergabung {{ $owner->created_at->locale('id')->translatedFormat('M Y') }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-start">
                    <button type="button"
                            onclick="openEditProfileModal('security')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-subtext hover:border-kostay-secondary hover:text-kostay-tertiary transition-colors cursor-pointer shrink-0">
                        <svg class="w-3.5 h-3.5 text-kostay-secondaryLight" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Keamanan</span>
                    </button>
                    <button type="button"
                            onclick="openEditProfileModal('profile')"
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
                    <p class="text-[11px] font-medium text-kostay-subtext flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-kostay-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Email Akun
                    </p>
                    <p class="text-xs sm:text-sm font-bold text-kostay-tertiary mt-1.5 truncate" title="{{ $owner->email }}">
                        {{ $owner->email }}
                    </p>
                </div>

                <div class="bg-kostay-surface rounded-xl p-3.5 border border-kostay-cardBorder">
                    <p class="text-[11px] font-medium text-kostay-subtext flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-kostay-secondaryLight shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        No. HP / WhatsApp
                    </p>
                    <p class="text-xs sm:text-sm font-bold text-kostay-tertiary mt-1.5 tabular-nums">
                        {{ $owner->phone_number ?: '-' }}
                    </p>
                </div>

                <div class="bg-kostay-surface rounded-xl p-3.5 border border-kostay-cardBorder">
                    <p class="text-[11px] font-medium text-kostay-subtext flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-kostay-secondaryLight shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Status Akun
                    </p>
                    <p class="text-xs sm:text-sm font-bold text-kostay-secondaryLight mt-1.5">
                        Aktif &amp; Terverifikasi
                    </p>
                </div>
            </div>
        </article>

        <!-- Statistik Ringkas Properti -->
        <article class="xl:col-span-5 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20 flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 mb-4">
                <h3 class="text-sm font-bold text-kostay-tertiary flex items-center gap-2">
                    <svg class="w-4 h-4 text-kostay-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Statistik Ringkas Properti
                </h3>
                <span class="text-[11px] font-semibold text-kostay-secondaryLight">Kost koStay</span>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="bg-kostay-surface border border-kostay-cardBorder rounded-xl p-3.5 flex flex-col justify-between">
                    <div class="w-8 h-8 rounded-lg bg-kostay-primary/15 border border-kostay-primary/30 flex items-center justify-center text-kostay-primary mb-2.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-kostay-subtext">Unit Dikelola</p>
                        <p class="text-base sm:text-lg font-extrabold text-kostay-tertiary mt-0.5 tabular-nums">
                            {{ $roomSummary['total'] }} Kamar
                        </p>
                    </div>
                </div>

                <div class="bg-kostay-surface border border-kostay-cardBorder rounded-xl p-3.5 flex flex-col justify-between">
                    <div class="w-8 h-8 rounded-lg bg-kostay-secondary/15 border border-kostay-secondary/30 flex items-center justify-center text-kostay-secondaryLight mb-2.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-kostay-subtext">Okupansi</p>
                        <p class="text-base sm:text-lg font-extrabold text-kostay-secondaryLight mt-0.5 tabular-nums">
                            {{ $roomSummary['occupancyRate'] }}%
                        </p>
                    </div>
                </div>

                <div class="bg-kostay-surface border border-kostay-cardBorder rounded-xl p-3.5 flex flex-col justify-between">
                    <div class="w-8 h-8 rounded-lg bg-kostay-primary/15 border border-kostay-primary/30 flex items-center justify-center text-kostay-primary mb-2.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-kostay-subtext">Akun Penghuni</p>
                        <p class="text-base sm:text-lg font-extrabold text-kostay-tertiary mt-0.5 tabular-nums">
                            {{ $tenantSummary['registeredTenantsCount'] }} Akun
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3.5 border-t border-kostay-cardBorder space-y-1.5 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-kostay-subtext">Komposisi Unit</span>
                    <span class="font-semibold text-kostay-tertiary">
                        {{ $roomSummary['standar']['total'] }} Standar &middot; {{ $roomSummary['eksklusif']['total'] }} Eksklusif
                    </span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-kostay-subtext">Rentang Tarif Sewa</span>
                    <span class="font-bold text-kostay-primary">Rp1.550.000 &ndash; Rp2.000.000/bln</span>
                </div>
            </div>
        </article>
    </section>

    <!-- ROW 2: 3-COLUMN CARDS (MANAJEMEN AKUN PENGHUNI, REKENING PENERIMA, KONTAK WHATSAPP) -->
    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 items-stretch">
        <!-- Kartu 1: Pembuatan & Manajemen Akun Penghuni Kost -->
        <article class="bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-kostay-primary/15 border border-kostay-primary/30 flex items-center justify-center text-kostay-primary shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-kostay-tertiary leading-snug">
                            Akun Penghuni Kost
                        </h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-kostay-secondary/15 text-kostay-secondaryLight border border-kostay-secondary/30 shrink-0">
                        {{ $availableRooms->count() }} Kamar Kosong
                    </span>
                </div>

                <p class="text-xs text-kostay-subtext leading-relaxed mb-4">
                    Pendaftaran penghuni dikelola langsung oleh pemilik kost. Anda dapat membuat akun login penghuni baru dan langsung menetapkan kamar kosong beserta kontrak sewa aktif.
                </p>

                <div class="bg-kostay-surface border border-kostay-cardBorder rounded-xl p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between text-[11px] font-semibold text-kostay-subtext pb-2 border-b border-kostay-cardBorder">
                        <span>Akun Penghuni Terbaru</span>
                        <a href="{{ route('admin.tenants.index') }}" class="text-kostay-primary hover:text-kostay-primaryHover transition-colors">
                            Lihat semua &rarr;
                        </a>
                    </div>

                    @forelse ($recentTenants->take(3) as $tenant)
                        @php
                            $activeContract = $tenant->rentalContracts->firstWhere('status', 'Aktif') ?? $tenant->rentalContracts->first();
                        @endphp
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <p class="font-semibold text-kostay-tertiary truncate">{{ $tenant->name }}</p>
                                <p class="text-[11px] text-kostay-subtext truncate">{{ $tenant->email }}</p>
                            </div>
                            @if ($activeContract && $activeContract->room)
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-kostay-secondary/15 text-kostay-secondaryLight border border-kostay-secondary/30 shrink-0">
                                    Kamar {{ $activeContract->room->room_number }}
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-kostay-card text-kostay-subtext border border-kostay-cardBorder shrink-0">
                                    Belum Berkamar
                                </span>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-kostay-subtext text-center py-2">
                            Belum ada akun penghuni terdaftar.
                        </p>
                    @endforelse
                </div>
            </div>

            <button type="button"
                    onclick="openCreateTenantModal()"
                    class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral text-xs font-extrabold shadow-md shadow-kostay-primary/15 transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Buat Akun Penghuni Baru</span>
            </button>
        </article>

        <!-- Kartu 2: Rekening Penerima Sewa & Verifikasi Pembayaran -->
        <article class="bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-kostay-primary/15 border border-kostay-primary/30 flex items-center justify-center text-kostay-primary shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-kostay-tertiary leading-snug">
                            Rekening &amp; Pembayaran
                        </h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-kostay-secondary/15 text-kostay-secondaryLight border border-kostay-secondary/30 shrink-0">
                        Transfer / Tunai
                    </span>
                </div>

                <div class="bg-kostay-surface border border-kostay-cardBorder rounded-xl p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-[11px] text-kostay-subtext">Nama Bank</p>
                            <p class="text-sm font-bold text-kostay-tertiary mt-0.5">Bank Central Asia (BCA)</p>
                        </div>
                        <button type="button"
                                onclick="copyAccountNumber('817296345677', this)"
                                class="px-2.5 py-1 rounded-lg bg-kostay-card border border-kostay-cardBorder text-[11px] font-semibold text-kostay-subtext hover:text-kostay-primary hover:border-kostay-primary/50 transition-colors cursor-pointer">
                            Salin
                        </button>
                    </div>
                    <div class="grid grid-cols-2 gap-3 pt-2.5 border-t border-kostay-cardBorder">
                        <div>
                            <p class="text-[11px] text-kostay-subtext">No. Rekening</p>
                            <p class="text-sm font-extrabold text-kostay-primary mt-0.5 tabular-nums">8172-9634-5677</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-kostay-subtext">Atas Nama</p>
                            <p class="text-xs sm:text-sm font-bold text-kostay-tertiary mt-0.5 truncate">
                                {{ mb_strtoupper($owner->name) }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3.5 rounded-xl bg-kostay-secondary/10 border border-kostay-secondary/30">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-kostay-tertiary">Verifikasi Pembayaran (Cash-Basis)</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-kostay-secondary/20 text-kostay-secondaryLight border border-kostay-secondary/40 shrink-0">
                            {{ $verifiedPaymentsCount }} Terverifikasi
                        </span>
                    </div>
                    <p class="text-[11px] text-kostay-subtext mt-1.5 leading-relaxed">
                        Bukti transfer yang diunggah penghuni diverifikasi melalui panel Keuangan sebelum tercatat sebagai kas masuk Lunas.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.finance.index') }}"
               class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary hover:border-kostay-primary/60 hover:text-kostay-primary transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Buka Verifikasi Pembayaran</span>
            </a>
        </article>

        <!-- Kartu 3: Kontak WhatsApp Publik (Showcase) -->
        <article class="bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20 flex flex-col justify-between md:col-span-2 xl:col-span-1">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-kostay-secondary/15 border border-kostay-secondary/30 flex items-center justify-center text-kostay-secondaryLight shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-kostay-tertiary leading-snug">
                            Kontak WhatsApp Publik
                        </h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30 shrink-0">
                        Showcase
                    </span>
                </div>

                <div class="bg-kostay-surface border border-kostay-cardBorder rounded-xl p-4 space-y-3">
                    <div>
                        <p class="text-[11px] text-kostay-subtext">No. WhatsApp Official</p>
                        <p class="text-base font-extrabold text-kostay-tertiary mt-0.5 tabular-nums">
                            {{ $owner->phone_number ?: 'Belum diatur' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-kostay-secondaryLight font-medium pt-2.5 border-t border-kostay-cardBorder">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <span>Terhubung ke CTA WhatsApp koStay</span>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-[11px] font-semibold text-kostay-subtext mb-1.5">Template Pesan Calon Penghuni</p>
                    <div class="p-3 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs text-kostay-subtext leading-relaxed italic">
                        "{{ $waMessage }}"
                    </div>
                </div>
            </div>

            <a href="{{ $waUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary hover:border-kostay-secondary hover:text-kostay-secondaryLight transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Tes Tautan WhatsApp</span>
            </a>
        </article>
    </section>

    <!-- =========================================================
         MODAL 1: UBAH DATA PROFIL & KEAMANAN AKUN (2 TAB)
    ========================================================== -->
    <div id="editProfileModal"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/70 backdrop-blur-xs"
         role="dialog"
         aria-modal="true"
         aria-labelledby="editProfileModalTitle">
        <div class="w-full max-w-lg bg-kostay-card border border-kostay-cardBorder rounded-2xl shadow-2xl shadow-black/60 overflow-hidden">
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-kostay-surface border-b border-kostay-cardBorder flex items-center justify-between gap-3">
                <div>
                    <h2 id="editProfileModalTitle" class="text-base font-extrabold text-kostay-tertiary">
                        Ubah Data &amp; Keamanan Akun
                    </h2>
                    <p class="text-[11px] text-kostay-subtext mt-0.5">
                        Perbarui identitas pemilik kost atau ganti kata sandi login Anda.
                    </p>
                </div>
                <button type="button"
                        onclick="closeEditProfileModal()"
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
                            id="tabBtnProfile"
                            onclick="switchEditTab('profile')"
                            class="py-2 px-3 rounded-lg text-xs font-bold transition-colors cursor-pointer flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Data Profil</span>
                    </button>
                    <button type="button"
                            id="tabBtnSecurity"
                            onclick="switchEditTab('security')"
                            class="py-2 px-3 rounded-lg text-xs font-bold transition-colors cursor-pointer flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Keamanan Akun</span>
                    </button>
                </div>
            </div>

            <!-- Tab 1: Data Profil -->
            <div id="tabPanelProfile" class="p-6">
                <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Nama Lengkap</label>
                        <input id="name"
                               name="name"
                               type="text"
                               value="{{ old('name', $owner->name) }}"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                        @error('name')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Alamat Email</label>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email', $owner->email) }}"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                        @error('email')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone_number" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Nomor HP / WhatsApp Official</label>
                        <input id="phone_number"
                               name="phone_number"
                               type="text"
                               value="{{ old('phone_number', $owner->phone_number) }}"
                               placeholder="Contoh: 081234567890"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                        <p class="text-[11px] text-kostay-subtext mt-1">
                            Nomor ini juga digunakan pada kartu Kontak WhatsApp Publik.
                        </p>
                        @error('phone_number')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-3 border-t border-kostay-cardBorder flex items-center justify-end gap-2.5">
                        <button type="button"
                                onclick="closeEditProfileModal()"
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
            <div id="tabPanelSecurity" class="hidden p-6">
                <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="p-3 rounded-xl bg-kostay-secondary/10 border border-kostay-secondary/30 text-[11px] text-kostay-subtext flex items-center justify-between gap-2">
                        <span>Kata sandi terenkripsi menggunakan hashing Bcrypt standar Laravel.</span>
                        <span class="font-bold text-kostay-secondaryLight shrink-0">Terenkripsi</span>
                    </div>

                    <div>
                        <label for="current_password" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Password Lama</label>
                        <div class="relative">
                            <input id="current_password"
                                   name="current_password"
                                   type="password"
                                   placeholder="Masukkan password lama Anda"
                                   required
                                   class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                            <button type="button"
                                    onclick="togglePasswordField('current_password', this)"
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
                        <label for="new_password" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Password Baru</label>
                        <div class="relative">
                            <input id="new_password"
                                   name="new_password"
                                   type="password"
                                   placeholder="Minimal 8 karakter"
                                   required
                                   class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                            <button type="button"
                                    onclick="togglePasswordField('new_password', this)"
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
                        <label for="new_password_confirmation" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Konfirmasi Password Baru</label>
                        <div class="relative">
                            <input id="new_password_confirmation"
                                   name="new_password_confirmation"
                                   type="password"
                                   placeholder="Ulangi password baru"
                                   required
                                   class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                            <button type="button"
                                    onclick="togglePasswordField('new_password_confirmation', this)"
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
                                onclick="closeEditProfileModal()"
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

    <!-- =========================================================
         MODAL 2: BUAT AKUN PENGHUNI KOST (+ KONTRAK OPSIONAL)
    ========================================================== -->
    <div id="createTenantModal"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/70 backdrop-blur-xs overflow-y-auto"
         role="dialog"
         aria-modal="true"
         aria-labelledby="createTenantModalTitle">
        <div class="w-full max-w-xl bg-kostay-card border border-kostay-cardBorder rounded-2xl shadow-2xl shadow-black/60 overflow-hidden my-auto">
            <div class="px-6 py-4 bg-kostay-surface border-b border-kostay-cardBorder flex items-center justify-between gap-3">
                <div>
                    <h2 id="createTenantModalTitle" class="text-base font-extrabold text-kostay-tertiary">
                        Buat Akun Penghuni Kost
                    </h2>
                    <p class="text-[11px] text-kostay-subtext mt-0.5">
                        Daftarkan akun login penghuni baru dan tetapkan kamar kosong jika sudah siap menempati unit.
                    </p>
                </div>
                <button type="button"
                        onclick="closeCreateTenantModal()"
                        class="p-1.5 rounded-lg text-kostay-subtext hover:text-kostay-tertiary hover:bg-kostay-card transition-colors cursor-pointer"
                        aria-label="Tutup modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.profile.tenants.store') }}" method="POST" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
                @csrf

                <!-- Bagian 1: Identitas & Kredensial Penghuni -->
                <div class="space-y-3.5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-kostay-primary">
                        1. Identitas &amp; Kredensial Login
                    </p>

                    <div>
                        <label for="tenant_name" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Nama Lengkap Penghuni</label>
                        <input id="tenant_name"
                               name="tenant_name"
                               type="text"
                               value="{{ old('tenant_name') }}"
                               placeholder="Contoh: Dion Arya Wijaya"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                        @error('tenant_name')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="tenant_email" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Alamat Email</label>
                            <input id="tenant_email"
                                   name="tenant_email"
                                   type="email"
                                   value="{{ old('tenant_email') }}"
                                   placeholder="penghuni@kostay.com"
                                   required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                            @error('tenant_email')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tenant_phone" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">No. HP / WhatsApp</label>
                            <input id="tenant_phone"
                                   name="tenant_phone"
                                   type="text"
                                   value="{{ old('tenant_phone') }}"
                                   placeholder="08xxxxxxxxxx"
                                   required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                            @error('tenant_phone')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="tenant_password" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Password Awal</label>
                            <div class="relative">
                                <input id="tenant_password"
                                       name="tenant_password"
                                       type="password"
                                       placeholder="Minimal 8 karakter"
                                       required
                                       class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                                <button type="button"
                                        onclick="togglePasswordField('tenant_password', this)"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-kostay-subtext hover:text-kostay-tertiary cursor-pointer"
                                        aria-label="Tampilkan atau sembunyikan password awal">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('tenant_password')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tenant_password_confirmation" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Konfirmasi Password</label>
                            <div class="relative">
                                <input id="tenant_password_confirmation"
                                       name="tenant_password_confirmation"
                                       type="password"
                                       placeholder="Ulangi password"
                                       required
                                       class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary transition-colors">
                                <button type="button"
                                        onclick="togglePasswordField('tenant_password_confirmation', this)"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-kostay-subtext hover:text-kostay-tertiary cursor-pointer"
                                        aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Penetapan Kamar & Kontrak Sewa (Opsional) -->
                <div class="pt-4 border-t border-kostay-cardBorder space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-kostay-secondaryLight">
                            2. Penetapan Kamar &amp; Kontrak Sewa (Opsional)
                        </p>
                        <span class="text-[11px] text-kostay-subtext">{{ $availableRooms->count() }} tersedia</span>
                    </div>

                    <div>
                        <label for="room_id" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Pilih Kamar Kosong</label>
                        <select id="room_id"
                                name="room_id"
                                onchange="toggleContractFields()"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary transition-colors">
                            <option value="">— Tanpa kamar dulu (hanya buat akun login) —</option>
                            @foreach ($availableRooms as $room)
                                <option value="{{ $room->id }}" {{ (string) old('room_id') === (string) $room->id ? 'selected' : '' }}>
                                    Kamar {{ $room->room_number }} &mdash; {{ $room->room_type }} (Rp {{ number_format($room->monthly_price, 0, ',', '.') }}/bln)
                                </option>
                            @endforeach
                        </select>
                        @error('room_id')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="contractFieldsWrapper" class="hidden space-y-3.5 p-4 rounded-xl bg-kostay-surface border border-kostay-cardBorder">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="start_date" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Tanggal Mulai Sewa</label>
                                <input id="start_date"
                                       name="start_date"
                                       type="date"
                                       value="{{ old('start_date', now()->format('Y-m-d')) }}"
                                       class="w-full px-3.5 py-2 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-xs text-white focus:outline-none focus:border-kostay-primary">
                                @error('start_date')
                                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="end_date" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Tanggal Berakhir Sewa</label>
                                <input id="end_date"
                                       name="end_date"
                                       type="date"
                                       value="{{ old('end_date', now()->addYear()->format('Y-m-d')) }}"
                                       class="w-full px-3.5 py-2 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-xs text-white focus:outline-none focus:border-kostay-primary">
                                @error('end_date')
                                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="deposit_amount" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Uang Jaminan / Deposit (Rp)</label>
                            <input id="deposit_amount"
                                   name="deposit_amount"
                                   type="number"
                                   min="0"
                                   step="50000"
                                   value="{{ old('deposit_amount', 500000) }}"
                                   class="w-full px-3.5 py-2 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-xs text-white focus:outline-none focus:border-kostay-primary">
                            <p class="text-[11px] text-kostay-subtext mt-1">
                                Kontrak berstatus <span class="text-kostay-secondaryLight font-semibold">Aktif</span> akan dibuat otomatis dan status kamar berubah menjadi <span class="text-kostay-primary font-semibold">Terisi</span>.
                            </p>
                            @error('deposit_amount')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-kostay-cardBorder flex items-center justify-end gap-2.5">
                    <button type="button"
                            onclick="closeCreateTenantModal()"
                            class="px-4 py-2.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs font-semibold text-kostay-subtext hover:text-kostay-tertiary transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral text-xs font-extrabold shadow-lg shadow-kostay-primary/20 transition-colors cursor-pointer">
                        Simpan Akun Penghuni
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openEditProfileModal(tab = 'profile') {
            const modal = document.getElementById('editProfileModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            switchEditTab(tab);
        }

        function closeEditProfileModal() {
            const modal = document.getElementById('editProfileModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function switchEditTab(tab) {
            const btnProfile = document.getElementById('tabBtnProfile');
            const btnSecurity = document.getElementById('tabBtnSecurity');
            const panelProfile = document.getElementById('tabPanelProfile');
            const panelSecurity = document.getElementById('tabPanelSecurity');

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

        function openCreateTenantModal() {
            const modal = document.getElementById('createTenantModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            toggleContractFields();
        }

        function closeCreateTenantModal() {
            const modal = document.getElementById('createTenantModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function toggleContractFields() {
            const roomSelect = document.getElementById('room_id');
            const wrapper = document.getElementById('contractFieldsWrapper');
            if (!roomSelect || !wrapper) return;

            if (roomSelect.value !== '') {
                wrapper.classList.remove('hidden');
            } else {
                wrapper.classList.add('hidden');
            }
        }

        function togglePasswordField(inputId, button) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            button.innerHTML = isPassword
                ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>'
                : '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>';
        }

        function copyAccountNumber(number, button) {
            if (!navigator.clipboard) return;
            navigator.clipboard.writeText(number).then(() => {
                const original = button.textContent;
                button.textContent = 'Tersalin!';
                setTimeout(() => {
                    button.textContent = original;
                }, 1800);
            });
        }

        document.addEventListener('click', function (event) {
            const editModal = document.getElementById('editProfileModal');
            const tenantModal = document.getElementById('createTenantModal');

            if (event.target === editModal) {
                closeEditProfileModal();
            }
            if (event.target === tenantModal) {
                closeCreateTenantModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeEditProfileModal();
                closeCreateTenantModal();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            toggleContractFields();
            @if ($hasPasswordErrors)
                openEditProfileModal('security');
            @elseif ($hasProfileErrors)
                openEditProfileModal('profile');
            @elseif ($hasTenantErrors)
                openCreateTenantModal();
            @endif
        });
    </script>
@endpush
