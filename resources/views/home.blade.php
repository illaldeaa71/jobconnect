@extends('layouts.app')
@section('title', 'Accueil')

@section('content')

{{-- ── Hero Section ─────────────────────────────────────────────────────────── --}}
<section class="bg-gradient-to-br from-primary/5 via-white to-accent/5 pt-16 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 bg-primary/10 text-primary text-sm font-medium px-4 py-1.5 rounded-full mb-6">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 1l2.39 4.84L18 6.91l-4 3.9.94 5.5L10 13.77 5.06 16.31l.94-5.5-4-3.9 5.61-.17z"/>
            </svg>
            La plateforme de recrutement #1 au Maroc
        </div>

        <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
            Trouvez votre<br>
            <span class="text-primary">emploi de rêve</span>
        </h1>
        <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">
            Des milliers d'offres d'emploi de recruteurs vérifiés. Postulez en quelques clics et donnez un nouvel élan à votre carrière.
        </p>

        {{-- Barre de recherche rapide --}}
        <form action="{{ route('offres.index') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3 max-w-2xl mx-auto">
            <input type="text" name="q" placeholder="Titre du poste, entreprise..."
                   class="flex-1 input text-base py-3 px-5 rounded-xl shadow-sm">
            <input type="text" name="lieu" placeholder="Ville"
                   class="w-full sm:w-40 input text-base py-3 px-5 rounded-xl shadow-sm">
            <button type="submit" class="btn-primary py-3 px-7 rounded-xl text-base">
                Rechercher
            </button>
        </form>

        {{-- Stats --}}
        <div class="flex flex-wrap justify-center gap-8 mt-12 text-center">
            @foreach([['500+', 'Offres actives'], ['1 200+', 'Candidats inscrits'], ['300+', 'Recruteurs']] as [$n, $l])
            <div>
                <div class="text-3xl font-extrabold text-primary">{{ $n }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ $l }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Offres récentes ───────────────────────────────────────────────────────── --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Offres récentes</h2>
            <p class="text-gray-500 mt-1">Les dernières opportunités publiées</p>
        </div>
        <a href="{{ route('offres.index') }}" class="btn-outline text-sm">Voir tout →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($offresRecentes as $offre)
        <a href="{{ route('offres.show', $offre) }}" class="card p-6 block group">
            <div class="flex items-start justify-between mb-3">
                <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-bold text-lg">
                    {{ substr($offre->entreprise, 0, 1) }}
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $offre->badge_color }}">
                    {{ $offre->type_contrat }}
                </span>
            </div>
            <h3 class="font-bold text-gray-900 group-hover:text-primary transition-colors text-lg leading-tight mb-1">
                {{ $offre->titre }}
            </h3>
            <p class="text-sm text-gray-500 mb-3">{{ $offre->entreprise }}</p>
            <div class="flex items-center gap-4 text-xs text-gray-400">
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ $offre->lieu }}
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $offre->salaire_libelle }}
                </span>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-50 text-xs text-gray-400">
                Publié {{ $offre->created_at->diffForHumans() }}
            </div>
        </a>
        @empty
        <div class="col-span-3 text-center py-12 text-gray-400">
            Aucune offre disponible pour le moment.
        </div>
        @endforelse
    </div>
</section>

{{-- ── CTA Section ──────────────────────────────────────────────────────────── --}}
<section class="bg-primary py-16">
    <div class="max-w-4xl mx-auto px-4 text-center text-white">
        <h2 class="text-3xl font-bold mb-4">Vous recrutez ?</h2>
        <p class="text-primary-light/80 text-lg mb-8">
            Publiez vos offres gratuitement et accédez à des milliers de candidats qualifiés.
        </p>
        <a href="{{ route('register') }}" class="bg-white text-primary font-bold px-8 py-3 rounded-xl hover:bg-gray-50 transition-colors inline-block">
            Créer un compte recruteur →
        </a>
    </div>
</section>

@endsection
