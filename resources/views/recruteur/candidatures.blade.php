@extends('layouts.app')
@section('title', 'Candidatures — ' . $offre->titre)

@section('content')

@php use Illuminate\Support\Facades\Storage; @endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">
        <a href="{{ route('recruteur.dashboard') }}" class="text-sm text-primary hover:underline">
            ← Retour au tableau de bord
        </a>

        <h1 class="text-2xl font-bold text-gray-900 mt-3">
            Candidatures pour : {{ $offre->titre }}
        </h1>

        <p class="text-gray-500 text-sm mt-1">
            {{ $candidatures->count() }} candidature(s) reçue(s)
        </p>
    </div>

    @forelse($candidatures as $candidature)

    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm mb-4">

        <div class="flex items-start justify-between gap-4">

            <div class="flex items-start gap-4">

                <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-lg flex-shrink-0">
                    {{ substr($candidature->candidat->name, 0, 1) }}
                </div>

                <div>
                    <h3 class="font-bold text-gray-900">
                        {{ $candidature->candidat->name }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ $candidature->candidat->email }}
                    </p>

                    @if($candidature->candidat->telephone)
                        <p class="text-sm text-gray-500">
                            {{ $candidature->candidat->telephone }}
                        </p>
                    @endif

                    <p class="text-xs text-gray-400 mt-1">
                        Candidature envoyée {{ $candidature->created_at->diffForHumans() }}
                    </p>
                </div>

            </div>

            <div class="flex-shrink-0 text-right">

                {!! $candidature->statut_badge !!}

                @if($candidature->cv_path)
                <div class="mt-2">
                    <a href="{{ Storage::url($candidature->cv_path) }}"
                       target="_blank"
                       class="text-xs text-primary hover:underline">
                        📄 Voir le CV
                    </a>
                </div>
                @endif

            </div>

        </div>

        <div class="mt-4 bg-gray-50 rounded-xl p-4">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">
                Lettre de motivation
            </p>

            <p class="text-sm text-gray-700 whitespace-pre-wrap leading-relaxed">
                {{ $candidature->lettre_motivation }}
            </p>
        </div>

        <form method="POST" action="{{ route('candidatures.statut', $candidature) }}" class="mt-4 flex items-end gap-3">
            @csrf
            @method('PATCH')

            <div class="flex-1">
                <label class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1 block">
                    Commentaire (optionnel)
                </label>

                <input type="text"
                       name="commentaire_recruteur"
                       value="{{ $candidature->commentaire_recruteur }}"
                       class="input text-sm"
                       placeholder="Commentaire interne...">
            </div>

            <div>
                <label class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1 block">
                    Statut
                </label>

                <select name="statut" class="input text-sm">
                    @foreach(['vue' => 'Vue', 'acceptee' => 'Acceptée', 'refusee' => 'Refusée'] as $val => $label)
                        <option value="{{ $val }}" {{ $candidature->statut === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-primary py-2.5 px-5 text-sm rounded-xl">
                Mettre à jour
            </button>

        </form>

    </div>

    @empty

    <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center shadow-sm">
        <div class="text-5xl mb-4">📭</div>
        <h3 class="text-lg font-semibold text-gray-700">
            Aucune candidature reçue
        </h3>
        <p class="text-gray-400 mt-1">
            Partagez votre offre pour attirer des candidats.
        </p>
    </div>

    @endforelse

</div>
@endsection