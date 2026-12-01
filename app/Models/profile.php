<?php
/**
 * KostPay — Pondok Khasanah
 * Main Profile Layout Wrapper (Front-End Only / Static Preview)
 *
 * URL Preview Routing:
 * - ?role=admin     -> Profil Ibu Kost / Admin (profileibukos.php)
 * - ?role=penghuni  -> Profil Penghuni / Tenant (profilepenghuni.php)
 */

$roleParam = isset($_GET['role']) ? strtolower(trim($_GET['role'])) : 'admin';
$activeRole = in_array($roleParam, ['admin', 'penghuni'], true) ? $roleParam : 'admin';

$pageTitle = $activeRole === 'admin'
    ? 'Profil Ibu Kost (Admin) — KostPay Pondok Khasanah'
    : 'Profil Penghuni — KostPay Pondok Khasanah';
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        kost: {
                            bg: '#0C1314',
                            surface: '#131E1F',
                            surfaceLight: '#172527',
                            border: '#1E2E30',
                            gold: '#E5A93C',
                            goldHover: '#D4982B',
                            emerald: '#10B981',
                            amber: '#F59E0B',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #0C1314;
            color: #F1F5F9;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }
        /* Custom subtle dark scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0C1314;
        }
        ::-webkit-scrollbar-thumb {
            background: #1E2E30;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #2C4346;
        }
    </style>
</head>
<body class="min-h-screen bg-[#0C1314] text-slate-100 antialiased selection:bg-[#E5A93C]/30 selection:text-[#E5A93C]">

    <?php
    if ($activeRole === 'penghuni') {
        include __DIR__ . '/profilepenghuni.php';
    } else {
        include __DIR__ . '/profileibukos.php';
    }
    ?>

    <!-- Initialize Lucide Icons & Visual Password Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon && window.lucide) {
                icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                lucide.createIcons();
            }
        }
    </script>
</body>
</html>
