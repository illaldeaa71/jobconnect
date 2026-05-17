@extends('layouts.app')
@section('title', 'Mes candidatures')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Mes candidatures</h1>
        <p class="text-gray-500 mt-1">Bonjour {{ auth()->user()->name }}, suivez l'avancement de vos candidatures.</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        @php
            $total    = $candidatures->count();
            $attente  = $candidatures->where('statut', 'en_attente')->count();
            $acceptee = $candidatures->where('statut', 'acceptee')->count();
            $refusee  = $candidatures->where('statut', 'refusee')->count();
        @endphp
        <div class="bg-white rounded-xl border border-gray-100 p-4 text-center shadow-sm">
            <div class="text-2xl font-extrabold text-gray-800">{{ $total }}</div>
            <div class="text-xs text-gray-500 mt-1">Total</div>
        </div>
        <div class="bg-yellow-50 rounded-xl border border-yellow-100 p-4 text-center shadow-sm">
            <div class="text-2xl font-extrabold text-yellow-600">{{ $attente }}</div>
            <div class="text-xs text-yellow-600 mt-1">En attente</div>
        </div>
        <div class="bg-green-50 rounded-xl border border-green-100 p-4 text-center shadow-sm">
            <div class="text-2xl font-extrabold text-green-600">{{ $acceptee }}</div>
            <div class="text-xs text-green-600 mt-1">Acceptées</div>
        </div>
        <div class="bg-red-50 rounded-xl border border-red-100 p-4 text-center shadow-sm">
            <div class="text-2xl font-extrabold text-red-500">{{ $refusee }}</div>
            <div class="text-xs text-red-500 mt-1">Refusées</div>
        </div>
    </div>

    {{-- Liste des candidatures --}}
    @forelse($candidatures as $candidature)
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm mb-4">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-bold text-lg flex-shrink-0">
                    {{ substr($candidature->offre->entreprise, 0, 1) }}
                </div>
                <div>
                    <a href="{{ route('offres.show', $candidature->offre) }}"
                       class="font-bold text-gray-900 hover:text-primary transition-colors">
                        {{ $candidature->offre->titre }}
                    </a>
                    <p class="text-sm text-gray-500">{{ $candidature->offre->entreprise }}</p>
                    <div class="flex items-center gap-3 mt-1 text-xs text-gray-400">
                        <span>📍 {{ $candidature->offre->lieu }}</span>
                        <span class="px-2 py-0.5 rounded-full {{ $candidature->offre->badge_color }}">{{ $candidature->offre->type_contrat }}</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Postulé {{ $candidature->created_at->diffForHumans() }}</p>
                </div>
            </div>

            <div class="flex-shrink-0 flex flex-col items-end gap-2">
                {!! $candidature->statut_badge !!}

                @if($candidature->statut === 'en_attente')
                <form method="POST" action="{{ route('candidatures.destroy', $candidature) }}"
                      onsubmit="return confirm('Retirer cette candidature ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-red-400 hover:text-red-600 transition-colors">
                        Retirer
                    </button>
                </form>
                @endif
            </div>
        </div>

        {{-- Commentaire du recruteur --}}
        @if($candidature->commentaire_recruteur)
        <div class="mt-4 bg-blue-50 border border-blue-100 rounded-xl p-3">
            <p class="text-xs font-semibold text-blue-600 mb-1">Message du recruteur</p>
            <p class="text-sm text-blue-800">{{ $candidature->commentaire_recruteur }}</p>
        </div>
        @endif
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center shadow-sm">
        <div class="text-5xl mb-4">📬</div>
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Vous n'avez pas encore postulé</h3>
        <p class="text-gray-400 mb-6">Parcourez les offres disponibles et postulez dès maintenant !</p>
        <a href="{{ route('offres.index') }}" class="btn-primary">Voir les offres</a>
    </div>
    @endforelse
</div>
@endsection
