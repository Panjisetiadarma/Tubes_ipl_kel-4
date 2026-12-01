@extends('layouts.admin')

@section('title', 'Dashboard Pemilik Kost')
@section('breadcrumb', 'Dashboard')

@section('content')
    @php
        $complaintTotal = max(1, (int) $complaintSummary['total']);
        $waitingPct = (int) round(($complaintSummary['waiting'] / $complaintTotal) * 100);
        $inProgressPct = (int) round(($complaintSummary['inProgress'] / $complaintTotal) * 100);
        $resolvedPct = (int) round(($complaintSummary['resolved'] / $complaintTotal) * 100);

        $unpaidPreview = collect($financeSummary['unpaidBills'])->take(5);
        $recentComplaints = collect($complaintSummary['recent'])->take(4);
    @endphp

    <!-- 1. SUMMARY CARDS (Langsung setelah topbar tanpa greeting/banner) -->
    <section aria-label="Ringkasan Properti" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Card 1: Penghuni Aktif -->
        <article class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20 hover:border-kostay-secondary/50 transition-colors">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11px] font-bold tracking-[0.08em] uppercase text-kostay-secondaryLight">Penghuni Aktif</span>
                <div class="w-9 h-9 rounded-xl bg-kostay-secondary/15 border border-kostay-secondary/30 text-kostay-secondaryLight flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-2xl sm:text-[1.65rem] font-extrabold text-kostay-tertiary tracking-tight tabular-nums">
                {{ $tenantSummary['activeCount'] }} orang
            </p>
            <p class="mt-1 text-xs text-kostay-subtext truncate">{{ $tenantSummary['subtitle'] }}</p>
        </article>

        <!-- Card 2: Total Kamar -->
        <article class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20 hover:border-kostay-primary/40 transition-colors">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11px] font-bold tracking-[0.08em] uppercase text-kostay-secondaryLight">Total Kamar</span>
                <div class="w-9 h-9 rounded-xl bg-kostay-primary/15 border border-kostay-primary/30 text-kostay-primary flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-2xl sm:text-[1.65rem] font-extrabold text-kostay-tertiary tracking-tight tabular-nums">
                {{ $roomSummary['total'] }} kamar
            </p>
            <p class="mt-1 text-xs text-kostay-subtext">
                {{ $roomSummary['standar']['total'] }} Standar &middot; {{ $roomSummary['eksklusif']['total'] }} Eksklusif
            </p>
        </article>

        <!-- Card 3: Kamar Terisi -->
        <article class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20 hover:border-kostay-secondary/50 transition-colors">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11px] font-bold tracking-[0.08em] uppercase text-kostay-secondaryLight">Kamar Terisi</span>
                <div class="w-9 h-9 rounded-xl bg-kostay-secondary/15 border border-kostay-secondary/30 text-kostay-secondaryLight flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-2xl sm:text-[1.65rem] font-extrabold text-kostay-tertiary tracking-tight tabular-nums">
                {{ $roomSummary['occupied'] }} kamar
            </p>
            <p class="mt-1 text-xs text-kostay-subtext">
                Okupansi {{ $roomSummary['occupancyRate'] }}% &middot; {{ $roomSummary['standar']['occupied'] }} Std, {{ $roomSummary['eksklusif']['occupied'] }} Eks
            </p>
        </article>

        <!-- Card 4: Kamar Kosong -->
        <article class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20 hover:border-kostay-primary/40 transition-colors">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11px] font-bold tracking-[0.08em] uppercase text-kostay-secondaryLight">Kamar Kosong</span>
                <div class="w-9 h-9 rounded-xl bg-kostay-primary/15 border border-kostay-primary/30 text-kostay-primary flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-2xl sm:text-[1.65rem] font-extrabold text-kostay-tertiary tracking-tight tabular-nums">
                {{ $roomSummary['available'] }} kamar
            </p>
            <p class="mt-1 text-xs text-kostay-subtext">
                {{ $roomSummary['standar']['available'] }} Std, {{ $roomSummary['eksklusif']['available'] }} Eks
                @if ($roomSummary['unidentified'] > 0)
                    &middot; <span class="text-kostay-primary font-semibold">{{ $roomSummary['unidentified'] }} status lain</span>
                @endif
            </p>
        </article>
    </section>

    <!-- 2. RINGKASAN KEUANGAN & RINGKASAN KELUHAN -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <!-- Ringkasan Keuangan (Elevated Dark Teal Card dengan Highlight #EAA75D) -->
        <article class="lg:col-span-7 relative overflow-hidden rounded-2xl bg-kostay-surface border border-kostay-primary/30 text-white p-5 sm:p-6 shadow-lg shadow-black/25 flex flex-col justify-between">
            <div class="absolute -top-14 -right-14 w-44 h-44 rounded-full bg-kostay-primary/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-16 left-12 w-40 h-40 rounded-full bg-kostay-secondary/10 blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold tracking-[0.12em] uppercase text-kostay-primary">
                        Pemasukan &bull; {{ $financeSummary['periodLabel'] }}
                    </p>
                    <p class="mt-2.5 text-3xl sm:text-[2.15rem] font-extrabold tracking-tight text-kostay-tertiary tabular-nums">
                        Rp {{ number_format($financeSummary['totalIncome'], 0, ',', '.') }}
                    </p>
                    <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-kostay-subtext font-medium">
                        <span>dari target Rp {{ number_format($financeSummary['targetIncome'], 0, ',', '.') }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/35">
                            {{ $financeSummary['progressPercent'] }}% tercapai
                        </span>
                    </div>
                </div>

                <a href="{{ route('admin.finance.index') }}"
                   aria-label="Lihat detail keuangan"
                   class="w-9 h-9 rounded-full bg-kostay-card hover:bg-kostay-primary text-kostay-tertiary hover:text-kostay-neutral border border-kostay-cardBorder hover:border-kostay-primary flex items-center justify-center transition-all shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 17L17 7M17 7H8M17 7v9"/>
                    </svg>
                </a>
            </div>

            <!-- Progress Bar -->
            <div class="relative z-10 mt-5">
                <div class="w-full h-2.5 rounded-full bg-kostay-neutral border border-kostay-cardBorder overflow-hidden">
                    <div class="h-full rounded-full bg-kostay-primary transition-all duration-500" style="width: {{ $financeSummary['progressPercent'] }}%"></div>
                </div>
            </div>

            <!-- Lunas vs Belum Lunas Sub-Cards -->
            <div class="relative z-10 mt-5 grid grid-cols-2 gap-3.5">
                <div class="rounded-xl bg-kostay-card border border-kostay-cardBorder px-4 py-3">
                    <div class="flex items-center gap-2 text-xs font-medium text-kostay-secondaryLight">
                        <svg class="w-4 h-4 text-kostay-secondaryLight" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Lunas</span>
                    </div>
                    <p class="mt-1.5 text-lg font-extrabold text-kostay-tertiary tabular-nums">
                        {{ $financeSummary['paidCount'] }} <span class="text-xs font-medium text-kostay-subtext">penghuni</span>
                    </p>
                </div>

                <div class="rounded-xl bg-kostay-card border border-kostay-cardBorder px-4 py-3">
                    <div class="flex items-center gap-2 text-xs font-medium text-kostay-secondaryLight">
                        <svg class="w-4 h-4 text-kostay-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Belum Lunas</span>
                    </div>
                    <p class="mt-1.5 text-lg font-extrabold text-kostay-tertiary tabular-nums">
                        {{ $financeSummary['unpaidCount'] }} <span class="text-xs font-medium text-kostay-subtext">penghuni</span>
                    </p>
                </div>
            </div>
        </article>

        <!-- Ringkasan Keluhan -->
        <article class="lg:col-span-5 bg-kostay-card rounded-2xl border border-kostay-cardBorder p-5 sm:p-6 shadow-lg shadow-black/20 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-kostay-tertiary">Ringkasan Keluhan</h2>
                    <a href="{{ route('admin.complaints.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-kostay-primary hover:text-kostay-primaryHover transition-colors">
                        <span>Lihat semua</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                </div>

                <div class="mt-4">
                    <p class="text-[11px] font-bold tracking-[0.08em] uppercase text-kostay-secondaryLight">Total Keluhan</p>
                    <p class="mt-1 text-3xl font-extrabold text-kostay-tertiary tabular-nums">{{ $complaintSummary['total'] }}</p>
                </div>
            </div>

            <div class="mt-5 space-y-3.5">
                <!-- Menunggu -->
                <div class="flex items-center gap-3 text-xs">
                    <div class="w-28 flex items-center gap-2 text-kostay-subtext font-medium shrink-0">
                        <svg class="w-3.5 h-3.5 text-kostay-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Menunggu</span>
                    </div>
                    <div class="flex-1 h-2 rounded-full bg-kostay-neutral border border-kostay-cardBorder overflow-hidden">
                        <div class="h-full rounded-full bg-kostay-primary" style="width: {{ $waitingPct }}%"></div>
                    </div>
                    <span class="w-6 text-right font-bold text-kostay-tertiary tabular-nums">{{ $complaintSummary['waiting'] }}</span>
                </div>

                <!-- Sedang Ditangani -->
                <div class="flex items-center gap-3 text-xs">
                    <div class="w-28 flex items-center gap-2 text-kostay-subtext font-medium shrink-0">
                        <svg class="w-3.5 h-3.5 text-kostay-secondaryLight" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Ditangani</span>
                    </div>
                    <div class="flex-1 h-2 rounded-full bg-kostay-neutral border border-kostay-cardBorder overflow-hidden">
                        <div class="h-full rounded-full bg-kostay-secondary" style="width: {{ $inProgressPct }}%"></div>
                    </div>
                    <span class="w-6 text-right font-bold text-kostay-tertiary tabular-nums">{{ $complaintSummary['inProgress'] }}</span>
                </div>

                <!-- Selesai -->
                <div class="flex items-center gap-3 text-xs">
                    <div class="w-28 flex items-center gap-2 text-kostay-subtext font-medium shrink-0">
                        <svg class="w-3.5 h-3.5 text-kostay-secondaryLight" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Selesai</span>
                    </div>
                    <div class="flex-1 h-2 rounded-full bg-kostay-neutral border border-kostay-cardBorder overflow-hidden">
                        <div class="h-full rounded-full bg-kostay-secondaryLight" style="width: {{ $resolvedPct }}%"></div>
                    </div>
                    <span class="w-6 text-right font-bold text-kostay-tertiary tabular-nums">{{ $complaintSummary['resolved'] }}</span>
                </div>
            </div>
        </article>
    </section>

    <!-- 3. TAGIHAN BELUM LUNAS & KELUHAN TERBARU -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Tagihan Belum Lunas -->
        <article class="lg:col-span-6 bg-kostay-card rounded-2xl border border-kostay-cardBorder p-5 sm:p-6 shadow-lg shadow-black/20">
            <div class="flex items-center justify-between gap-3 pb-3 border-b border-kostay-cardBorder">
                <h2 class="text-base font-bold text-kostay-tertiary">Tagihan Belum Lunas</h2>
                <a href="{{ route('admin.finance.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-kostay-primary hover:text-kostay-primaryHover transition-colors">
                    <span>Lihat semua</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            </div>

            <div class="divide-y divide-kostay-cardBorder/80">
                @forelse ($unpaidPreview as $bill)
                    @php
                        $badgeStyle = match ($bill['status']) {
                            'Terlambat' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                            'Menunggu Verifikasi' => 'bg-kostay-secondary/20 text-kostay-secondaryLight border-kostay-secondary/40',
                            default => 'bg-kostay-primary/15 text-kostay-primary border-kostay-primary/30',
                        };
                        $dotColor = match ($bill['status']) {
                            'Terlambat' => 'bg-rose-400',
                            'Menunggu Verifikasi' => 'bg-kostay-secondaryLight',
                            default => 'bg-kostay-primary',
                        };
                    @endphp
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-kostay-neutral text-kostay-tertiary font-bold text-xs flex items-center justify-center shrink-0 border border-kostay-primary/35">
                                {{ $bill['initials'] }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-kostay-tertiary truncate">{{ $bill['tenant_name'] }}</p>
                                <p class="text-xs text-kostay-subtext truncate mt-0.5">
                                    Kamar {{ $bill['room_number'] }} ({{ $bill['room_type'] }}) &middot; Jatuh tempo {{ $bill['due_date_formatted'] }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right shrink-0">
                            <p class="text-sm font-bold text-kostay-tertiary tabular-nums">
                                Rp {{ number_format($bill['amount'], 0, ',', '.') }}
                            </p>
                            <span class="mt-1 inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $badgeStyle }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                <span>{{ $bill['status'] }}</span>
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <p class="text-sm font-semibold text-kostay-tertiary">Seluruh tagihan sudah lunas</p>
                        <p class="text-xs text-kostay-subtext mt-1">Tidak ada tagihan yang menunggu pembayaran saat ini.</p>
                    </div>
                @endforelse
            </div>
        </article>

        <!-- Keluhan Terbaru -->
        <article class="lg:col-span-6 bg-kostay-card rounded-2xl border border-kostay-cardBorder p-5 sm:p-6 shadow-lg shadow-black/20">
            <div class="flex items-center justify-between gap-3 pb-3 border-b border-kostay-cardBorder">
                <h2 class="text-base font-bold text-kostay-tertiary">Keluhan Terbaru</h2>
                <a href="{{ route('admin.complaints.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-kostay-primary hover:text-kostay-primaryHover transition-colors">
                    <span>Lihat semua</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            </div>

            <div class="divide-y divide-kostay-cardBorder/80">
                @forelse ($recentComplaints as $complaint)
                    @php
                        $cBadgeStyle = match ($complaint['raw_status']) {
                            'Selesai' => 'bg-kostay-secondary/20 text-kostay-secondaryLight border-kostay-secondary/40',
                            'Diproses' => 'bg-kostay-secondary/15 text-kostay-secondaryLight border-kostay-secondary/35',
                            default => 'bg-kostay-primary/15 text-kostay-primary border-kostay-primary/30',
                        };
                        $cDotColor = match ($complaint['raw_status']) {
                            'Selesai' => 'bg-kostay-secondaryLight',
                            'Diproses' => 'bg-kostay-secondary',
                            default => 'bg-kostay-primary',
                        };
                    @endphp
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-kostay-secondaryLight flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-kostay-tertiary truncate">{{ $complaint['title'] }}</p>
                                <p class="text-xs text-kostay-subtext truncate mt-0.5">
                                    {{ $complaint['tenant_name'] }} &middot; Kamar {{ $complaint['room_number'] }} &middot; {{ $complaint['date_formatted'] }}
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border shrink-0 {{ $cBadgeStyle }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $cDotColor }}"></span>
                            <span>{{ $complaint['status'] }}</span>
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <p class="text-sm font-semibold text-kostay-tertiary">Belum ada keluhan masuk</p>
                        <p class="text-xs text-kostay-subtext mt-1">Semua fasilitas kamar berada dalam kondisi baik.</p>
                    </div>
                @endforelse
            </div>
        </article>
    </section>

    <!-- 4. QUICK ACTIONS -->
    <section aria-label="Tindakan Cepat" class="flex flex-wrap items-center gap-3 pt-1">
        <a href="{{ route('admin.tenants.index') }}"
           class="group inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-kostay-card hover:bg-kostay-cardHover text-kostay-tertiary border border-kostay-cardBorder hover:border-kostay-secondary/60 shadow-sm transition-all">
            <svg class="w-4 h-4 text-kostay-secondaryLight group-hover:text-kostay-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Kelola Penghuni</span>
        </a>

        <a href="{{ route('admin.finance.index') }}"
           class="group inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-kostay-card hover:bg-kostay-cardHover text-kostay-tertiary border border-kostay-cardBorder hover:border-kostay-secondary/60 shadow-sm transition-all">
            <svg class="w-4 h-4 text-kostay-secondaryLight group-hover:text-kostay-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            <span>Laporan Keuangan</span>
        </a>

        <a href="{{ route('admin.complaints.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-lg shadow-kostay-primary/20 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span>Tindak Lanjut Keluhan</span>
        </a>
    </section>
@endsection
