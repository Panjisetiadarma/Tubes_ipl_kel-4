<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Portal — koStay</title>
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
                            surface: '#122124',
                            card: '#16272B',
                            cardBorder: '#20363B',
                            subtext: '#9DB2B5',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-kostay-neutral text-white font-sans antialiased min-h-screen flex items-center justify-center p-4 relative overflow-hidden selection:bg-kostay-primary selection:text-kostay-neutral">

    <!-- Ambient Glow -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-kostay-secondary/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-kostay-primary/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10 space-y-6">
        <!-- Brand Header -->
        <div class="text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl bg-kostay-primary flex items-center justify-center text-kostay-neutral font-extrabold shadow-lg shadow-kostay-primary/20 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <div class="text-left">
                    <span class="text-2xl font-extrabold tracking-tight text-white">koStay</span>
                    <span class="block text-[10px] font-bold text-kostay-secondaryLight uppercase tracking-widest -mt-1">Portal Penghuni</span>
                </div>
            </a>
            <p class="text-sm text-kostay-subtext">Masuk untuk melihat tagihan sewa, unggah bukti bayar, dan ajukan keluhan kamar.</p>
        </div>

        <!-- Login Card -->
        <div class="bg-kostay-card border border-kostay-cardBorder rounded-2xl p-6 sm:p-8 shadow-2xl space-y-6">
            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-kostay-tertiary mb-2">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="nama@kostay.com"
                        class="w-full px-4 py-3 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder-kostay-subtext/50 focus:outline-none focus:border-kostay-primary focus:ring-1 focus:ring-kostay-primary transition-colors"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-kostay-tertiary mb-2">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder-kostay-subtext/50 focus:outline-none focus:border-kostay-primary focus:ring-1 focus:ring-kostay-primary transition-colors"
                    >
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-kostay-subtext cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded bg-kostay-neutral border-kostay-cardBorder text-kostay-primary focus:ring-kostay-primary">
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ route('home') }}" class="text-kostay-secondaryLight hover:text-kostay-tertiary transition-colors">
                        &larr; Kembali ke Beranda
                    </a>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl text-sm font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-lg shadow-kostay-primary/20 transition-all cursor-pointer">
                    Masuk ke Dashboard
                </button>
            </form>

            <!-- Demo Helper -->
            <div class="pt-4 border-t border-kostay-cardBorder">
                <div class="flex items-center justify-between gap-3 p-3.5 rounded-xl bg-kostay-surface border border-kostay-cardBorder">
                    <div class="text-xs">
                        <p class="font-semibold text-kostay-tertiary">Akun Demo Penghuni</p>
                        <p class="text-kostay-subtext mt-0.5 font-mono text-[11px]">panji@kostay.com / password123</p>
                    </div>
                    <button
                        type="button"
                        onclick="document.getElementById('email').value='panji@kostay.com'; document.getElementById('password').value='password123';"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-kostay-primary/60 text-kostay-primary hover:bg-kostay-primary/10 transition-colors shrink-0 cursor-pointer"
                    >
                        Isi Otomatis
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
