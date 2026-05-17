<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin BPBD</title>
    <link rel="icon" href="{{ asset('aset/logo.jpg') }}" type="image/png">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef8ff',
                            100: '#d9eeff',
                            200: '#bbe2ff',
                            300: '#8ccfff',
                            400: '#56b3ff',
                            500: '#2f91ff',
                            600: '#1a73f5',
                            700: '#125be1',
                            800: '#154ab6',
                            900: '#17418f',
                            950: '#132957',
                        },
                        sidebar: {
                            DEFAULT: '#0f172a',
                            light: '#1e293b',
                            lighter: '#334155',
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'slide-up': 'slideUp 0.4s ease-out',
                        'slide-right': 'slideRight 0.3s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideRight: {
                            '0%': { opacity: '0', transform: 'translateX(-10px)' },
                            '100%': { opacity: '1', transform: 'translateX(0)' },
                        },
                    },
                }
            }
        }
    </script>

    <style>
        /* Custom scrollbar */
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: #475569; }

        /* Toast animation */
        .toast-enter { animation: toastSlide 0.4s ease-out; }
        @keyframes toastSlide {
            0% { transform: translateX(100%); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }

        /* Smooth page transitions */
        .page-content { animation: fadeIn 0.35s ease-out; }
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(6px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50/80 font-sans text-gray-700 antialiased selection:bg-brand-500 selection:text-white">
    
    <div class="min-h-screen flex">
        
        {{-- SIDEBAR --}}
        @include('partials.admin-sidebar')

        {{-- MAIN CONTENT --}}
        <div id="main-content" class="flex-1 ml-[260px] flex flex-col min-h-screen transition-all duration-300">
            
            {{-- HEADER --}}
            <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-lg border-b border-gray-200/80 px-6 lg:px-8 py-3">
                <div class="flex items-center justify-between">
                    {{-- Left: Toggle + Title --}}
                    <div class="flex items-center gap-4">
                        <button onclick="toggleSidebar()" class="lg:hidden w-9 h-9 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 transition-colors" id="sidebar-toggle">
                            <i class="fas fa-bars text-sm"></i>
                        </button>
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 tracking-tight">@yield('title')</h2>
                            <p class="text-xs text-gray-400 hidden sm:block">@yield('subtitle', 'Panel Administrasi BPBD Lampung Barat')</p>
                        </div>
                    </div>

                    {{-- Right: User --}}
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-gray-400">Administrator</p>
                        </div>

                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white text-xs font-bold shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-9 h-9 rounded-lg bg-gray-100 hover:bg-red-50 text-gray-400 hover:text-red-500 flex items-center justify-center transition-all duration-200" title="Keluar">
                                <i class="fas fa-sign-out-alt text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- TOAST NOTIFICATIONS --}}
            @if(session('success'))
                <div class="fixed top-4 right-4 z-50 toast-enter" id="toast-success">
                    <div class="flex items-center gap-3 px-5 py-3 bg-white rounded-xl shadow-lg border border-emerald-100 max-w-sm">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-emerald-500 text-sm"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-700">{{ session('success') }}</p>
                        <button onclick="this.closest('#toast-success').remove()" class="text-gray-300 hover:text-gray-500 ml-2 flex-shrink-0">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="fixed top-4 right-4 z-50 toast-enter" id="toast-error">
                    <div class="flex items-center gap-3 px-5 py-3 bg-white rounded-xl shadow-lg border border-red-100 max-w-sm">
                        <div class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-exclamation text-red-500 text-sm"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-700">{{ session('error') }}</p>
                        <button onclick="this.closest('#toast-error').remove()" class="text-gray-300 hover:text-gray-500 ml-2 flex-shrink-0">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    </div>
                </div>
            @endif

            {{-- CONTENT --}}
            <main class="p-6 lg:p-8 flex-1 overflow-x-hidden page-content">
                @yield('content')
            </main>

            {{-- FOOTER --}}
            <footer class="px-8 py-4 text-center text-xs text-gray-400 border-t border-gray-100">
                &copy; {{ date('Y') }} BPBD Kabupaten Lampung Barat &mdash; Sistem Administrasi v2.0
            </footer>

        </div>
    </div>

    {{-- Sidebar Toggle Script --}}
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const main = document.getElementById('main-content');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Auto-dismiss toast after 4 seconds
        setTimeout(() => {
            const toast = document.getElementById('toast-success') || document.getElementById('toast-error');
            if (toast) {
                toast.style.transition = 'opacity 0.3s, transform 0.3s';
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(20px)';
                setTimeout(() => toast.remove(), 300);
            }
        }, 4000);
    </script>

    @stack('scripts')
</body>
</html>