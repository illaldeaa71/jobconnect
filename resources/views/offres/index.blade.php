@extends('layouts.app')
@section('title', 'Offres d\'emploi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- En-tête --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Offres d'emploi</h1>
        <p class="text-gray-500 mt-1">{{ $offres->total() }} offre(s) disponible(s)</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- ── Filtres (sidebar) ─────────────────────────────────────────── --}}
        <aside class="lg:w-72 flex-shrink-0">
            <form method="GET" action="{{ route('offres.index') }}"
                  class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-5 sticky top-20">
                <h3 class="font-bold text-gray-900">Filtrer les résultats</h3>

                {{-- Mot-clé --}}
                <div>
                    <label class="label">Mot-clé</label>
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="input" placeholder="Poste, entreprise...">
                </div>

                {{-- Lieu --}}
                <div>
                    <label class="label">Ville</label>
                    <input type="text" name="lieu" value="{{ request('lieu') }}"
                           class="input" placeholder="Casablanca, Rabat...">
                </div>

                {{-- Type contrat --}}
                <div>
                    <label class="label">Type de contrat</label>
                    <select name="type_contrat" class="input">
                        <option value="">Tous</option>
                        @foreach(['CDI', 'CDD', 'Stage', 'Freelance', 'Alternance'] as $type)
                            <option value="{{ $type }}" {{ request('type_contrat') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Secteur --}}
                <div>
                    <label class="label">Secteur</label>
                    <input type="text" name="secteur" value="{{ request('secteur') }}"
                           class="input" placeholder="IT, Finance...">
                </div>

                <button type="submit" class="btn-primary w-full py-2.5 rounded-xl">
                    Appliquer les filtres
                </button>

                @if(request()->hasAny(['q','lieu','type_contrat','secteur']))
                <a href="{{ route('offres.index') }}" class="block text-center text-sm text-gray-400 hover:text-red-500 transition-colors">
                    Réinitialiser les filtres
                </a>
                @endif
            </form>
        </aside>

        {{-- ── Liste des offres ──────────────────────────────────────────── --}}
        <div class="flex-1">
            @forelse($offres as $offre)
            <a href="{{ route('offres.show', $offre) }}"
               class="card mb-4 p-6 flex gap-5 group block">
                {{-- Logo entreprise --}}
                <div class="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-bold text-xl flex-shrink-0">
                    {{ substr($offre->entreprise, 0, 1) }}
                </div>

                {{-- Contenu --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="font-bold text-gray-900 text-lg group-hover:text-primary transition-colors">
                                {{ $offre->titre }}
                            </h2>
                            <p class="text-gray-500 text-sm">{{ $offre->entreprise }}</p>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full flex-shrink-0 {{ $offre->badge_color }}">
                            {{ $offre->type_contrat }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 mt-3 text-xs text-gray-400">
                        <span class="flex items-center gap-1">
                            📍 {{ $offre->lieu }}
                        </span>
                        <span class="flex items-center gap-1">
                            💼 {{ $offre->secteur }}
                        </span>
                        <span class="flex items-center gap-1">
                            💰 {{ $offre->salaire_libelle }}
                        </span>
                        <span class="flex items-center gap-1">
                            🕐 {{ $offre->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <p class="text-sm text-gray-600 mt-3 line-clamp-2">
                        {{ Str::limit($offre->description, 150) }}
                    </p>
                </div>
            </a>
            @empty
            <div class="card p-16 text-center">
                <div class="text-5xl mb-4">🔍</div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Aucune offre trouvée</h3>
                <p class="text-gray-400">Modifiez vos critères de recherche.</p>
            </div>
            @endforelse

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $offres->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
