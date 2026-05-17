<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JobConnect') — Plateforme de Recrutement</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#1a56db', dark: '#1e429f', light: '#ebf5ff' },
                        accent:  { DEFAULT: '#ff6b35', dark: '#e05a28' },
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- Heroicons --}}
    <script src="https://unpkg.com/@heroicons/v1/outline/index.js" type="module"></script>

    <style>
        body { font-family: 'Outfit', sans-serif; }
        .nav-link { @apply text-gray-600 hover:text-primary font-medium transition-colors; }
        .btn-primary { @apply bg-primary hover:bg-primary-dark text-white font-semibold px-5 py-2.5 rounded-lg transition-colors; }
        .btn-outline { @apply border-2 border-primary text-primary hover:bg-primary hover:text-white font-semibold px-5 py-2.5 rounded-lg transition-colors; }
        .card { @apply bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow; }
        .input { @apply w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition; }
        .label { @apply block text-sm font-medium text-gray-700 mb-1.5; }
        .alert-success { @apply bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm; }
        .alert-error   { @apply bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm; }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

{{-- ── Navigation ─────────────────────────────────────────────────────────── --}}
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900">Job<span class="text-primary">Connect</span></span>
            </a>

            {{-- Liens centraux --}}
            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('offres.index') }}" class="nav-link">Offres d'emploi</a>
                @auth
                    @if(auth()->user()->isRecruteur())
                        <a href="{{ route('recruteur.dashboard') }}" class="nav-link">Mon espace</a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Administration</a>
                    @else
                        <a href="{{ route('candidat.dashboard') }}" class="nav-link">Mes candidatures</a>
                    @endif
                @endauth
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                @guest
                    <a href="{{ route('login') }}"    class="btn-outline text-sm py-2 px-4">Connexion</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm py-2 px-4">S'inscrire</a>
                @else
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-primary transition-colors">
                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-sm">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            {{ auth()->user()->name }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-gray-50">
                                <p class="text-xs text-gray-500">Connecté en tant que</p>
                                <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                <span class="text-xs text-primary capitalize">{{ auth()->user()->role }}</span>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

{{-- ── Flash Messages ───────────────────────────────────────────────────────── --}}
@if(session('success'))
    <div class="max-w-7xl mx-auto px-4 pt-4">
        <div class="alert-success flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
    </div>
@endif
@if(session('error'))
    <div class="max-w-7xl mx-auto px-4 pt-4">
        <div class="alert-error flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    </div>
@endif

{{-- ── Contenu principal ────────────────────────────────────────────────────── --}}
<main>
    @yield('content')
</main>

{{-- ── Footer ───────────────────────────────────────────────────────────────── --}}
<footer class="bg-gray-900 text-gray-400 mt-16">
    <div class="max-w-7xl mx-auto px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <span class="text-xl font-bold text-white">Job<span class="text-primary">Connect</span></span>
                <p class="mt-2 text-sm">Connecter les talents avec les meilleures opportunités au Maroc.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Navigation</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('offres.index') }}" class="hover:text-white transition-colors">Offres d'emploi</a></li>
                    <li><a href="{{ route('register') }}"    class="hover:text-white transition-colors">S'inscrire</a></li>
                    <li><a href="{{ route('login') }}"       class="hover:text-white transition-colors">Connexion</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">À propos</h4>
                <p class="text-sm">ENSA Agadir — Projet Web PHP / Laravel<br>SICN1 – {{ date('Y') }}</p>
            </div>
        </div>
        <div class="mt-8 pt-6 border-t border-gray-800 text-center text-xs">
            © {{ date('Y') }} JobConnect — Tous droits réservés.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@stack('scripts')
</body>
</html>
