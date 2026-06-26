<?php
// header.php - Dipanggil di semua halaman dengan: include 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do App</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js CDN (animasi & interaktivitas) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons CDN -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <script>
        // Konfigurasi warna custom Tailwind
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        mint: {
                            50:  '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    },
                    animation: {
                        'fade-in-down': 'fadeInDown 0.5s ease both',
                        'fade-in-up':   'fadeInUp 0.4s ease both',
                        'pop-in':       'popIn 0.3s cubic-bezier(0.175,0.885,0.32,1.275) both',
                        'slide-in':     'slideIn 0.35s ease both',
                    },
                    keyframes: {
                        fadeInDown: {
                            '0%':   { opacity: '0', transform: 'translateY(-16px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeInUp: {
                            '0%':   { opacity: '0', transform: 'translateY(16px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        popIn: {
                            '0%':   { opacity: '0', transform: 'scale(0.85)' },
                            '100%': { opacity: '1', transform: 'scale(1)' },
                        },
                        slideIn: {
                            '0%':   { opacity: '0', transform: 'translateX(-12px)' },
                            '100%': { opacity: '1', transform: 'translateX(0)' },
                        },
                    }
                }
            }
        }
    </script>

    <style>
        /* Scrollbar custom */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f0fdf4; }
        ::-webkit-scrollbar-thumb { background: #86efac; border-radius: 99px; }

        /* Animasi stagger untuk task list */
        .task-item:nth-child(1)  { animation-delay: 0.05s; }
        .task-item:nth-child(2)  { animation-delay: 0.10s; }
        .task-item:nth-child(3)  { animation-delay: 0.15s; }
        .task-item:nth-child(4)  { animation-delay: 0.20s; }
        .task-item:nth-child(5)  { animation-delay: 0.25s; }
        .task-item:nth-child(6)  { animation-delay: 0.30s; }
        .task-item:nth-child(7)  { animation-delay: 0.35s; }
        .task-item:nth-child(8)  { animation-delay: 0.40s; }

        /* Strikethrough animasi */
        .line-through-anim {
            position: relative;
        }
        .line-through-anim::after {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            width: 0; height: 2px;
            background: #16a34a;
            transition: width 0.4s ease;
        }
        .done .line-through-anim::after { width: 100%; }
    </style>
</head>

<body class="bg-gradient-to-br from-mint-50 via-white to-emerald-50 min-h-screen font-sans antialiased">

<!-- Dekorasi background blob -->
<div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
    <div class="absolute -top-32 -right-32 w-96 h-96 bg-mint-200 rounded-full opacity-30 blur-3xl"></div>
    <div class="absolute top-1/2 -left-24 w-72 h-72 bg-emerald-200 rounded-full opacity-20 blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-mint-100 rounded-full opacity-40 blur-3xl"></div>
</div>

