<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Portal koStay</title>

    <!-- Google Fonts: Plus Jakarta Sans (sesuai Design System koStay) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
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
                            primary: '#EAA75D',       // Warm Golden Amber
                            primaryHover: '#F2B570',
                            secondary: '#4E878C',     // Muted Teal
                            secondaryLight: '#72A4A8',
                            tertiary: '#FBE6CD',      // Soft Sand Cream
                            neutral: '#0D191B',       // Base Dark Neutral
                            deep: '#070E10',          // Deepest Shadow
                            surface: '#122124',       // Elevated Surface
                            card: '#16272B',          // Card Surface
                            cardBorder: '#243C42',    // Subtle Border
                            subtext: '#9DB2B5',       // Muted Text
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Latar belakang geometris lengkung bercahaya dengan palet #0D191B, #4E878C, #EAA75D, #FBE6CD */
        .auth-backdrop {
            background: radial-gradient(circle at 50% 50%, #0D191B 0%, #070E10 70%, #04090A 100%);
        }

        .arc-top-right {
            background: radial-gradient(circle at 32% 68%, rgba(234, 167, 93, 0.24) 0%, rgba(78, 135, 140, 0.22) 34%, rgba(13, 25, 27, 0.92) 68%, rgba(7, 14, 16, 0.98) 100%);
            box-shadow:
                inset 5px 5px 0 0 rgba(234, 167, 93, 0.72),
                inset 12px 12px 45px rgba(234, 167, 93, 0.24),
                -24px 20px 90px -15px rgba(234, 167, 93, 0.22);
        }

        .arc-bottom-left {
            background: radial-gradient(circle at 72% 28%, rgba(78, 135, 140, 0.34) 0%, rgba(18, 33, 36, 0.88) 48%, rgba(7, 14, 16, 0.98) 100%);
            box-shadow:
                inset -5px -5px 0 0 rgba(78, 135, 140, 0.85),
                inset -14px -14px 48px rgba(78, 135, 140, 0.28),
                24px -20px 90px -15px rgba(78, 135, 140, 0.24);
        }

        .diagonal-seam {
            background: linear-gradient(90deg, transparent 0%, rgba(251, 230, 205, 0.14) 30%, rgba(234, 167, 93, 0.26) 50%, rgba(78, 135, 140, 0.24) 70%, transparent 100%);
        }

        .login-glass-card {
            background: linear-gradient(155deg, rgba(22, 39, 43, 0.68) 0%, rgba(13, 25, 27, 0.82) 52%, rgba(10, 20, 22, 0.9) 100%);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(251, 230, 205, 0.16);
            box-shadow:
                0 28px 70px -18px rgba(0, 0, 0, 0.78),
                0 0 48px -18px rgba(234, 167, 93, 0.16),
                inset 0 1px 0 0 rgba(251, 230, 205, 0.14);
        }

        .pill-input {
            background: rgba(13, 25, 27, 0.56);
            border: 1px solid rgba(157, 178, 181, 0.28);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .pill-input:hover {
            border-color: rgba(251, 230, 205, 0.42);
        }

        .pill-input:focus {
            outline: none;
            background: rgba(18, 33, 36, 0.78);
            border-color: #EAA75D;
            box-shadow: 0 0 0 3px rgba(234, 167, 93, 0.16);
        }

        /* Hilangkan latar autofill browser yang terang agar tetap menyatu dengan tema gelap */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #FBE6CD;
            -webkit-box-shadow: 0 0 0px 1000px #101E21 inset;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="auth-backdrop min-h-screen text-white font-sans antialiased selection:bg-kostay-primary selection:text-kostay-neutral relative overflow-x-hidden flex flex-col justify-between">

    <!-- Background Abstract Curved Shapes -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none select-none z-0" aria-hidden="true">
        <div class="diagonal-seam absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[160vw] h-[1.5px] rotate-[38deg] opacity-75"></div>
        <div class="arc-top-right absolute -top-[18vw] -right-[24vw] sm:-top-[10vw] sm:-right-[14vw] w-[88vw] h-[88vw] sm:w-[64vw] sm:h-[64vw] max-w-[820px] max-h-[820px] rounded-full"></div>
        <div class="arc-bottom-left absolute -bottom-[26vw] -left-[32vw] sm:-bottom-[18vw] sm:-left-[20vw] w-[96vw] h-[96vw] sm:w-[68vw] sm:h-[68vw] max-w-[860px] max-h-[860px] rounded-full"></div>
        <div class="absolute top-1/4 left-1/4 w-72 h-72 rounded-full bg-kostay-secondary/10 blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-72 h-72 rounded-full bg-kostay-primary/10 blur-3xl"></div>
    </div>

    <!-- Top Bar Minimal: Navigasi Kembali ke Beranda -->
    <header class="relative z-10 w-full max-w-6xl mx-auto px-5 sm:px-8 pt-6 flex items-center justify-between">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-kostay-surface/75 hover:bg-kostay-card border border-kostay-cardBorder/80 text-xs sm:text-sm font-semibold text-kostay-subtext hover:text-kostay-tertiary backdrop-blur-md transition-all group">
            <svg class="w-4 h-4 text-kostay-primary group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>

        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-kostay-primary to-kostay-tertiary flex items-center justify-center text-kostay-neutral shadow-md shadow-kostay-primary/20 group-hover:scale-105 transition-transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <span class="text-lg font-extrabold tracking-tight text-white group-hover:text-kostay-tertiary transition-colors">koStay</span>
        </a>
    </header>

    <!-- Main Centered Login Card -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-10">
        <div class="login-glass-card w-full max-w-[430px] rounded-3xl px-7 py-9 sm:px-10 sm:py-11">

            <!-- Header Card -->
            <div class="text-center mb-8">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-kostay-secondary/15 border border-kostay-secondary/35 text-kostay-secondaryLight text-[11px] font-bold uppercase tracking-widest mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                    Portal Penghuni &amp; Admin
                </span>
                <h1 class="text-3xl sm:text-[34px] font-extrabold tracking-tight text-kostay-tertiary leading-tight">
                    Login
                </h1>
                <p class="text-xs sm:text-sm text-kostay-subtext mt-2">
                    Masuk untuk mengelola sewa, tagihan, dan layanan kamar.
                </p>
            </div>

            <!-- Session Status Alert -->
            @if (session('status'))
                <div class="mb-5 px-4 py-3 rounded-2xl bg-kostay-secondary/20 border border-kostay-secondary/45 text-kostay-tertiary text-xs sm:text-sm font-medium flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-kostay-secondaryLight shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Session Error Alert -->
            @if (session('error'))
                <div class="mb-5 px-4 py-3 rounded-2xl bg-rose-500/15 border border-rose-400/35 text-rose-200 text-xs sm:text-sm font-medium flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-rose-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Validation Errors Alert -->
            @if ($errors->any())
                <div class="mb-5 px-4 py-3 rounded-2xl bg-rose-500/15 border border-rose-400/35 text-rose-200 text-xs sm:text-sm font-medium flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-rose-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf

                <!-- Email Field (Pill Outlined) -->
                <div>
                    <label for="email" class="sr-only">Alamat Email</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-kostay-subtext pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="Email"
                            class="pill-input w-full rounded-full pl-11 pr-5 py-3.5 text-sm text-kostay-tertiary placeholder-kostay-subtext/80"
                        >
                    </div>
                </div>

                <!-- Password Field (Pill Outlined) -->
                <div>
                    <label for="password" class="sr-only">Kata Sandi</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-kostay-subtext pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Password"
                            class="pill-input w-full rounded-full pl-11 pr-12 py-3.5 text-sm text-kostay-tertiary placeholder-kostay-subtext/80"
                        >
                        <button
                            type="button"
                            id="togglePasswordBtn"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-4 text-kostay-subtext hover:text-kostay-primary transition-colors focus:outline-none"
                        >
                            <svg id="eyeOpenIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eyeClosedIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password Row -->
                <div class="flex items-center justify-between text-xs sm:text-[13px] px-1 pt-0.5">
                    <label for="remember" class="inline-flex items-center gap-2.5 cursor-pointer select-none text-kostay-subtext hover:text-kostay-tertiary transition-colors">
                        <input
                            id="remember"
                            type="checkbox"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 rounded border border-kostay-cardBorder bg-kostay-neutral text-kostay-primary focus:ring-2 focus:ring-kostay-primary/40 focus:ring-offset-0 accent-[#EAA75D] cursor-pointer"
                        >
                        <span>Ingat saya</span>
                    </label>

                    <button
                        type="button"
                        onclick="openHelpModal('forgot')"
                        class="text-kostay-subtext hover:text-kostay-primary font-medium transition-colors"
                    >
                        Lupa password?
                    </button>
                </div>

                <!-- Full-Width Primary CTA Pill Button -->
                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full py-3.5 px-6 rounded-full bg-kostay-primary hover:bg-kostay-primaryHover active:scale-[0.99] text-kostay-neutral font-extrabold text-sm sm:text-base tracking-wide shadow-lg shadow-kostay-primary/25 hover:shadow-xl hover:shadow-kostay-primary/35 transition-all cursor-pointer"
                    >
                        Login
                    </button>
                </div>
            </form>

            <!-- Bottom Link -->
            <p class="mt-7 text-center text-xs sm:text-[13px] text-kostay-subtext">
                Belum punya akun?
                <button
                    type="button"
                    onclick="openHelpModal('register')"
                    class="font-bold text-kostay-tertiary hover:text-kostay-primary transition-colors ml-1"
                >
                    Hubungi Pengelola
                </button>
            </p>
        </div>
    </main>

    <!-- Subtle Footer -->
    <footer class="relative z-10 pb-5 text-center text-[11px] text-kostay-subtext/60 px-4">
        &copy; {{ date('Y') }} koStay &bull; Sistem Manajemen &amp; Pembayaran Kost
    </footer>

    <!-- Modal Bantuan (Lupa Password / Pendaftaran Akun Penghuni) -->
    <div id="helpModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
        <div class="bg-kostay-card border border-kostay-cardBorder rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl relative">
            <button
                type="button"
                onclick="closeHelpModal()"
                aria-label="Tutup modal"
                class="absolute top-4 right-4 w-8 h-8 rounded-full bg-kostay-surface hover:bg-kostay-neutral border border-kostay-cardBorder flex items-center justify-center text-kostay-subtext hover:text-white transition-colors"
            >
                &times;
            </button>

            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-kostay-primary/15 border border-kostay-primary/30 text-kostay-primary text-[11px] font-bold uppercase tracking-wider mb-3">
                Bantuan Akses Portal
            </div>

            <h2 id="helpModalTitle" class="text-xl font-extrabold text-kostay-tertiary">
                Bantuan Login koStay
            </h2>

            <p id="helpModalDesc" class="text-sm text-kostay-subtext mt-2 leading-relaxed">
                Silakan hubungi pengelola kost untuk bantuan reset kata sandi atau pembuatan akun penghuni baru.
            </p>

            <div class="mt-5 p-4 rounded-2xl bg-kostay-surface border border-kostay-cardBorder text-xs text-kostay-subtext space-y-1.5">
                <p class="font-bold text-kostay-tertiary">Pengelola koStay</p>
                <p>WhatsApp: <span class="text-kostay-primary font-semibold">0812-3456-7890</span></p>
                <p>Email: <span class="text-kostay-secondaryLight font-semibold">admin@kostay.com</span></p>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                <a
                    id="helpModalWaLink"
                    href="https://wa.me/6281234567890"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral text-xs sm:text-sm font-extrabold transition-all"
                >
                    Chat WhatsApp Admin
                </a>
                <button
                    type="button"
                    onclick="closeHelpModal()"
                    class="px-5 py-3 rounded-full bg-kostay-surface hover:bg-kostay-neutral border border-kostay-cardBorder text-kostay-tertiary text-xs sm:text-sm font-semibold transition-all"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        // Toggle Show/Hide Password
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        const eyeOpenIcon = document.getElementById('eyeOpenIcon');
        const eyeClosedIcon = document.getElementById('eyeClosedIcon');

        togglePasswordBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeOpenIcon.classList.toggle('hidden', isPassword);
            eyeClosedIcon.classList.toggle('hidden', !isPassword);
        });

        // Help Modal Logic
        const helpModal = document.getElementById('helpModal');
        const helpModalTitle = document.getElementById('helpModalTitle');
        const helpModalDesc = document.getElementById('helpModalDesc');
        const helpModalWaLink = document.getElementById('helpModalWaLink');

        function openHelpModal(type) {
            if (type === 'forgot') {
                helpModalTitle.textContent = 'Lupa Kata Sandi?';
                helpModalDesc.textContent = 'Demi keamanan akun penghuni, pengaturan ulang kata sandi dilakukan langsung melalui verifikasi Admin / Pengelola koStay.';
                helpModalWaLink.href = 'https://wa.me/6281234567890?text=' + encodeURIComponent('Halo Admin koStay, saya lupa kata sandi akun portal saya dan ingin melakukan reset password.');
            } else {
                helpModalTitle.textContent = 'Pembuatan Akun Penghuni';
                helpModalDesc.textContent = 'Akun portal koStay dibuatkan oleh pengelola setelah kontrak sewa kamar dikonfirmasi. Hubungi admin untuk aktivasi akun atau survei kamar.';
                helpModalWaLink.href = 'https://wa.me/6281234567890?text=' + encodeURIComponent('Halo Admin koStay, saya ingin mendaftar / menanyakan akun portal penghuni koStay.');
            }

            helpModal.classList.remove('hidden');
            helpModal.classList.add('flex');
        }

        function closeHelpModal() {
            helpModal.classList.add('hidden');
            helpModal.classList.remove('flex');
        }

        helpModal.addEventListener('click', (event) => {
            if (event.target === helpModal) {
                closeHelpModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !helpModal.classList.contains('hidden')) {
                closeHelpModal();
            }
        });
    </script>
</body>
</html>
