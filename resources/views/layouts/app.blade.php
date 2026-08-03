<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sekos') }} - Smart Eating & Kitchen Optimization System</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if (localStorage.getItem('dark-mode') === 'true' || (!('dark-mode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    <style>
        /* ═══════════════════════════════════════════
           DESIGN SYSTEM – CSS Custom Properties
           ═══════════════════════════════════════════ */
        :root {
            --bg-base: #FDFCFB;
            --bg-surface: #FFFFFF;
            --bg-muted: #F7F5F3;
            --bg-subtle: #EFEDEA;
            --text-primary: #1C1917;
            --text-secondary: #57534E;
            --text-muted: #A8A29E;
            --border-default: #E7E5E4;
            --border-subtle: #F0EEEC;
            --accent: #059669;
            --accent-hover: #047857;
            --accent-muted: #D1FAE5;
            --accent-subtle: #ECFDF5;
            --accent-text: #065F46;
            --danger: #DC2626;
            --danger-muted: #FEE2E2;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.05);
            --shadow-lg: 0 12px 32px rgba(0,0,0,0.08);
            --shadow-xl: 0 20px 50px rgba(0,0,0,0.1);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --radius-full: 9999px;
        }

        html.dark {
            --bg-base: #09090B;
            --bg-surface: #18181B;
            --bg-muted: #1F1F23;
            --bg-subtle: #27272A;
            --text-primary: #FAFAFA;
            --text-secondary: #A1A1AA;
            --text-muted: #71717A;
            --border-default: #27272A;
            --border-subtle: #1F1F23;
            --accent: #34D399;
            --accent-hover: #6EE7B7;
            --accent-muted: #064E3B;
            --accent-subtle: #022C22;
            --accent-text: #6EE7B7;
            --danger: #F87171;
            --danger-muted: #450A0A;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.2);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.3);
            --shadow-lg: 0 12px 32px rgba(0,0,0,0.4);
            --shadow-xl: 0 20px 50px rgba(0,0,0,0.5);
        }

        /* ═══════════════════════════════════════════
           GLOBAL STYLES
           ═══════════════════════════════════════════ */
        * { transition: background-color 0.2s ease, border-color 0.2s ease, color 0.15s ease, box-shadow 0.2s ease; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        .font-title { font-family: 'Outfit', sans-serif; }

        /* ═══════════════════════════════════════════
           COMPONENT CLASSES
           ═══════════════════════════════════════════ */
        .surface-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-default);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }

        .surface-card:hover {
            box-shadow: var(--shadow-md);
        }

        .nav-surface {
            background: rgba(253, 252, 251, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-default);
            box-shadow: var(--shadow-sm);
        }

        html.dark .nav-surface {
            background: rgba(24, 24, 27, 0.85);
            border-bottom: 1px solid var(--border-default);
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            border-radius: var(--radius-md);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
            gap: 6px;
        }

        .nav-link:hover {
            color: var(--accent-text);
            background: var(--accent-subtle);
        }

        .nav-link.active {
            color: var(--accent-text);
            background: var(--accent-subtle);
            font-weight: 700;
            border: 1.5px solid rgba(5, 150, 105, 0.15);
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
            border: 1px solid var(--accent);
            font-weight: 700;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-primary:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(5, 150, 105, 0.25);
        }
        .btn-primary:active { transform: translateY(0); }

        .btn-outline {
            background: var(--bg-surface);
            color: var(--text-primary);
            border: 1.5px solid var(--border-default);
            font-weight: 600;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-outline:hover {
            border-color: var(--accent);
            color: var(--accent-text);
            background: var(--accent-subtle);
        }

        .input-field {
            background: var(--bg-base) !important;
            border: 1.5px solid var(--border-default) !important;
            border-radius: var(--radius-md);
            color: var(--text-primary) !important;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }
        .input-field:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1) !important;
            outline: none !important;
        }
        .input-field::placeholder { color: var(--text-muted) !important; }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-radius: var(--radius-full);
            border: 1px solid;
        }
        .badge-accent {
            background: var(--accent-subtle);
            color: var(--accent-text);
            border-color: var(--accent-muted);
        }
        .badge-muted {
            background: var(--bg-muted);
            color: var(--text-secondary);
            border-color: var(--border-default);
        }

        .pill {
            background: var(--bg-muted);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 14px 16px;
        }

        .text-accent { color: var(--accent-text) !important; }
        .text-primary { color: var(--text-primary) !important; }
        .text-secondary { color: var(--text-secondary) !important; }
        .text-muted { color: var(--text-muted) !important; }

        .divider { border-top: 1px solid var(--border-default); }

        /* ═══════════════════════════════════════════
           ANIMATIONS
           ═══════════════════════════════════════════ */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        @keyframes pulse-soft {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .animate-fade-in-up { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
        .animate-slide-down { animation: slideDown 0.3s ease-out forwards; }
        .animate-float { animation: float 4s ease-in-out infinite; }
        .delay-100 { animation-delay: 0.1s; opacity: 0; }
        .delay-200 { animation-delay: 0.2s; opacity: 0; }
        .delay-300 { animation-delay: 0.3s; opacity: 0; }
        .delay-400 { animation-delay: 0.4s; opacity: 0; }

        /* Card Hover Lift */
        .card-hover {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
        }

        /* Emoji Hover Scale */
        .emoji-hover { transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .group:hover .emoji-hover { transform: scale(1.2) rotate(5deg); }

        /* Link Underline Animation */
        .link-animated {
            position: relative;
            color: var(--accent-text);
            font-weight: 600;
            text-decoration: none;
        }
        .link-animated::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        .link-animated:hover::after { width: 100%; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-base); }
        ::-webkit-scrollbar-thumb { background: var(--border-default); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* Food illustration backgrounds */
        .food-pattern {
            position: relative;
            overflow: hidden;
        }
        .food-pattern::before {
            content: '🍚 🥚 🍜 🥬 🍳 🥄';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 4rem;
            opacity: 0.06;
            white-space: nowrap;
            pointer-events: none;
            letter-spacing: 1rem;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">

    <!-- ═══════════════ NAVBAR ═══════════════ -->
    <header class="sticky top-0 z-50 nav-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-[72px]">
                <!-- Logo -->
                <a href="{{ route('welcome') }}" class="flex items-center space-x-2.5 group">
                    <span class="w-9 h-9 rounded-lg bg-emerald-600 flex items-center justify-center text-white text-lg shadow-sm group-hover:scale-105 transition-transform">🍳</span>
                    <div class="flex items-center space-x-2">
                        <span class="text-xl font-extrabold font-title tracking-tight text-accent">Sekos</span>
                        <span class="hidden sm:inline badge badge-accent text-[9px]">AI Cook</span>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('recipes.index') }}" class="nav-link {{ Request::routeIs('recipes.index') ? 'active' : '' }}">
                        <span>🔍</span><span>Jelajah</span>
                    </a>
                    @auth
                        <a href="{{ route('recipes.my-recipes') }}" class="nav-link {{ Request::routeIs('recipes.my-recipes') ? 'active' : '' }}">
                            <span>📖</span><span>Resep Saya</span>
                        </a>
                        <a href="{{ route('recipes.create') }}" class="nav-link {{ Request::routeIs('recipes.create') ? 'active' : '' }}">
                            <span>✍️</span><span>Tulis Resep</span>
                        </a>
                        <a href="{{ route('recipes.generator') }}" class="nav-link {{ Request::routeIs('recipes.generator') ? 'active' : '' }}">
                            <span>🍳</span><span>Isi Kulkas AI</span>
                        </a>
                        <a href="{{ route('meal-planner.index') }}" class="nav-link {{ Request::routeIs('meal-planner.index') ? 'active' : '' }}">
                            <span>📅</span><span>Meal Planner</span>
                        </a>
                        <a href="{{ route('saved-recipes.index') }}" class="nav-link {{ Request::routeIs('saved-recipes.index') ? 'active' : '' }}">
                            <span>❤️</span><span>Favorit</span>
                        </a>
                    @else
                        <a href="{{ route('recipes.trial') }}" class="nav-link {{ Request::routeIs('recipes.trial') ? 'active' : '' }}" style="color:var(--accent-text); background:var(--accent-subtle)">
                            <span>⚡</span><span>Coba Demo AI</span>
                        </a>
                    @endauth
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center space-x-3 lg:space-x-4">
                    <!-- Dark Mode Toggle -->
                    <button id="dark-mode-toggle" type="button" class="w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:bg-emerald-50 focus:outline-none" style="background:var(--bg-muted)" aria-label="Toggle Dark Mode">
                        <svg id="sun-icon" class="w-[18px] h-[18px] hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:var(--accent)">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>
                        <svg id="moon-icon" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:var(--text-secondary)">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </button>

                    @auth
                        <!-- User Profile Dropdown -->
                        <div class="relative hidden lg:block" id="user-menu-parent">
                            <button id="user-menu-button" type="button" class="flex items-center space-x-2 p-1.5 rounded-xl transition-all hover:bg-emerald-50 focus:outline-none" style="border: 1px solid var(--border-default)">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold text-white shadow-sm" style="background:var(--accent)">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="text-xs font-semibold whitespace-nowrap" style="color:var(--text-primary)">
                                    {{ explode(' ', Auth::user()->name)[0] }}
                                </span>
                                <svg class="w-3 h-3 transition-transform duration-200" id="dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:var(--text-secondary)">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Dropdown Card -->
                            <div id="user-dropdown-menu" class="hidden absolute right-0 mt-2.5 w-56 rounded-xl shadow-lg border overflow-hidden z-50 animate-slide-down" 
                                 style="background:var(--bg-surface); border-color:var(--border-default)">
                                <div class="p-3" style="background:var(--bg-muted)">
                                    <p class="text-xs font-bold truncate" style="color:var(--text-primary)">{{ Auth::user()->name }}</p>
                                    <p class="text-[10px] truncate" style="color:var(--text-muted)">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="divider"></div>
                                <div class="p-1 space-y-0.5">
                                    <a href="{{ route('recipes.my-recipes') }}" class="flex items-center space-x-2 px-2.5 py-1.5 rounded-lg text-xs font-medium hover:bg-emerald-50 hover:text-emerald-800" style="color:var(--text-secondary)">
                                        <span>📖</span><span>Resep Saya</span>
                                    </a>
                                    <a href="{{ route('saved-recipes.index') }}" class="flex items-center space-x-2 px-2.5 py-1.5 rounded-lg text-xs font-medium hover:bg-emerald-50 hover:text-emerald-800" style="color:var(--text-secondary)">
                                        <span>❤️</span><span>Resep Favorit</span>
                                    </a>
                                    <a href="{{ route('recipes.create') }}" class="flex items-center space-x-2 px-2.5 py-1.5 rounded-lg text-xs font-medium hover:bg-emerald-50 hover:text-emerald-800" style="color:var(--text-secondary)">
                                        <span>✍️</span><span>Tulis Resep Baru</span>
                                    </a>
                                </div>
                                <div class="divider"></div>
                                <div class="p-1">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center space-x-2 px-2.5 py-1.5 rounded-lg text-xs font-bold text-left hover:bg-red-50" style="color:var(--danger)">
                                            <span>✕</span><span>Keluar Sesi</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden lg:inline text-xs font-semibold px-3 py-2 transition-colors link-animated">Masuk</a>
                        <a href="{{ route('register') }}" class="hidden lg:inline btn-primary px-4 py-2 text-xs">Daftar</a>
                    @endauth

                    <!-- Mobile Menu Toggle -->
                    <button id="mobile-menu-button" type="button" class="lg:hidden w-9 h-9 rounded-lg flex items-center justify-center" style="background:var(--bg-muted)" aria-label="Toggle Menu">
                        <svg class="w-5 h-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" style="color:var(--text-secondary)">
                            <path id="hamburger-icon" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path id="close-icon" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden lg:hidden animate-slide-down" id="mobile-menu" style="background:var(--bg-surface); border-top: 1px solid var(--border-default)">
            <div class="px-4 py-4 space-y-1">
                <a href="{{ route('recipes.index') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium transition-all" style="{{ Request::routeIs('recipes.index') ? 'background:var(--accent-subtle);color:var(--accent-text)' : 'color:var(--text-secondary)' }}">Jelajah Resep</a>
                @auth
                    <a href="{{ route('recipes.my-recipes') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium" style="{{ Request::routeIs('recipes.my-recipes') ? 'background:var(--accent-subtle);color:var(--accent-text)' : 'color:var(--text-secondary)' }}">📖 Resep Saya</a>
                    <a href="{{ route('recipes.create') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium" style="{{ Request::routeIs('recipes.create') ? 'background:var(--accent-subtle);color:var(--accent-text)' : 'color:var(--text-secondary)' }}">✍️ Tulis Resep</a>
                    <a href="{{ route('recipes.generator') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium" style="{{ Request::routeIs('recipes.generator') ? 'background:var(--accent-subtle);color:var(--accent-text)' : 'color:var(--text-secondary)' }}">🍳 Isi Kulkas AI</a>
                    <a href="{{ route('meal-planner.index') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium" style="{{ Request::routeIs('meal-planner.index') ? 'background:var(--accent-subtle);color:var(--accent-text)' : 'color:var(--text-secondary)' }}">📅 Meal Planner</a>
                    <a href="{{ route('saved-recipes.index') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium" style="{{ Request::routeIs('saved-recipes.index') ? 'background:var(--accent-subtle);color:var(--accent-text)' : 'color:var(--text-secondary)' }}">❤️ Favorit</a>
                    <div class="divider my-3"></div>
                    <div class="px-4 py-2 flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white" style="background:var(--accent)">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <span class="text-sm font-medium" style="color:var(--text-secondary)">{{ Auth::user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2.5 rounded-lg text-sm font-medium" style="color:var(--danger)">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('recipes.trial') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium transition-all" style="{{ Request::routeIs('recipes.trial') ? 'background:var(--accent-subtle);color:var(--accent-text)' : 'color:var(--text-secondary)' }}">⚡ Coba Demo AI</a>
                    <div class="divider my-3"></div>
                    <a href="{{ route('login') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium" style="color:var(--text-secondary)">Masuk</a>
                    <a href="{{ route('register') }}" class="block btn-primary px-4 py-2.5 text-sm text-center mt-2">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- ═══════════════ ALERTS ═══════════════ -->
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-5 animate-slide-down">
            @if(session('success'))
                <div class="flex items-center p-4 rounded-xl shadow-sm" style="background:var(--accent-subtle); border:1px solid var(--accent-muted); color:var(--accent-text)">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center p-4 rounded-xl shadow-sm" style="background:var(--danger-muted); border:1px solid rgba(220,38,38,0.2); color:var(--danger)">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any() && !Request::routeIs('login') && !Request::routeIs('register'))
                <div class="p-4 rounded-xl shadow-sm" style="background:var(--danger-muted); border:1px solid rgba(220,38,38,0.2); color:var(--danger)">
                    <ul class="list-disc list-inside text-xs space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- ═══════════════ MAIN ═══════════════ -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        @yield('content')
    </main>

    <!-- ═══════════════ FOOTER ═══════════════ -->
    <footer class="mt-auto py-8" style="border-top:1px solid var(--border-default); background:var(--bg-surface)">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0">
                <div class="flex items-center space-x-2">
                    <span class="w-7 h-7 rounded-md bg-emerald-600 flex items-center justify-center text-white text-sm">🍳</span>
                    <span class="font-bold font-title text-sm" style="color:var(--text-primary)">Sekos</span>
                    <span class="text-xs" style="color:var(--text-muted)">&copy; {{ date('Y') }}</span>
                </div>
                <p class="text-xs font-medium" style="color:var(--text-muted)">Masak Hemat, Hidup Sehat, Kantong Selamat.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Menu
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');
        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
                hamburgerIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            });
        }

        // Dark Mode
        const toggleBtn = document.getElementById('dark-mode-toggle');
        const sunIcon = document.getElementById('sun-icon');
        const moonIcon = document.getElementById('moon-icon');

        function syncIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            sunIcon.classList.toggle('hidden', !isDark);
            moonIcon.classList.toggle('hidden', isDark);
        }
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('dark-mode', document.documentElement.classList.contains('dark'));
            syncIcons();
        }
        syncIcons();
        if (toggleBtn) toggleBtn.addEventListener('click', toggleDarkMode);

        // User Profile Dropdown Toggle
        const userMenuBtn = document.getElementById('user-menu-button');
        const userDropdown = document.getElementById('user-dropdown-menu');
        const dropdownChevron = document.getElementById('dropdown-chevron');
        if (userMenuBtn && userDropdown) {
            userMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('hidden');
                if (dropdownChevron) {
                    dropdownChevron.classList.toggle('rotate-180');
                }
            });
            document.addEventListener('click', (e) => {
                if (!userDropdown.classList.contains('hidden') && !e.target.closest('#user-menu-parent')) {
                    userDropdown.classList.add('hidden');
                    if (dropdownChevron) {
                        dropdownChevron.classList.remove('rotate-180');
                    }
                }
            });
        }
    </script>
</body>
</html>
