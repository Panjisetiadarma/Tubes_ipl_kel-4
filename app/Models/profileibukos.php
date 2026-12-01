<?php
/**
 * KostPay — Pondok Khasanah
 * Komponen Tampilan Profil Ibu Kost / Admin (Front-End Only / Static View)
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

        <!-- Property Selector -->
        <div class="px-4 pt-4 pb-2">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 px-2 mb-2">Property</p>
            <div class="flex items-center justify-between px-3 py-2.5 rounded-xl bg-[#0C1314]/80 border border-[#1E2E30]">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-2 h-2 rounded-full bg-[#10B981] shrink-0"></span>
                    <span class="text-xs font-medium text-slate-200 truncate">Pondok Khasanah - Utama</span>
                </div>
                <i data-lucide="chevrons-up-down" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-3 py-3 space-y-1 overflow-y-auto">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 px-3 mb-2">Panel Pengelola</p>

            <a href="#ringkasan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-100 hover:bg-[#1E2E30]/50 transition">
                <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                <span class="truncate">Dashboard / Ringkasan</span>
            </a>

            <a href="#kamar" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-100 hover:bg-[#1E2E30]/50 transition">
                <i data-lucide="door-open" class="w-4 h-4 shrink-0"></i>
                <span class="truncate">Manajemen Kamar & Hunian</span>
            </a>

            <a href="#tagihan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-100 hover:bg-[#1E2E30]/50 transition">
                <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i>
                <span class="truncate">Tagihan & Pembayaran</span>
            </a>

            <a href="#verifikasi" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-100 hover:bg-[#1E2E30]/50 transition">
                <span class="flex items-center gap-3 min-w-0">
                    <i data-lucide="file-check-2" class="w-4 h-4 shrink-0"></i>
                    <span class="truncate">Verifikasi Transfer</span>
                </span>
                <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-[#F59E0B]/15 text-[#F59E0B] border border-[#F59E0B]/30 shrink-0">1 Baru</span>
            </a>

            <a href="#keluhan" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-100 hover:bg-[#1E2E30]/50 transition">
                <span class="flex items-center gap-3 min-w-0">
                    <i data-lucide="wrench" class="w-4 h-4 shrink-0"></i>
                    <span class="truncate">Tiket Keluhan & Servis</span>
                </span>
                <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-[#E5A93C]/15 text-[#E5A93C] border border-[#E5A93C]/30 shrink-0">2 Tiket</span>
            </a>

            <a href="?role=penghuni" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-[#E5A93C] hover:bg-[#1E2E30]/50 transition" title="Preview tampilan portal penghuni">
                <span class="flex items-center gap-3 min-w-0">
                    <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                    <span class="truncate">Mode Portal Penghuni</span>
                </span>
                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 shrink-0 opacity-70"></i>
            </a>

            <a href="#laporan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-100 hover:bg-[#1E2E30]/50 transition">
                <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0"></i>
                <span class="truncate">Laporan Keuangan & Kuitansi</span>
            </a>

            <!-- Active Menu Item -->
            <a href="?role=admin" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold bg-[#E5A93C] text-[#0C1314] shadow-md shadow-[#E5A93C]/15 transition">
                <i data-lucide="settings" class="w-4 h-4 shrink-0"></i>
                <span class="truncate">Pengaturan Kost & Akun</span>
            </a>
        </nav>

        <!-- Sidebar Footer Profile Mini -->
        <div class="p-4 border-t border-[#1E2E30]">
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-[#0C1314]/60 border border-[#1E2E30]">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#E5A93C] to-[#B47B1B] text-[#0C1314] font-bold text-xs flex items-center justify-center shrink-0">
                    SW
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-white truncate">Ibu Sri Wahyuni</p>
                    <p class="text-[11px] text-slate-400 truncate">Pemilik / Admin Kost</p>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
                        <span class="text-[10px] text-[#10B981] font-medium">Online</span>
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
                    <p class="text-[11px] text-slate-400 mt-0.5">Pondok Khasanah</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="?role=penghuni" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-[#0C1314] border border-[#1E2E30] text-[11px] font-medium text-slate-300 hover:border-[#E5A93C]/50 hover:text-[#E5A93C] transition">
                    <i data-lucide="repeat" class="w-3 h-3"></i>
                    <span>Penghuni</span>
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
                <input type="text" placeholder="Cari menu atau data..." class="w-full pl-10 pr-4 py-2 rounded-xl bg-[#131E1F] border border-[#1E2E30] text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-[#E5A93C]/60 transition" readonly>
            </div>
            <div class="flex items-center gap-3">
                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-[#131E1F] border border-[#1E2E30] text-xs text-slate-300">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#E5A93C]"></i>
                    <span>Selasa, 1 Des 2026 • 20:27 WIB</span>
                </div>
                <a href="?role=penghuni" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#131E1F] border border-[#1E2E30] text-xs font-medium text-slate-300 hover:border-[#E5A93C]/50 hover:text-[#E5A93C] transition">
                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                    <span>Preview Mode Penghuni</span>
                </a>
                <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#E5A93C] hover:bg-[#D4982B] text-[#0C1314] text-xs font-bold transition shadow-md shadow-[#E5A93C]/10">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Transaksi Baru</span>
                </button>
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
                        <span>Pengaturan</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-600"></i>
                        <span class="text-slate-200 font-medium">Profil Ibu Kost</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">Profil Pengelola & Pengaturan Kost</h1>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1">Kelola identitas pemilik, rekening bank penerima sewa, kontak WhatsApp showcase, dan keamanan akses sistem.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2 self-start sm:self-center">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#10B981]/10 border border-[#10B981]/30 text-[#10B981] text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
                        Mode: Admin Utama | Aktif
                    </span>
                </div>
            </div>

            <!-- =====================================================
                 ROW 1: HEADER & IDENTITAS UTAMA + STATISTIK RINGKAS
            ====================================================== -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

                <!-- Header & Identitas Utama Card -->
                <section class="xl:col-span-7 bg-[#131E1F] border border-[#1E2E30] rounded-2xl p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-4 mb-5">
                        <div class="flex items-center gap-4">
                            <div class="relative shrink-0">
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-[#E5A93C] via-[#D4982B] to-[#9A6815] p-0.5 shadow-lg shadow-[#E5A93C]/10">
                                    <div class="w-full h-full rounded-[14px] bg-[#131E1F] flex items-center justify-center text-xl sm:text-2xl font-extrabold text-[#E5A93C]">
                                        SW
                                    </div>
                                </div>
                                <span class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-[#10B981] border-2 border-[#131E1F] flex items-center justify-center">
                                    <i data-lucide="check" class="w-3 h-3 text-[#0C1314] stroke-[3]"></i>
                                </span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-lg sm:text-xl font-bold text-white">Ibu Sri Wahyuni</h2>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#E5A93C]/15 text-[#E5A93C] border border-[#E5A93C]/30">
                                        Pemilik / Admin Kost
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 mt-2 text-xs text-slate-400">
                                    <span>Info Rute Akses:</span>
                                    <code class="px-2 py-0.5 rounded-md bg-[#0C1314] border border-[#1E2E30] font-mono text-[11px] text-slate-200">/admin/dashboard</code>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs font-medium text-slate-300 hover:border-[#E5A93C]/50 hover:text-[#E5A93C] transition shrink-0">
                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                            <span>Ubah Data</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-[#1E2E30]">
                        <div class="bg-[#0C1314]/50 rounded-xl p-3 border border-[#1E2E30]/70">
                            <p class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                <i data-lucide="mail" class="w-3.5 h-3.5 text-[#E5A93C]"></i>
                                Email
                            </p>
                            <p class="text-xs sm:text-sm font-semibold text-white mt-1 truncate">ibukost@kostay.com</p>
                        </div>
                        <div class="bg-[#0C1314]/50 rounded-xl p-3 border border-[#1E2E30]/70">
                            <p class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                <i data-lucide="phone" class="w-3.5 h-3.5 text-[#10B981]"></i>
                                No. HP / WhatsApp
                            </p>
                            <p class="text-xs sm:text-sm font-semibold text-white mt-1 font-mono">081234567891</p>
                        </div>
                        <div class="bg-[#0C1314]/50 rounded-xl p-3 border border-[#1E2E30]/70">
                            <p class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#10B981]"></i>
                                Status Akun
                            </p>
                            <p class="text-xs sm:text-sm font-semibold text-[#10B981] mt-1">Aktif & Terverifikasi</p>
                        </div>
                    </div>
                </section>

                <!-- Statistik Ringkas Card -->
                <section class="xl:col-span-5 bg-[#131E1F] border border-[#1E2E30] rounded-2xl p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-white flex items-center gap-2">
                            <i data-lucide="activity" class="w-4 h-4 text-[#E5A93C]"></i>
                            Statistik Ringkas Sistem
                        </h3>
                        <span class="text-[11px] text-slate-400">Pondok Khasanah</span>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-[#0C1314]/70 border border-[#1E2E30] rounded-xl p-3.5 flex flex-col justify-between">
                            <div class="w-8 h-8 rounded-lg bg-[#E5A93C]/10 border border-[#E5A93C]/20 flex items-center justify-center text-[#E5A93C] mb-3">
                                <i data-lucide="building-2" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400">Unit Dikelola</p>
                                <p class="text-base sm:text-lg font-bold text-white mt-0.5">24 Kamar</p>
                            </div>
                        </div>

                        <div class="bg-[#0C1314]/70 border border-[#1E2E30] rounded-xl p-3.5 flex flex-col justify-between">
                            <div class="w-8 h-8 rounded-lg bg-[#10B981]/10 border border-[#10B981]/20 flex items-center justify-center text-[#10B981] mb-3">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400">Status Sistem</p>
                                <p class="text-base sm:text-lg font-bold text-[#10B981] mt-0.5">Aktif</p>
                            </div>
                        </div>

                        <div class="bg-[#0C1314]/70 border border-[#1E2E30] rounded-xl p-3.5 flex flex-col justify-between">
                            <div class="w-8 h-8 rounded-lg bg-[#10B981]/10 border border-[#10B981]/20 flex items-center justify-center text-[#10B981] mb-3">
                                <i data-lucide="file-badge" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400">Kuitansi Otomatis</p>
                                <p class="text-base sm:text-lg font-bold text-[#10B981] mt-0.5">On</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3.5 border-t border-[#1E2E30] flex items-center justify-between text-xs">
                        <span class="text-slate-400">Alamat Properti</span>
                        <span class="text-slate-200 font-medium text-right">Jl. Ibu Ganirah No. 123, Cimahi</span>
                    </div>
                </section>
            </div>

            <!-- =====================================================
                 ROW 2: 3-COLUMN CARDS (REKENING, WHATSAPP, KEAMANAN)
            ====================================================== -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                <!-- Kartu Pengaturan Rekening & Kuitansi Digital -->
                <section class="bg-[#131E1F] border border-[#1E2E30] rounded-2xl p-5 sm:p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-[#E5A93C]/10 border border-[#E5A93C]/25 flex items-center justify-center text-[#E5A93C]">
                                    <i data-lucide="landmark" class="w-4 h-4"></i>
                                </div>
                                <h3 class="text-sm sm:text-base font-bold text-white leading-snug">Rekening & Kuitansi Digital</h3>
                            </div>
                        </div>

                        <div class="bg-[#0C1314]/80 border border-[#1E2E30] rounded-xl p-4 space-y-3">
                            <div>
                                <p class="text-[11px] text-slate-400">Nama Bank</p>
                                <p class="text-sm font-semibold text-white mt-0.5">Bank Central Asia (BCA)</p>
                            </div>
                            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-[#1E2E30]/70">
                                <div>
                                    <p class="text-[11px] text-slate-400">No. Rekening</p>
                                    <p class="text-sm font-bold font-mono text-[#E5A93C] mt-0.5">8172-9634-5677</p>
                                </div>
                                <div>
                                    <p class="text-[11px] text-slate-400">Atas Nama</p>
                                    <p class="text-sm font-semibold text-white mt-0.5">SRI WAHYUNI</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 p-3.5 rounded-xl bg-[#10B981]/5 border border-[#10B981]/20">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-slate-200">Kuitansi Digital Otomatis (PDF Berstempel)</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#10B981]/15 text-[#10B981] border border-[#10B981]/30 shrink-0">
                                    Aktif
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1.5 leading-relaxed">
                                Setiap verifikasi bukti transfer akan menerbitkan kuitansi PDF berstempel resmi Kost Pondok Khasanah secara otomatis.
                            </p>
                        </div>
                    </div>

                    <button type="button" class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs font-semibold text-slate-200 hover:border-[#E5A93C]/50 hover:text-[#E5A93C] transition">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                        <span>Kelola Rekening & Stempel PDF</span>
                    </button>
                </section>

                <!-- Kartu Kontak WhatsApp Publik (Showcase) -->
                <section class="bg-[#131E1F] border border-[#1E2E30] rounded-2xl p-5 sm:p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-[#10B981]/10 border border-[#10B981]/25 flex items-center justify-center text-[#10B981]">
                                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                                </div>
                                <h3 class="text-sm sm:text-base font-bold text-white leading-snug">Kontak WhatsApp Publik</h3>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#E5A93C]/15 text-[#E5A93C] border border-[#E5A93C]/30">Showcase</span>
                        </div>

                        <div class="bg-[#0C1314]/80 border border-[#1E2E30] rounded-xl p-4 space-y-3">
                            <div>
                                <p class="text-[11px] text-slate-400">No. WhatsApp Official</p>
                                <p class="text-base font-bold font-mono text-white mt-0.5">081234567891</p>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-[#10B981] font-medium pt-2 border-t border-[#1E2E30]/70">
                                <i data-lucide="link-2" class="w-3.5 h-3.5 shrink-0"></i>
                                <span>Terhubung ke Tombol CTA WhatsApp Publik</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <p class="text-[11px] font-medium text-slate-400 mb-1.5">Template Pesan Calon Penghuni</p>
                            <div class="p-3 rounded-xl bg-[#0C1314]/60 border border-[#1E2E30] text-xs text-slate-300 leading-relaxed italic">
                                "Halo Pengelola Kost Pondok Khasanah, saya tertarik menyewa kamar dan ingin menanyakan ketersediaan unit..."
                            </div>
                        </div>
                    </div>

                    <button type="button" class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs font-semibold text-slate-200 hover:border-[#10B981]/50 hover:text-[#10B981] transition">
                        <i data-lucide="external-link" class="w-4 h-4"></i>
                        <span>Tes Tautan WhatsApp</span>
                    </button>
                </section>

                <!-- Kartu Keamanan Akun (UI Saja) -->
                <section class="bg-[#131E1F] border border-[#1E2E30] rounded-2xl p-5 sm:p-6 flex flex-col justify-between md:col-span-2 xl:col-span-1">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-[#E5A93C]/10 border border-[#E5A93C]/25 flex items-center justify-center text-[#E5A93C]">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </div>
                                <h3 class="text-sm sm:text-base font-bold text-white leading-snug">Keamanan Akun</h3>
                            </div>
                            <span class="text-[11px] text-[#10B981] font-medium">Terenkripsi</span>
                        </div>

                        <form onsubmit="return false;" class="space-y-3.5">
                            <div>
                                <label for="admin-old-pw" class="block text-[11px] font-medium text-slate-400 mb-1.5">Password Lama</label>
                                <div class="relative">
                                    <input id="admin-old-pw" type="password" value="••••••••••" class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#E5A93C] transition">
                                    <button type="button" onclick="togglePasswordVisibility('admin-old-pw', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="admin-new-pw" class="block text-[11px] font-medium text-slate-400 mb-1.5">Password Baru</label>
                                <div class="relative">
                                    <input id="admin-new-pw" type="password" placeholder="Masukkan password baru" class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#E5A93C] transition">
                                    <button type="button" onclick="togglePasswordVisibility('admin-new-pw', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="admin-confirm-pw" class="block text-[11px] font-medium text-slate-400 mb-1.5">Konfirmasi Password Baru</label>
                                <div class="relative">
                                    <input id="admin-confirm-pw" type="password" placeholder="Ulangi password baru" class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-[#0C1314] border border-[#1E2E30] text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#E5A93C] transition">
                                    <button type="button" onclick="togglePasswordVisibility('admin-confirm-pw', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="button" class="mt-2 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#E5A93C] hover:bg-[#D4982B] text-[#0C1314] text-xs font-bold transition shadow-md shadow-[#E5A93C]/10">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </form>
                    </div>
                </section>
            </div>

        </main>
    </div>

    <!-- =========================================================
         MOBILE FIXED BOTTOM NAVIGATION BAR (Visible on Mobile/Tablet)
    ========================================================== -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-[#131E1F]/95 backdrop-blur-md border-t border-[#1E2E30] px-2 py-2">
        <div class="grid grid-cols-4 gap-1 max-w-md mx-auto">
            <a href="#ringkasan" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-slate-400 hover:text-slate-200 transition">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span class="text-[10px] font-medium mt-1">Ringkasan</span>
            </a>
            <a href="#kamar" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-slate-400 hover:text-slate-200 transition">
                <i data-lucide="door-open" class="w-5 h-5"></i>
                <span class="text-[10px] font-medium mt-1">Kamar</span>
            </a>
            <a href="#verifikasi" class="relative flex flex-col items-center justify-center py-1.5 rounded-xl text-slate-400 hover:text-slate-200 transition">
                <span class="absolute top-0.5 right-3 px-1.5 py-0.2 text-[9px] font-bold rounded-full bg-[#F59E0B] text-[#0C1314]">1</span>
                <i data-lucide="file-check-2" class="w-5 h-5"></i>
                <span class="text-[10px] font-medium mt-1">Verifikasi</span>
            </a>
            <a href="?role=admin" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[#E5A93C] bg-[#E5A93C]/10 transition">
                <i data-lucide="user-cog" class="w-5 h-5"></i>
                <span class="text-[10px] font-bold mt-1">Profil</span>
            </a>
        </div>
    </nav>

</div>
