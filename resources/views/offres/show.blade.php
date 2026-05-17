@extends('layouts.app')
@section('title', $offre->titre)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- ── Détail de l'offre ────────────────────────────────────────── --}}
        <div class="flex-1">
            {{-- En-tête --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm mb-6">
                <div class="flex items-start gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary font-bold text-2xl flex-shrink-0">
                        {{ substr($offre->entreprise, 0, 1) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">{{ $offre->titre }}</h1>
                                <p class="text-gray-500 font-medium mt-1">{{ $offre->entreprise }}</p>
                            </div>
                            <span class="text-sm font-medium px-3 py-1.5 rounded-full {{ $offre->badge_color }}">
                                {{ $offre->type_contrat }}
                            </span>
                        </div>
                        <div class="flex flex-wrap gap-4 mt-4 text-sm text-gray-500">
                            <span>📍 {{ $offre->lieu }}</span>
                            <span>💼 {{ $offre->secteur }}</span>
                            <span>💰 {{ $offre->salaire_libelle }}</span>
                            <span>🎓 {{ $offre->niveau_experience }}</span>
                            @if($offre->date_limite)
                            <span>📅 Limite : {{ $offre->date_limite->format('d/m/Y') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Description du poste</h2>
                <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap leading-relaxed">
                    {{ $offre->description }}
                </div>
            </div>
        </div>

        {{-- ── Sidebar : Postuler ───────────────────────────────────────── --}}
        <div class="lg:w-80 flex-shrink-0">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm sticky top-20">
                <div class="text-center mb-6">
                    <div class="text-4xl font-extrabold text-primary mb-1">
                        {{ $offre->candidatures->count() }}
                    </div>
                    <p class="text-sm text-gray-500">candidature(s) reçue(s)</p>
                </div>

                @auth
                    @if(auth()->user()->isCandidat())
                        @if($dejaPostule)
                            <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 text-center text-sm font-medium">
                                ✅ Vous avez déjà postulé à cette offre
                            </div>
                        @else
                            {{-- Formulaire de candidature --}}
                            <form method="POST" action="{{ route('candidatures.store', $offre) }}"
                                  enctype="multipart/form-data" class="space-y-4">
                                @csrf

                                <div>
                                    <label class="label">Lettre de motivation <span class="text-red-500">*</span></label>
                                    <textarea name="lettre_motivation" rows="6"
                                              class="input resize-none @error('lettre_motivation') border-red-400 @enderror"
                                              placeholder="Expliquez pourquoi vous êtes le candidat idéal (min. 100 caractères)...">{{ old('lettre_motivation') }}</textarea>
                                    @error('lettre_motivation')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="label">CV (PDF, max 5 Mo)</label>
                                    <input type="file" name="cv" accept=".pdf,.doc,.docx"
                                           class="input py-2 text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                                    @if(auth()->user()->cv_path)
                                        <p class="text-xs text-gray-400 mt-1">Votre CV de profil sera utilisé si vide.</p>
                                    @endif
                                    @error('cv')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="btn-primary w-full py-3 rounded-xl">
                                    Envoyer ma candidature
                                </button>
                            </form>
                        @endif
                    @elseif(auth()->user()->isRecruteur() && auth()->user()->id === $offre->user_id)
                        <a href="{{ route('recruteur.candidatures', $offre) }}"
                           class="btn-primary block text-center py-3 rounded-xl mb-3">
                            Voir les candidatures ({{ $offre->candidatures->count() }})
                        </a>
                        <a href="{{ route('offres.edit', $offre) }}"
                           class="btn-outline block text-center py-2.5 rounded-xl text-sm">
                            Modifier l'offre
                        </a>
                    @endif
                @else
                    <div class="text-center">
                        <p class="text-sm text-gray-500 mb-4">Connectez-vous pour postuler</p>
                        <a href="{{ route('login') }}" class="btn-primary block py-3 rounded-xl">
                            Se connecter
                        </a>
                        <a href="{{ route('register') }}" class="btn-outline block py-2.5 rounded-xl text-sm mt-3">
                            Créer un compte
                        </a>
                    </div>
                @endauth

                <div class="mt-6 pt-4 border-t border-gray-50 text-xs text-gray-400 space-y-1">
                    <p>Publié par <span class="font-medium text-gray-600">{{ $offre->recruteur->name }}</span></p>
                    <p>{{ $offre->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
