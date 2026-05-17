@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">

    <div class="w-full max-w-lg" x-data="{ role: 'candidat' }">

        <h1 class="text-2xl font-bold text-center mb-6">
            Créer votre compte
        </h1>

        <div class="bg-white p-6 rounded-xl shadow">

            <!-- ROLE SELECT -->
            <div class="grid grid-cols-2 gap-4 mb-6">

                <label class="border p-4 rounded cursor-pointer text-center"
                       :class="role === 'candidat' ? 'border-blue-500 bg-blue-50' : ''">
                    <input type="radio" value="candidat" x-model="role" class="hidden">
                    👤 Candidat
                </label>

                <label class="border p-4 rounded cursor-pointer text-center"
                       :class="role === 'recruteur' ? 'border-blue-500 bg-blue-50' : ''">
                    <input type="radio" value="recruteur" x-model="role" class="hidden">
                    🏢 Recruteur
                </label>

            </div>

            <!-- FORM -->
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- ROLE HIDDEN -->
                <input type="hidden" name="role" x-model="role">

                <!-- NAME -->
                <input type="text" name="name" placeholder="Nom complet"
                       class="w-full border p-2 rounded" required>

                <!-- EMAIL -->
                <input type="email" name="email" placeholder="Email"
                       class="w-full border p-2 rounded" required>

                <!-- TELEPHONE -->
                <input type="text" name="telephone" placeholder="Téléphone"
                       class="w-full border p-2 rounded">

                <!-- VILLE -->
                <input type="text" name="ville" placeholder="Ville"
                       class="w-full border p-2 rounded">

                <!-- ENTREPRISE -->
                <div x-show="role === 'recruteur'">
                    <input type="text" name="entreprise"
                           placeholder="Nom entreprise"
                           class="w-full border p-2 rounded">
                </div>

                <!-- PASSWORD -->
                <input type="password" name="password" placeholder="Mot de passe"
                       class="w-full border p-2 rounded" required>

                <!-- CONFIRM -->
                <input type="password" name="password_confirmation"
                       placeholder="Confirmer mot de passe"
                       class="w-full border p-2 rounded" required>

                <!-- SUBMIT -->
                <button type="submit"
                        class="w-full bg-blue-600 text-white p-2 rounded">
                    Créer compte
                </button>

            </form>

        </div>
    </div>
</div>
@endsection