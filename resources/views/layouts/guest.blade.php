<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Milenner') }} - Login</title>

    <!-- Fonts: Plus Jakarta Sans for Gen Z Vibe -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    animation: {
                        'float-slow': 'float 8s ease-in-out infinite',
                        'float-medium': 'float 6s ease-in-out infinite',
                        'float-fast': 'float 4s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Glassmorphism utility */
        .glass-bubble {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
        }

        /* Placeholder utility for dashed borders */
        .svg-placeholder {
            border: 2px dashed #cbd5e1;
            /* slate-300 */
            background-color: rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            /* slate-400 */
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>

    <!-- Original Vite (keep as fallback) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased text-gray-900 bg-gray-50 h-screen overflow-hidden relative selection:bg-indigo-500 selection:text-white">

    <!-- ================= BACKGROUND LAYERS ================= -->
    <div class="absolute inset-0 z-0">
        <!-- 1. Base -->
        <div class="absolute inset-0 bg-gray-50"></div>

        <!-- 2. Grid Pattern -->
        <div class="absolute inset-0" style="background-image: linear-gradient(rgba(156, 163, 175, 0.2) 1px, transparent 1px), 
                    linear-gradient(to right, rgba(156, 163, 175, 0.2) 1px, transparent 1px); 
                    background-size: 40px 40px; opacity: 0.5;">
        </div>

        <!-- 3. Gradient Blobs (Posisi dijauhkan dari tengah agar tidak menabrak form) -->
        <div class="absolute top-[-10%] left-[5%] w-[500px] h-[500px] rounded-full blur-[100px] opacity-40 mix-blend-multiply animate-float-slow"
            style="background-color: #3a70c5;"></div>

        <div class="absolute bottom-[-10%] right-[5%] w-[500px] h-[500px] rounded-full blur-[120px] opacity-50 mix-blend-multiply animate-float-medium"
            style="background-color: #d4e774;"></div>

        <div class="absolute top-[30%] right-[10%] w-[300px] h-[300px] rounded-full blur-[80px] opacity-30 mix-blend-multiply animate-float-fast"
            style="background-color: #3a70c5;"></div>

        <!-- Glass Overlay -->
        <div class="absolute inset-0 bg-white/30 backdrop-blur-[1px]"></div>
    </div>


    <!-- ================= MAIN CONTENT CONTAINER ================= -->
    <div class="relative z-10 flex min-h-screen flex-col items-center justify-center p-4" x-data>

        <!-- 
            FLOATING BUBBLES ZONE 
            Strategi: Menggunakan posisi absolut yang dikunci ke sudut (Top-Left, Bottom-Left, dll)
            dengan margin yang cukup besar (cth: left-10, top-20) untuk menjamin area tengah (center)
            bersih untuk Login Form.
        -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">

            <!-- GROUP 1: Top Left (Social Index) -->
            <div
                class="absolute top-12 left-6 md:top-20 md:left-16 hidden lg:flex flex-col gap-3 animate-float-medium pointer-events-auto">
                <!-- Custom SVG: Social Media Analytics & Engagement -->
                <div class="w-16 h-16 rounded-2xl glass-bubble flex items-center justify-center mb-1 shadow-lg shadow-blue-500/10 border border-white/80">
                    <svg class="w-11 h-11" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="socialGrad1" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3a70c5" />
                                <stop offset="1" stop-color="#6366f1" />
                            </linearGradient>
                            <linearGradient id="socialGrad2" x1="12" y1="40" x2="52" y2="16" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#d4e774" />
                                <stop offset="1" stop-color="#4ade80" />
                            </linearGradient>
                        </defs>
                        <!-- Background Card -->
                        <rect x="6" y="10" width="52" height="44" rx="12" fill="url(#socialGrad1)" fill-opacity="0.12" stroke="url(#socialGrad1)" stroke-width="2"/>
                        <!-- Analytics Bars -->
                        <rect x="14" y="34" width="6" height="12" rx="3" fill="#3a70c5" fill-opacity="0.5"/>
                        <rect x="24" y="26" width="6" height="20" rx="3" fill="#3a70c5" fill-opacity="0.75"/>
                        <rect x="34" y="20" width="6" height="26" rx="3" fill="url(#socialGrad1)"/>
                        <rect x="44" y="15" width="6" height="31" rx="3" fill="url(#socialGrad2)"/>
                        <!-- Trend Sparkline -->
                        <path d="M15 28L25 21L35 24L47 13" stroke="#3a70c5" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="47" cy="13" r="3.5" fill="#d4e774" stroke="#3a70c5" stroke-width="2"/>
                        <!-- Floating Heart Badge -->
                        <circle cx="50" cy="46" r="9" fill="#ffffff" stroke="#e2e8f0" stroke-width="1.5"/>
                        <path d="M50 50.5C50 50.5 45 47.2 45 44.3C45 42.8 46.2 41.6 47.6 41.6C48.5 41.6 49.4 42.1 50 42.9C50.6 42.1 51.5 41.6 52.4 41.6C53.8 41.6 55 42.8 55 44.3C55 47.2 50 50.5 50 50.5Z" fill="#ef4444"/>
                    </svg>
                </div>

                <!-- Bubble Text -->
                <div class="glass-bubble px-5 py-3.5 rounded-2xl rounded-tl-none max-w-[195px]">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-bold text-gray-800 uppercase tracking-wide">Index Social Media</span>
                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-100/80 px-1.5 py-0.5 rounded-full">+24%</span>
                    </div>
                    <div class="space-y-1.5">
                        <div class="h-1.5 w-full bg-gradient-to-r from-[#3a70c5] to-indigo-400 rounded-full"></div>
                        <div class="h-1.5 w-3/4 bg-gradient-to-r from-[#3a70c5]/70 to-indigo-300 rounded-full"></div>
                        <div class="h-1.5 w-1/2 bg-[#d4e774] rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- GROUP 2: Bottom Left (Reminder) -->
            <div
                class="absolute bottom-24 left-6 md:bottom-32 md:left-20 hidden lg:flex items-center gap-3 animate-float-slow pointer-events-auto">
                <!-- Custom SVG: Scheduled Calendar & Reminder Bell -->
                <div class="w-14 h-14 rounded-full glass-bubble flex items-center justify-center shadow-lg shadow-orange-500/10 border border-white/80 shrink-0">
                    <svg class="w-9 h-9" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="calGrad" x1="6" y1="8" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#f97316" />
                                <stop offset="1" stop-color="#f59e0b" />
                            </linearGradient>
                        </defs>
                        <!-- Calendar Base -->
                        <rect x="7" y="11" width="30" height="29" rx="7" fill="url(#calGrad)" fill-opacity="0.15" stroke="url(#calGrad)" stroke-width="2.2"/>
                        <path d="M7 18C7 14.134 10.134 11 14 11H30C33.866 11 37 14.134 37 18V19H7V18Z" fill="url(#calGrad)"/>
                        <!-- Rings -->
                        <path d="M15 8V13M29 8V13" stroke="#ea580c" stroke-width="2.5" stroke-linecap="round"/>
                        <!-- Checkmark inside Calendar -->
                        <path d="M16.5 28.5L20.5 32.5L28.5 24.5" stroke="#ea580c" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <!-- Notification Clock/Badge -->
                        <circle cx="36" cy="34" r="7" fill="#d4e774" stroke="#ffffff" stroke-width="2"/>
                        <path d="M36 31V34.2L38 35.5" stroke="#1e293b" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <div class="glass-bubble px-5 py-3.5 rounded-2xl rounded-bl-none max-w-[215px]">
                    <p class="text-xs font-semibold text-gray-700 leading-snug">
                        "Konten minggu ini udah scheduled semua? 📅✨"
                    </p>
                </div>
            </div>

            <!-- GROUP 3: Top Right (Quote) -->
            <div
                class="absolute top-16 right-6 md:top-24 md:right-20 hidden lg:flex items-start gap-3 animate-float-fast delay-300 pointer-events-auto">
                <div class="glass-bubble px-5 py-4 rounded-2xl rounded-tr-none max-w-[235px]">
                    <p class="text-[13px] font-medium text-gray-600 leading-relaxed italic">
                        "Website pengelola content dari <span class="font-bold text-[#3a70c5] not-italic">MilenialNews</span>, khusus social media team"
                    </p>
                </div>
                <!-- Custom SVG: Creative Sparkle & Megaphone Shape -->
                <div class="w-12 h-12 rounded-xl glass-bubble flex items-center justify-center rotate-6 shadow-lg shadow-purple-500/10 border border-white/80 shrink-0">
                    <svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="sparkGrad" x1="6" y1="6" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#8b5cf6" />
                                <stop offset="1" stop-color="#ec4899" />
                            </linearGradient>
                        </defs>
                        <!-- 4-Point Starburst -->
                        <path d="M24 4L28.8 17.2L42 22L28.8 26.8L24 40L19.2 26.8L6 22L19.2 17.2L24 4Z" fill="url(#sparkGrad)" fill-opacity="0.2" stroke="url(#sparkGrad)" stroke-width="2.2" stroke-linejoin="round"/>
                        <path d="M24 11L26.9 19.1L35 22L26.9 24.9L24 33L21.1 24.9L13 22L21.1 19.1L24 11Z" fill="url(#sparkGrad)"/>
                        <!-- Small Accent Sparkles -->
                        <circle cx="38" cy="10" r="2.5" fill="#d4e774"/>
                        <circle cx="10" cy="36" r="2" fill="#3a70c5"/>
                    </svg>
                </div>
            </div>

            <!-- GROUP 4: Center Right (Logo Brand Float) -->
            <div class="absolute right-6 bottom-56 md:right-28 hidden lg:block animate-float-slow z-20 pointer-events-auto">
                <!-- Custom SVG: Milenner Floating Brand Pill -->
                <div class="glass-bubble px-4 py-2.5 rounded-full flex items-center gap-3 shadow-lg border border-white/80">
                    <svg class="h-10 w-44" viewBox="0 0 220 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="brandPillGrad" x1="0" y1="0" x2="44" y2="44" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3a70c5" />
                                <stop offset="1" stop-color="#4f46e5" />
                            </linearGradient>
                        </defs>
                        <!-- Emblem Circle -->
                        <rect x="2" y="4" width="40" height="40" rx="12" fill="url(#brandPillGrad)"/>
                        <!-- Stylized M + Content Layers -->
                        <path d="M11 32V16L22 25L33 16V32" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="33" cy="14" r="3.5" fill="#d4e774"/>
                        <!-- Wordmark Text -->
                        <text x="52" y="24" fill="#1e293b" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="16" letter-spacing="0.5">MILENNER</text>
                        <text x="52" y="38" fill="#3a70c5" font-family="'Plus Jakarta Sans', sans-serif" font-weight="700" font-size="9.5" letter-spacing="1.8">CONTENT PLANNER</text>
                    </svg>
                </div>
            </div>

        </div>

        <!-- LOGIN FORM CARD -->
        <!-- Z-Index dinaikkan agar selalu di atas bubble -->
        <div
            class="w-full max-w-[440px] z-30 bg-white/70 backdrop-blur-xl border border-white/60 shadow-[0_30px_60px_-15px_rgba(0,0,0,0.1)] rounded-[2.5rem] p-8 md:p-10 relative overflow-hidden ring-1 ring-gray-900/5 transition-all">

            <!-- Card Header -->
            <div class="mb-8 text-center flex flex-col items-center">
                <!-- Custom SVG for Form Brand Icon -->
                <div
                    class="w-16 h-16 mb-4 rounded-2xl flex items-center justify-center rotate-3 shadow-lg shadow-indigo-500/15 bg-white border border-indigo-50">
                    <svg class="w-12 h-12" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="formLogoGrad" x1="6" y1="6" x2="50" y2="50" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3a70c5" />
                                <stop offset="0.6" stop-color="#4f46e5" />
                                <stop offset="1" stop-color="#7c3aed" />
                            </linearGradient>
                        </defs>
                        <!-- Back Layer Card -->
                        <rect x="12" y="6" width="34" height="34" rx="10" transform="rotate(8 12 6)" fill="#d4e774" fill-opacity="0.7"/>
                        <!-- Main Brand Squircle -->
                        <rect x="8" y="10" width="38" height="38" rx="11" fill="url(#formLogoGrad)"/>
                        <!-- Planner Grid & M Monogram -->
                        <path d="M17 36V22L27 30L37 22V36" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <!-- Sparkle Accent -->
                        <path d="M43 10L44.5 14.5L49 16L44.5 17.5L43 22L41.5 17.5L37 16L41.5 14.5L43 10Z" fill="#d4e774" stroke="#ffffff" stroke-width="1"/>
                    </svg>
                </div>

                <h2 class="text-3xl font-bold text-gray-900 mb-2 tracking-tight">Welcome Back!</h2>
                <p class="text-gray-500 font-medium">izinnnn</p>
            </div>

            <!-- Slot (The Login Form) -->
            {{ $slot }}

        </div>

    </div>

    <!-- ================= FIXED FOOTER ELEMENTS ================= -->

    <!-- 1. Center Developer Credit -->
    <div class="fixed bottom-4 left-0 right-0 z-30 pointer-events-none flex justify-center">
        <div class="bg-white/40 backdrop-blur-md border border-white/20 px-4 py-1.5 rounded-full shadow-sm">
            <p class="text-[10px] md:text-xs font-medium text-gray-500 tracking-wider uppercase">
                Developed by <span class="font-bold text-gray-700">MilenialNews</span> &copy; {{ date('Y') }}
            </p>
        </div>
    </div>

    <!-- 2. Bottom Right Image/Link Action -->
    <a href="https://milenianews.com/" target="_blank" title="Need Media Partner? Visit MileniaNews"
        class="fixed bottom-6 right-6 z-40 group cursor-pointer transition-transform hover:scale-105 hover:-translate-y-1 flex items-center gap-2.5">
        <span class="hidden md:inline-block glass-bubble px-3.5 py-1.5 rounded-full text-xs font-bold text-gray-700 shadow-sm opacity-0 group-hover:opacity-100 transition-opacity">
            Need Medpart? 🤝
        </span>
        <!-- Container untuk Custom SVG Badge -->
        <div class="relative w-12 h-12 md:w-14 md:h-14">
            <!-- Ping Animation Ring -->
            <span
                class="absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-20 animate-ping group-hover:animate-none"></span>

            <!-- Custom SVG Circle: Megaphone / Media Partner -->
            <div
                class="relative inline-flex items-center justify-center w-full h-full rounded-full bg-white border border-gray-100 shadow-lg overflow-hidden">
                <svg class="w-9 h-9" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="medpartGrad" x1="8" y1="8" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#3a70c5" />
                            <stop offset="1" stop-color="#4f46e5" />
                        </linearGradient>
                    </defs>
                    <circle cx="24" cy="24" r="20" fill="url(#medpartGrad)" fill-opacity="0.1"/>
                    <!-- Megaphone Body -->
                    <path d="M31 14L19 20H14C12.3431 20 11 21.3431 11 23V25C11 26.6569 12.3431 28 14 28H19L31 34V14Z" fill="url(#medpartGrad)"/>
                    <!-- Megaphone Handle -->
                    <path d="M15 28L17 35H20L18.5 28" fill="#1e293b"/>
                    <!-- Sound Waves -->
                    <path d="M35 19C36.5 20.5 36.5 27.5 35 29" stroke="#3a70c5" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M38.5 16C41 19 41 29 38.5 32" stroke="#d4e774" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>

            <!-- Notification Dot -->
            <span class="absolute top-0 right-0 block h-3.5 w-3.5 rounded-full ring-2 ring-white bg-red-500"></span>
        </div>
    </a>

    <!-- 3. Bottom Left Tagline (Optional/Existing) -->
    <div class="fixed bottom-4 left-6 z-20 pointer-events-none hidden md:block">
        <p class="text-gray-400/60 text-[10px] font-mono tracking-widest uppercase">Build with AntiGravity </p>
    </div>

</body>

</html>