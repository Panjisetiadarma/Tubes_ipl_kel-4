<?php
/**
 * KostPay — Pondok Khasanah
 * Komponen Tampilan Profil Penghuni / Tenant (Front-End Only / Static View)
 */
?>
<div class="min-h-screen flex flex-col lg:flex-row bg-[#0C1314]">

    <!-- =========================================================
         DESKTOP LEFT SIDEBAR (Hidden on Mobile)
    ========================================================== -->
    <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-[#131E1F] border-r border-[#1E2E30] z-30">
        <!-- Brand Logo -->
        <div class="flex items-center gap-3 px-5 py-5 border-b border-[#1E2E30]">
            <div class="w-10 h-10 rounded-xl bg-[#E5A93C] text-[#0C1314] font-extrabold text-base flex items-center justify-center shadow-lg shadow-[#E5A93C]/10 shrink-0">
                KP
            </div>
            <div class="min-w-0">
                <p class="text-base font-bold text-white tracking-tight leading-none">KostPay</p>
                <p class="text-[11px] text-slate-400 mt-1 truncate">Pondok Khasanah</p>
            </div>
        </div>

        <!-- Property Info -->
        <div class="px-4 pt-4 pb-2">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 px-2 mb-2">Property Terdaftar</p>
            <div class="flex items-center justify-between px-3 py-2.5 rounded-xl bg-[#0C1314]/80 border border-[#1E2E30]">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-2 h-2 rounded-full bg-[#10B981] shrink-0"></span>
                    <span class="text-xs font-medium text-slate-200 truncate">Pondok Khasanah - Utama</span>
                </div>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-3 py-3 space-y-1 overflow-y-auto">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 px-3 mb-2">Menu Penghuni</p>

            <a href="#beranda" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-100 hover:bg-[#1E2E30]/50 transition">
                <i data-lucide="home" class="w-4 h-4 shrink-0"></i>
                <span class="truncate">Dashboard Penghuni</span>
            </a>

            <a href="#tagihan" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-100 hover:bg-[#1E2E30]/50 transition">
                <span class="flex items-center gap-3 min-w-0">
                    <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i>
                    <span class="truncate">Kontrak & Tagihan Sewa</span>
                </span>
                <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-[#F59E0B]/15 text-[#F59E0B] border border-[#F59E0B]/30 shrink-0">1</span>
            </a>

            <a href="#keluhan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-100 hover:bg-[#1E2E30]/50 transition">
                <i data-lucide="wrench" class="w-4 h-4 shrink-0"></i>
                <span class="truncate">Lapor Keluhan Fasilitas</span>
            </a>

            <!-- Active Menu Item -->
            <a href="?role=penghuni" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold bg-[#E5A93C] text-[#0C1314] shadow-md shadow-[#E5A93C]/15 transition">
                <i data-lucide="user" class="w-4 h-4 shrink-0"></i>
                <span class="truncate">Profil & Akun Saya</span>
            </a>

            <div class="pt-4 mt-4 border-t border-[#1E2E30]">
                <a href="?role=admin" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-xs font-medium text-slate-400 hover:text-[#E5A93C] hover:bg-[#1E2E30]/50 transition" title="Preview tampilan admin / ibu kost">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <i data-lucide="shield" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Mode Admin (Ibu Kost)</span>
                    </span>
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 shrink-0 opacity-70"></i>
                </a>
            </div>
        </nav>

        <!-- Sidebar Footer Profile Mini -->
        <div class="p-4 border-t border-[#1E2E30]">
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-[#0C1314]/60 border border-[#1E2E30]">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#E5A93C] to-[#B47B1B] text-[#0C1314] font-bold text-xs flex items-center justify-center shrink-0">
                    DA
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-white truncate">Dion Arya Wijaya</p>
                    <p class="text-[11px] text-slate-400 truncate">Kamar A03 • Penghuni</p>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
                        <span class="text-[10px] text-[#10B981] font-medium">Online (Tenant)</span>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- =========================================================
         MOBILE MINIMALIST TOP HEADER (Visible on Mobile/Tablet)
    ========================================================== -->
    <header class="lg:hidden sticky top-0 z-30 bg-[#131E1F]/95 backdrop-blur-md border-b border-[#1E2E30] px-4 py-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#E5A93C] text-[#0C1314] font-extrabold text-sm flex items-center justify-center">
                    KP
                </div>
                <div>
                    <p class="text-sm font-bold text-white leading-none">KostPay</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Portal Penghuni</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="?role=admin" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-[#0C1314] border border-[#1E2E30] text-[11px] font-medium text-slate-300 hover:border-[#E5A93C]/50 hover:text-[#E5A93C] transition">
                    <i data-lucide="repeat" class="w-3 h-3"></i>
                    <span>Admin</span>
                </a>
                <button type="button" class="relative p-2 rounded-lg bg-[#0C1314] border border-[#1E2E30] text-slate-300 hover:text-white transition" aria-label="Notifikasi">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                </button>
            </div>
        </div>
    </header>

    <!-- =========================================================
         MAIN CONTENT AREA
    ========================================================== -->
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">

        <!-- Desktop Top Utility Bar -->
        <header class="hidden lg:flex items-center justify-between gap-4 px-8 py-4 bg-[#0C1314]/90 backdrop-blur border-b border-[#1E2E30] sticky top-0 z-20">
            <div class="relative w-80">
                <i data-lucide="search" class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" placeholder="Cari info, tagihan, atau keluhan..." class="w-full pl-10 pr-4 py-2 rounded-xl bg-[#131E1F] border border-[#1E2E30] text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-[#E5A93C]/60 transition" readonly>
            </div>
            <div class="flex items-center gap-3">
                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-[#131E1F] border border-[#1E2E30] text-xs text-slate-300">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#E5A93C]"></i>
                    <span>Selasa, 1 Des 2026 • 20:27 WIB</span>
                </div>
                <a href="?role=admin" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#131E1F] border border-[#1E2E30] text-xs font-medium text-slate-300 hover:border-[#E5A93C]/50 hover:text-[#E5A93C] transition">
                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                    <span>Preview Mode Admin</span>
                </a>
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#10B981]/10 border border-[#10B981]/30 text-xs font-semibold text-[#10B981]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
                    Penghuni Aktif • Kamar A03
                </span>
            </div>
        </header>

        <!-- Page Body -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 pb-24 lg:pb-10 max-w-7xl w-full mx-auto space-y-6">

            <!-- Page Header & Breadcrumb -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-400 mb-1.5">
                        <span class="inline-flex items-center gap-1 text-[#E5A93C] font-medium">
                            <i data-lucide="home" class="w-3.5 h-3.5"></i>
                            KostPay
                        </span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-600"></i>
                        <span>Portal Penghuni</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-600"></i>
                        <span class="text-slate-200 font-medium">Profil & Informasi Hunian</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">Profil Penghuni & Informasi Hunian</h1>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1">Lihat data pribadi, detail kontrak sewa aktif, status tagihan berjalan, riwayat kuitansi, dan keamanan akun.</p>
                </div>

                <div class="flex items-center gap-2 self-start sm:self-center">
                    <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#131E1F] border border-[#1E2E30] text-xs font-medium text-slate-200 hover:border-[#E5A93C]/50 hover:text-[#E5A93C] transition">
                        <i data-lucide="message-circle" class="w-3.5 h-3.5 text-[#10B981]"></i>
                        <span>Hubungi Ibu Kost</span>
                    </button>
                </div>
            </div>

            <!-- =====================================================
                 2-COLUMN DESKTOP GRID (VERTICAL STACK ON MOBILE)
            ====================================================== -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                <!-- LEFT COLUMN (7 cols on lg) -->
                <div class="lg:col-span-7 space-y-5">

                    <!-- Header & Identitas Utama Card -->
                    <section class="bg-[#131E1F] border border-[#1E2E30] rounded-2xl p-5 sm:p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                            <div class="flex items-center gap-4">
                                <div class="relative shrink-0">
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-[#E5A93C] via-[#D4982B] to-[#9A6815] p-0.5 shadow-lg shadow-[#E5A93C]/10">
                                        <div class="w-full h-full rounded-[14px] bg-[#131E1F] flex items-center justify-center text-xl sm:text-2xl font-extrabold text-[#E5A93C]">
                                            DA
                                        </div>
                                    </div>
                                    <span class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-[#10B981] border-2 border-[#131E1F] flex items-center justify-center">
                                        <i data-lucide="badge-check" class="w-3 h-3 text-[#0C1314]"></i>
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-lg sm:text-xl font-bold text-white">Dion Arya Wijaya</h2>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#E5A93C]/15 text-[#E5A93C] border border-[#E5A93C]/30">
                                            Penghuni Kamar A03
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 mt-2 text-xs text-slate-400">
                                        <span>Info Rute Akses:</span>
                                        <code class="px-2 py-0.5 rounded-md bg-[#0C1314] border border-[#1E2E30] font-mono text-[11px] text-slate-200">/dashboard</code>
                                    </div>
                                </div>
                            </div>

                            <span class="self-start sm:self-center inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#10B981]/15 text-[#10B981] border border-[#10B981]/30 shrink-0">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                KTP: Terverifikasi
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-4 border-t border-[#1E2E30]">
                            <div class="bg-[#0C1314]/50 rounded-xl p-3 border border-[#1E2E30]/70">
                                <p class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                    <i data-lucide="mail" class="w-3.5 h-3.5 text-[#E5A93C]"></i>
                                    Email
                                </p>
                                <p class="text-xs sm:text-sm font-semibold text-white mt-1 truncate">penghuni@kostay.com</p>
                            </div>
                            <div class="bg-[#0C1314]/50 rounded-xl p-3 border border-[#1E2E30]/70">
                                <p class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-[#10B981]"></i>
                                    No. HP / WhatsApp
                                </p>
                                <p class="text-xs sm:text-sm font-semibold text-white mt-1 font-mono">085690123303</p>
                            </div>
                            <div class="bg-[#0C1314]/50 rounded-xl p-3 border border-[#1E2E30]/70">
                                <p class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                    <i data-lucide="id-card" class="w-3.5 h-3.5 text-[#10B981]"></i>
                                    Status Verifikasi KTP
                                </p>
                                <p class="text-xs sm:text-sm font-semibold text-[#10B981] mt-1">Terverifikasi</p>
                            </div>
                        </div>
                    </section>

                    <!-- Kartu Kamar & Kontrak Sewa Aktif -->
                    <section class="bg-[#131E1F] border border-[#1E2E30] rounded-2xl p-5 sm:p-6 space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-[#E5A93C]/10 border border-[#E5A93C]/25 flex items-center justify-center text-[#E5A93C]">
                                    <i data-lucide="bed-double" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-bold text-white">Kamar & Kontrak Sewa Aktif</h3>
                                    <p class="text-xs text-slate-400">Kamar A03 (Tipe Standar) — Lantai 1</p>
                                </div>
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#10B981]/15 text-[#10B981] border border-[#10B981]/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
                                Aktif
                            </span>
                        </div>

                        <!-- Rincian Tarif -->
                        <div class="bg-[#0C1314]/70 border border-[#1E2E30] rounded-xl p-4 space-y-2.5 text-xs sm:text-sm">
                            <div class="flex items-center justify-between text-slate-300">
                                <span>Sewa Pokok</span>
                                <span class="font-medium text-white">Rp 1.500.000/bulan</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-300">
                                <span>Iuran Kebersihan & Air</span>
                                <span class="font-medium text-white">Rp 50.000/bulan</span>
                            </div>
                            <div class="pt-2.5 border-t border-[#1E2E30] flex items-center justify-between">
                                <span class="font-semibold text-white">Total Tagihan Rutin</span>
                                <span class="text-base font-extrabold text-[#E5A93C]">Rp 1.550.000/bulan</span>
                            </div>
                        </div>

                        <!-- Tag Fasilitas -->
                        <div>
                            <p class="text-xs font-medium text-slate-400 mb-2.5">Fasilitas Kamar</p>
                            <div class="flex flex-wrap gap-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs font-medium text-slate-200">
                                    <i data-lucide="bath" class="w-3.5 h-3.5 text-[#E5A93C]"></i>
                                    Kamar Mandi Dalam
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs font-medium text-slate-200">
                                    <i data-lucide="wind" class="w-3.5 h-3.5 text-[#E5A93C]"></i>
                                    AC
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs font-medium text-slate-200">
                                    <i data-lucide="wifi" class="w-3.5 h-3.5 text-[#E5A93C]"></i>
                                    Wi-Fi
                                </span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-[#1E2E30] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="text-xs text-slate-400">
                                Periode Kontrak: <span class="text-slate-200 font-medium">10 Nov 2026 – 10 Nov 2027</span>
                            </div>
                            <button type="button" class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs font-semibold text-slate-200 hover:border-[#E5A93C]/50 hover:text-[#E5A93C] transition">
                                <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                <span>Unduh Kontrak Sewa (PDF)</span>
                            </button>
                        </div>
                    </section>
                </div>

                <!-- RIGHT COLUMN (5 cols on lg) -->
                <div class="lg:col-span-5 space-y-5">

                    <!-- Kartu Tagihan Berjalan (UI Saja) -->
                    <section class="bg-[#131E1F] border border-[#E5A93C]/40 rounded-2xl p-5 sm:p-6 shadow-lg shadow-[#E5A93C]/5">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-[#F59E0B]/10 border border-[#F59E0B]/30 flex items-center justify-center text-[#F59E0B]">
                                    <i data-lucide="receipt" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-bold text-white">Tagihan Berjalan</h3>
                                    <p class="text-[11px] text-slate-400">Periode November 2026</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#F59E0B]/15 text-[#F59E0B] border border-[#F59E0B]/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>
                                Belum Lunas
                            </span>
                        </div>

                        <div class="bg-[#0C1314]/80 border border-[#1E2E30] rounded-xl p-4 space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">Nomor Invoice</span>
                                <span class="font-mono font-semibold text-slate-100">INV-202611-0002</span>
                            </div>
                            <div class="flex items-baseline justify-between pt-2 border-t border-[#1E2E30]/70">
                                <span class="text-xs text-slate-400">Nominal Tagihan</span>
                                <span class="text-2xl font-extrabold text-[#E5A93C]">Rp 1.550.000</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                                <span>Rekening Tujuan</span>
                                <span class="text-slate-300 font-medium">BCA 8172-9634-5677 (Sri Wahyuni)</span>
                            </div>
                        </div>

                        <button type="button" class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#E5A93C] hover:bg-[#D4982B] text-[#0C1314] text-xs sm:text-sm font-bold transition shadow-md shadow-[#E5A93C]/15">
                            <i data-lucide="upload" class="w-4 h-4"></i>
                            <span>Bayar &amp; Unggah Bukti Transfer</span>
                        </button>
                    </section>

                    <!-- Kartu Riwayat & Keamanan Akun (UI Saja) -->
                    <section class="bg-[#131E1F] border border-[#1E2E30] rounded-2xl p-5 sm:p-6 space-y-5">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-[#E5A93C]/10 border border-[#E5A93C]/25 flex items-center justify-center text-[#E5A93C]">
                                <i data-lucide="history" class="w-4 h-4"></i>
                            </div>
                            <h3 class="text-sm sm:text-base font-bold text-white">Riwayat &amp; Keamanan Akun</h3>
                        </div>

                        <!-- Daftar Ringkas Kuitansi PDF Sebelumnya -->
                        <div>
                            <p class="text-xs font-semibold text-slate-300 mb-2.5">Kuitansi PDF Sebelumnya</p>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#0C1314]/70 border border-[#1E2E30]">
                                    <div class="min-w-0">
                                        <p class="text-xs font-mono font-semibold text-white truncate">INV-202610-0002</p>
                                        <p class="text-[11px] text-slate-400">10 Okt 2026 • Rp 1.550.000</p>
                                    </div>
                                    <button type="button" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#10B981]/10 border border-[#10B981]/30 text-[11px] font-semibold text-[#10B981] hover:bg-[#10B981]/20 transition shrink-0">
                                        <i data-lucide="download" class="w-3 h-3"></i>
                                        <span>Unduh PDF</span>
                                    </button>
                                </div>

                                <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#0C1314]/70 border border-[#1E2E30]">
                                    <div class="min-w-0">
                                        <p class="text-xs font-mono font-semibold text-white truncate">INV-202609-0002</p>
                                        <p class="text-[11px] text-slate-400">10 Sep 2026 • Rp 1.550.000</p>
                                    </div>
                                    <button type="button" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#10B981]/10 border border-[#10B981]/30 text-[11px] font-semibold text-[#10B981] hover:bg-[#10B981]/20 transition shrink-0">
                                        <i data-lucide="download" class="w-3 h-3"></i>
                                        <span>Unduh PDF</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Akses Cepat Tiket Keluhan Fasilitas -->
                        <div class="pt-4 border-t border-[#1E2E30]">
                            <div class="flex items-center justify-between mb-2.5">
                                <p class="text-xs font-semibold text-slate-300">Tiket Keluhan Fasilitas</p>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#F59E0B]/15 text-[#F59E0B] border border-[#F59E0B]/30">1 Diproses</span>
                            </div>
                            <div class="p-3 rounded-xl bg-[#0C1314]/70 border border-[#1E2E30] flex items-center justify-between gap-3 mb-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-white truncate">#TKT-0845 • AC Kurang Dingin</p>
                                    <p class="text-[11px] text-slate-400">Status: Diproses teknisi</p>
                                </div>
                                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-500 shrink-0"></i>
                            </div>
                            <button type="button" class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs font-semibold text-slate-200 hover:border-[#E5A93C]/50 hover:text-[#E5A93C] transition">
                                <i data-lucide="wrench" class="w-3.5 h-3.5"></i>
                                <span>Ajukan Keluhan Fasilitas</span>
                            </button>
                        </div>

                        <!-- Form Visual Ganti Password -->
                        <div class="pt-4 border-t border-[#1E2E30]">
                            <p class="text-xs font-semibold text-slate-300 mb-3 flex items-center gap-1.5">
                                <i data-lucide="lock" class="w-3.5 h-3.5 text-[#E5A93C]"></i>
                                Ganti Password Akun
                            </p>
                            <form onsubmit="return false;" class="space-y-3">
                                <div>
                                    <label for="tenant-old-pw" class="sr-only">Password Lama</label>
                                    <div class="relative">
                                        <input id="tenant-old-pw" type="password" placeholder="Password Lama" class="w-full px-3.5 py-2 pr-10 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#E5A93C] transition">
                                        <button type="button" onclick="togglePasswordVisibility('tenant-old-pw', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label for="tenant-new-pw" class="sr-only">Password Baru</label>
                                    <div class="relative">
                                        <input id="tenant-new-pw" type="password" placeholder="Password Baru" class="w-full px-3.5 py-2 pr-10 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#E5A93C] transition">
                                        <button type="button" onclick="togglePasswordVisibility('tenant-new-pw', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label for="tenant-confirm-pw" class="sr-only">Konfirmasi Password Baru</label>
                                    <div class="relative">
                                        <input id="tenant-confirm-pw" type="password" placeholder="Konfirmasi Password Baru" class="w-full px-3.5 py-2 pr-10 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#E5A93C] transition">
                                        <button type="button" onclick="togglePasswordVisibility('tenant-confirm-pw', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="button" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0C1314] border border-[#E5A93C]/50 text-xs font-bold text-[#E5A93C] hover:bg-[#E5A93C] hover:text-[#0C1314] transition">
                                    <i data-lucide="save" class="w-3.5 h-3.5"></i>
                                    <span>Simpan Perubahan</span>
                                </button>
                            </form>
                        </div>
                    </section>

                </div>
            </div>
        </main>
    </div>

    <!-- =========================================================
         MOBILE FIXED BOTTOM NAVIGATION BAR (Visible on Mobile/Tablet)
    ========================================================== -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-[#131E1F]/95 backdrop-blur-md border-t border-[#1E2E30] px-2 py-2">
        <div class="grid grid-cols-4 gap-1 max-w-md mx-auto">
            <a href="#beranda" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-slate-400 hover:text-slate-200 transition">
                <i data-lucide="home" class="w-5 h-5"></i>
                <span class="text-[10px] font-medium mt-1">Beranda</span>
            </a>
            <a href="#tagihan" class="relative flex flex-col items-center justify-center py-1.5 rounded-xl text-slate-400 hover:text-slate-200 transition">
                <span class="absolute top-0.5 right-3.5 w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                <i data-lucide="receipt" class="w-5 h-5"></i>
                <span class="text-[10px] font-medium mt-1">Tagihan</span>
            </a>
            <a href="#keluhan" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-slate-400 hover:text-slate-200 transition">
                <i data-lucide="wrench" class="w-5 h-5"></i>
                <span class="text-[10px] font-medium mt-1">Keluhan</span>
            </a>
            <a href="?role=penghuni" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[#E5A93C] bg-[#E5A93C]/10 transition">
                <i data-lucide="user" class="w-5 h-5"></i>
                <span class="text-[10px] font-bold mt-1">Profil</span>
            </a>
        </div>
    </nav>

</div>
