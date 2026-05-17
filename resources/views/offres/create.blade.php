@extends('layouts.app')
@section('title', 'Publier une offre')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">
        <a href="{{ route('recruteur.dashboard') }}" class="text-sm text-primary hover:underline flex items-center gap-1">
            ← Retour au tableau de bord
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mt-4">Publier une nouvelle offre</h1>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">
        <form method="POST" action="{{ route('offres.store') }}" class="space-y-6">
            @csrf

            {{-- Titre --}}
            <div>
                <label class="label">Titre du poste <span class="text-red-500">*</span></label>
                <input type="text" name="titre" value="{{ old('titre') }}"
                       class="input @error('titre') border-red-400 @enderror"
                       placeholder="ex: Développeur Full Stack Laravel" required>
                @error('titre')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Entreprise --}}
                <div>
                    <label class="label">Entreprise <span class="text-red-500">*</span></label>
                    <input type="text" name="entreprise" value="{{ old('entreprise', auth()->user()->entreprise) }}"
                           class="input @error('entreprise') border-red-400 @enderror"
                           placeholder="Nom de votre entreprise" required>
                    @error('entreprise')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Lieu --}}
                <div>
                    <label class="label">Lieu <span class="text-red-500">*</span></label>
                    <input type="text" name="lieu" value="{{ old('lieu') }}"
                           class="input @error('lieu') border-red-400 @enderror"
                           placeholder="Casablanca, Télétravail..." required>
                    @error('lieu')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Type de contrat --}}
                <div>
                    <label class="label">Type de contrat <span class="text-red-500">*</span></label>
                    <select name="type_contrat" class="input @error('type_contrat') border-red-400 @enderror" required>
                        <option value="">Choisir...</option>
                        @foreach(['CDI', 'CDD', 'Stage', 'Freelance', 'Alternance'] as $type)
                            <option value="{{ $type }}" {{ old('type_contrat') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('type_contrat')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Secteur --}}
                <div>
                    <label class="label">Secteur <span class="text-red-500">*</span></label>
                    <input type="text" name="secteur" value="{{ old('secteur') }}"
                           class="input" placeholder="IT, Finance, RH..." required>
                    @error('secteur')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Salaire min --}}
                <div>
                    <label class="label">Salaire minimum (MAD/mois)</label>
                    <input type="number" name="salaire_min" value="{{ old('salaire_min') }}"
                           class="input" placeholder="ex: 5000" min="0">
                    @error('salaire_min')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Salaire max --}}
                <div>
                    <label class="label">Salaire maximum (MAD/mois)</label>
                    <input type="number" name="salaire_max" value="{{ old('salaire_max') }}"
                           class="input" placeholder="ex: 10000" min="0">
                    @error('salaire_max')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Niveau d'expérience --}}
                <div>
                    <label class="label">Niveau d'expérience <span class="text-red-500">*</span></label>
                    <select name="niveau_experience" class="input" required>
                        @foreach(['Débutant', '1-2 ans', '3-5 ans', '5+ ans', 'Senior', 'Expert'] as $nv)
                            <option value="{{ $nv }}" {{ old('niveau_experience') === $nv ? 'selected' : '' }}>{{ $nv }}</option>
                        @endforeach
                    </select>
                    @error('niveau_experience')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Date limite --}}
                <div>
                    <label class="label">Date limite de candidature</label>
                    <input type="date" name="date_limite" value="{{ old('date_limite') }}"
                           class="input" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    @error('date_limite')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="label">Description du poste <span class="text-red-500">*</span></label>
                <textarea name="description" rows="10"
                          class="input resize-y @error('description') border-red-400 @enderror"
                          placeholder="Décrivez le poste, les missions, les compétences requises, les avantages... (min. 50 caractères)"
                          required>{{ old('description') }}</textarea>
                @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="btn-primary py-3 px-8 rounded-xl">
                    Publier l'offre
                </button>
                <a href="{{ route('recruteur.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
