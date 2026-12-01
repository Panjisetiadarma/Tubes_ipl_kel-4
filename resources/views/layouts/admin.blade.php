<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pemilik Kost') — koStay</title>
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
                            neutral: '#0D191B',
                            surface: '#132428',
                            surfaceHover: '#192F34',
                            borderDark: '#213B40',
                            canvas: '#F6F8F7',
                            cardBorder: '#E4EBEB',
                            muted: '#647A7D',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-kostay-canvas text-kostay-neutral font-sans antialiased min-h-screen selection:bg-kostay-primary selection:text-kostay-neutral">

    @php
        $ownerName = $owner->name ?? 'Ibu Sri Wahyuni';
        $ownerInitials = collect(explode(' ', trim($ownerName)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'PK';

        $isDashboard = request()->routeIs('admin.dashboard');
        $isTenants = request()->routeIs('admin.tenants.*');
        $isFinance = request()->routeIs('admin.finance.*');
        $isComplaints = request()->routeIs('admin.complaints.*');
        $isProfile = request()->routeIs('admin.profile.*');

        $notifList = $notifications ?? [];
    @endphp

    <!-- Mobile Backdrop -->
    <div id="adminSidebarBackdrop" onclick="toggleAdminSidebar(false)" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-40 hidden lg:hidden"></div>

    <!-- Fixed Left Sidebar (Dark Teal #0D191B) -->
    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-[16.25rem] bg-kostay-neutral text-white flex flex-col border-r border-kostay-borderDark transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
        <!-- Brand Logo -->
        <div class="px-5 pt-5 pb-4 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-kostay-primary flex items-center justify-center text-kostay-neutral shadow-md shadow-kostay-primary/20 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <div>
                    <span class="text-lg font-extrabold tracking-tight text-white">koStay</span>
                    <span class="block text-[9.5px] font-bold text-kostay-primary tracking-[0.16em] uppercase -mt-0.5">Modern Living</span>
                </div>
            </a>

            <button type="button" onclick="toggleAdminSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-[#9DB2B5] hover:text-white hover:bg-kostay-surface" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Menu Section Label -->
        <div class="px-5 pt-3 pb-2">
            <p class="text-[10px] font-bold tracking-[0.14em] uppercase text-kostay-secondaryLight">Menu Utama</p>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isDashboard ? 'bg-kostay-secondary/20 text-white border border-kostay-secondary/40 font-semibold shadow-sm' : 'text-[#9DB2B5] hover:bg-kostay-surface hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4.5 h-4.5 {{ $isDashboard ? 'text-kostay-primary' : 'text-kostay-secondaryLight' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Dashboard</span>
                </span>
                @if ($isDashboard)
                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                @endif
            </a>

            <a href="{{ route('admin.tenants.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isTenants ? 'bg-kostay-secondary/20 text-white border border-kostay-secondary/40 font-semibold shadow-sm' : 'text-[#9DB2B5] hover:bg-kostay-surface hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4.5 h-4.5 {{ $isTenants ? 'text-kostay-primary' : 'text-kostay-secondaryLight' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Data Penghuni</span>
                </span>
                @if ($isTenants)
                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                @endif
            </a>

            <a href="{{ route('admin.finance.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isFinance ? 'bg-kostay-secondary/20 text-white border border-kostay-secondary/40 font-semibold shadow-sm' : 'text-[#9DB2B5] hover:bg-kostay-surface hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4.5 h-4.5 {{ $isFinance ? 'text-kostay-primary' : 'text-kostay-secondaryLight' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>Keuangan</span>
                </span>
                @if ($isFinance)
                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                @endif
            </a>

            <a href="{{ route('admin.complaints.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isComplaints ? 'bg-kostay-secondary/20 text-white border border-kostay-secondary/40 font-semibold shadow-sm' : 'text-[#9DB2B5] hover:bg-kostay-surface hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4.5 h-4.5 {{ $isComplaints ? 'text-kostay-primary' : 'text-kostay-secondaryLight' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                    <span>Keluhan</span>
                </span>
                @if (($pendingComplaintsBadge ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-kostay-primary text-kostay-neutral">
                        {{ $pendingComplaintsBadge }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.profile.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isProfile ? 'bg-kostay-secondary/20 text-white border border-kostay-secondary/40 font-semibold shadow-sm' : 'text-[#9DB2B5] hover:bg-kostay-surface hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4.5 h-4.5 {{ $isProfile ? 'text-kostay-primary' : 'text-kostay-secondaryLight' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Profil</span>
                </span>
                @if ($isProfile)
                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                @endif
            </a>
        </nav>

        <!-- Property Compact Info & Logout -->
        <div class="p-3.5 space-y-3 border-t border-kostay-borderDark/80">
            <div class="px-3.5 py-3 rounded-2xl bg-kostay-surface border border-kostay-borderDark">
                <p class="text-[10px] font-bold tracking-[0.12em] uppercase text-kostay-secondaryLight">Properti</p>
                <p class="text-xs font-bold text-kostay-tertiary mt-1">Kost koStay</p>
                <p class="text-[11px] text-[#9DB2B5] mt-0.5">{{ $totalRoomsBadge ?? 30 }} kamar &middot; Standar &amp; Eksklusif</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2 rounded-xl text-sm font-medium text-[#9DB2B5] hover:text-kostay-primary hover:bg-kostay-surface transition-colors cursor-pointer">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="lg:pl-[16.25rem] min-h-screen flex flex-col">
        <!-- Topbar -->
        <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-kostay-cardBorder px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar(true)" class="lg:hidden p-2 rounded-xl bg-kostay-canvas border border-kostay-cardBorder text-kostay-neutral hover:border-kostay-secondary cursor-pointer" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Breadcrumb -->
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm truncate">
                    <a href="{{ route('admin.dashboard') }}" class="text-kostay-muted hover:text-kostay-neutral font-medium transition-colors">koStay</a>
                    <span class="text-[#B6C4C6]">/</span>
                    <span class="font-bold text-kostay-neutral truncate">@yield('breadcrumb', 'Dashboard')</span>
                </nav>
            </div>

            <!-- Right Controls: Notifications + Owner Profile -->
            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <!-- Notification Dropdown -->
                <div class="relative">
                    <button type="button" id="notifBellBtn" onclick="toggleNotifDropdown()" class="relative p-2 rounded-xl text-kostay-muted hover:text-kostay-neutral hover:bg-kostay-canvas border border-transparent hover:border-kostay-cardBorder transition-colors cursor-pointer" aria-label="Notifikasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if (count($notifList) > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-kostay-primary ring-2 ring-white"></span>
                        @endif
                    </button>

                    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-72 sm:w-80 bg-white rounded-2xl border border-kostay-cardBorder shadow-xl shadow-kostay-neutral/10 p-3 z-50">
                        <div class="px-2 py-1.5 flex items-center justify-between border-b border-kostay-cardBorder mb-2">
                            <span class="text-xs font-bold text-kostay-neutral">Notifikasi Operasional</span>
                            <span class="text-[11px] font-semibold text-kostay-secondary">{{ count($notifList) }} info</span>
                        </div>
                        @forelse ($notifList as $item)
                            <a href="{{ $item['url'] }}" class="block p-2.5 rounded-xl hover:bg-kostay-canvas transition-colors">
                                <div class="flex items-start gap-2.5">
                                    <span class="mt-1 w-2 h-2 rounded-full shrink-0 {{ $item['tone'] === 'warning' ? 'bg-kostay-primary' : 'bg-kostay-secondary' }}"></span>
                                    <div>
                                        <p class="text-xs font-semibold text-kostay-neutral">{{ $item['title'] }}</p>
                                        <p class="text-[11px] text-kostay-muted mt-0.5">{{ $item['subtitle'] }}</p>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <p class="px-2 py-4 text-center text-xs text-kostay-muted">Semua tagihan dan keluhan terkendali.</p>
                        @endforelse
                    </div>
                </div>

                <div class="h-6 w-px bg-kostay-cardBorder hidden sm:block"></div>

                <!-- Owner Profile -->
                <a href="{{ route('admin.profile.index') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-full bg-kostay-neutral text-kostay-tertiary flex items-center justify-center font-extrabold text-xs shrink-0 ring-2 ring-kostay-primary/40 group-hover:ring-kostay-primary transition-all">
                        {{ $ownerInitials }}
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-xs font-bold text-kostay-neutral group-hover:text-kostay-secondary transition-colors">{{ $ownerName }}</p>
                        <p class="text-[11px] font-medium text-kostay-muted mt-0.5">Pemilik Kost</p>
                    </div>
                </a>
            </div>
        </header>

        <!-- Page Body -->
        <main class="flex-1 p-4 sm:p-6 lg:p-7 max-w-[1360px] w-full mx-auto space-y-5">
            @if (session('success'))
                <div class="px-4 py-3 rounded-xl bg-kostay-secondary/10 border border-kostay-secondary/30 text-kostay-neutral text-xs sm:text-sm font-medium flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-kostay-muted hover:text-kostay-neutral cursor-pointer">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-medium flex items-center justify-between gap-3">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 cursor-pointer">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>&bull; {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleAdminSidebar(open) {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function toggleNotifDropdown() {
            const dropdown = document.getElementById('notifDropdown');
            dropdown.classList.toggle('hidden');
        }

        document.addEventListener('click', function (event) {
            const btn = document.getElementById('notifBellBtn');
            const dropdown = document.getElementById('notifDropdown');
            if (btn && dropdown && !btn.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
