@extends('layouts.app')
@section('title', 'Espace Recruteur')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- En-tête --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Espace Recruteur</h1>
            <p class="text-gray-500 mt-1">Bienvenue, {{ auth()->user()->name }} — {{ auth()->user()->entreprise }}</p>
        </div>
        <a href="{{ route('offres.create') }}" class="btn-primary flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle offre
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        @php
            $totalOffres       = $offres->count();
            $offresActives     = $offres->where('is_active', true)->count();
            $totalCandidatures = $offres->sum('candidatures_count');
        @endphp
        @foreach([
            ['📋', $totalOffres, 'Offres publiées', 'text-blue-600', 'bg-blue-50'],
            ['✅', $offresActives, 'Offres actives', 'text-green-600', 'bg-green-50'],
            ['👥', $totalCandidatures, 'Candidatures reçues', 'text-purple-600', 'bg-purple-50'],
        ] as [$icon, $val, $label, $color, $bg])
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="text-2xl {{ $bg }} rounded-xl w-10 h-10 flex items-center justify-center">{{ $icon }}</div>
                <div>
                    <div class="text-2xl font-extrabold {{ $color }}">{{ $val }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">{{ $label }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Tableau des offres --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-50">
            <h2 class="font-bold text-gray-900">Mes offres d'emploi</h2>
        </div>

        @forelse($offres as $offre)
        <div class="px-6 py-5 border-b border-gray-50 last:border-b-0 hover:bg-gray-50/50 transition-colors">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="font-semibold text-gray-900">{{ $offre->titre }}</h3>
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $offre->badge_color }}">{{ $offre->type_contrat }}</span>
                        @if($offre->is_active)
                            <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">Active</span>
                        @else
                            <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Désactivée</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-4 mt-1 text-xs text-gray-400">
                        <span>📍 {{ $offre->lieu }}</span>
                        <span>💼 {{ $offre->secteur }}</span>
                        <span>Publiée {{ $offre->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 flex-shrink-0">
                    {{-- Candidatures --}}
                    <a href="{{ route('recruteur.candidatures', $offre) }}"
                       class="flex items-center gap-1.5 text-sm bg-primary/10 text-primary hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors font-medium">
                        👥 {{ $offre->candidatures_count }}
                    </a>
                    {{-- Modifier --}}
                    <a href="{{ route('offres.edit', $offre) }}"
                       class="text-sm bg-gray-100 text-gray-600 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-colors">
                        Modifier
                    </a>
                    {{-- Supprimer --}}
                    <form method="POST" action="{{ route('offres.destroy', $offre) }}"
                          onsubmit="return confirm('Supprimer cette offre ? Toutes les candidatures seront perdues.')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="text-sm bg-red-50 text-red-500 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="px-6 py-16 text-center">
            <div class="text-5xl mb-4">📭</div>
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Aucune offre publiée</h3>
            <p class="text-gray-400 mb-6">Commencez par publier votre première offre d'emploi.</p>
            <a href="{{ route('offres.create') }}" class="btn-primary">Publier une offre</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
