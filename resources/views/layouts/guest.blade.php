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
                <!-- SVG Placeholder Box -->
                <!-- 
                    NOTE: Inject SVG Manual Anda di dalam div ini.
                    Pastikan SVG menggunakan fill="currentColor" atau stroke="currentColor".
                    Contoh class Tailwind untuk warna: 'text-blue-600'
                -->
                <div class="w-16 h-16 rounded-xl svg-placeholder text-blue-500 mb-2">
                    <!-- SVG Here -->
                    <span class="text-[10px] text-center px-1">SVG Icon</span>
                </div>

                <!-- Bubble Text -->
                <div class="glass-bubble px-5 py-3 rounded-2xl rounded-tl-none max-w-[180px]">
                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wide block mb-1">Index Social
                        Media</span>
                    <div class="space-y-1.5 opacity-60">
                        <div class="h-1.5 w-full bg-gray-400 rounded-full"></div>
                        <div class="h-1.5 w-2/3 bg-gray-400 rounded-full"></div>
                        <div class="h-1.5 w-2/5 bg-gray-400 rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- GROUP 2: Bottom Left (Reminder) -->
            <div
                class="absolute bottom-24 left-6 md:bottom-32 md:left-20 hidden lg:flex items-center gap-3 animate-float-slow pointer-events-auto">
                <!-- SVG Placeholder Box -->
                <div class="w-12 h-12 rounded-full svg-placeholder text-orange-500">
                    <!-- SVG Here -->
                    <span class="text-[10px]">Icon</span>
                </div>

                <div class="glass-bubble px-5 py-3 rounded-2xl rounded-bl-none max-w-[200px]">
                    <p class="text-xs font-medium text-gray-600 leading-snug">
                        "Konten minggu ini udah scheduled semua? "
                    </p>
                </div>
            </div>

            <!-- GROUP 3: Top Right (Quote) -->
            <div
                class="absolute top-16 right-6 md:top-24 md:right-20 hidden lg:flex items-start gap-3 animate-float-fast delay-300 pointer-events-auto">
                <div class="glass-bubble px-5 py-4 rounded-2xl rounded-tr-none max-w-[220px]">
                    <p class="text-[14px] font-medium text-gray-500 leading-relaxed italic">
                        "Website pengelola content dari milenialnews, khusus social media team"
                    </p>
                </div>
                <!-- SVG Placeholder Box -->
                <div class="w-10 h-10 rounded-lg svg-placeholder text-purple-500 rotate-3">
                    <!-- SVG Here -->
                    <span class="text-[8px]">Shape</span>
                </div>
            </div>

            <!-- GROUP 4: Center Top (Logo Brand Float) -->
            <div class="absolute right-6 bottom-60  md:right-40 animate-float-slow z-20 pointer-events-auto">
                <!-- SVG Placeholder Box for Main Logo -->
                <!-- Gunakan text-transparent bg-clip-text dsb jika ingin gradient pada SVG font/path -->
                <div class="h-12 w-40 rounded-full svg-placeholder border-dashed border-blue-300/50 bg-white/40">
                    <span class="text-xs text-gray-500">Logo SVG Here</span>
                </div>
            </div>

        </div>

        <!-- LOGIN FORM CARD -->
        <!-- Z-Index dinaikkan agar selalu di atas bubble -->
        <div
            class="w-full max-w-[440px] z-30 bg-white/70 backdrop-blur-xl border border-white/60 shadow-[0_30px_60px_-15px_rgba(0,0,0,0.1)] rounded-[2.5rem] p-8 md:p-10 relative overflow-hidden ring-1 ring-gray-900/5 transition-all">

            <!-- Card Header -->
            <div class="mb-8 text-center flex flex-col items-center">
                <!-- SVG Placeholder for Form Icon -->
                <div
                    class="w-16 h-16 mb-4 rounded-2xl svg-placeholder text-indigo-600 rotate-3 shadow-lg shadow-indigo-500/10 bg-white">
                    <span class="text-[10px]">Brand Icon</span>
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
    <a href="https://milenianews.com/" target="_blank"
        class="fixed bottom-6 right-6 z-40 group cursor-pointer transition-transform hover:scale-105 hover:-translate-y-1">
        <!-- Container untuk Placeholder Image/Icon -->
        <div class="relative w-12 h-12 md:w-14 md:h-14">
            <!-- Ping Animation Ring -->
            <span
                class="absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-20 animate-ping group-hover:animate-none"></span>

            <!-- SVG Placeholder Circle -->
            <!-- Masukkan Icon/Foto Profile kecil disini -->
            <div
                class="relative inline-flex items-center justify-center w-full h-full rounded-full bg-white border border-gray-200 shadow-lg overflow-hidden svg-placeholder !border-solid !border-gray-100">
                <span class="text-[8px] text-center text-gray-400 leading-tight">NEED<br>MEDPART?</span>
            </div>

            <!-- Notification Dot -->
            <span class="absolute top-0 right-0 block h-3 w-3 rounded-full ring-2 ring-white bg-red-400"></span>
        </div>
    </a>

    <!-- 3. Bottom Left Tagline (Optional/Existing) -->
    <div class="fixed bottom-4 left-6 z-20 pointer-events-none hidden md:block">
        <p class="text-gray-400/60 text-[10px] font-mono tracking-widest uppercase">Build with AntiGravity </p>
    </div>

</body>

</html>