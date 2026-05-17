@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="text-2xl font-bold">Job<span class="text-primary">Connect</span></span>
            </a>
            <h1 class="mt-6 text-2xl font-bold text-gray-900">Bon retour !</h1>
            <p class="text-gray-500 mt-1">Connectez-vous à votre compte</p>
        </div>

        {{-- Formulaire --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="label">Adresse email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           class="input @error('email') border-red-400 @enderror"
                           placeholder="vous@exemple.com"
                           required autofocus autocomplete="email">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Mot de passe --}}
                <div>
                    <label for="password" class="label">Mot de passe</label>
                    <input type="password" id="password" name="password"
                           class="input @error('password') border-red-400 @enderror"
                           placeholder="••••••••"
                           required autocomplete="current-password">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Se souvenir --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-primary">
                        Se souvenir de moi
                    </label>
                </div>

                <button type="submit" class="btn-primary w-full py-3 text-base rounded-xl">
                    Se connecter
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="text-primary font-semibold hover:underline">S'inscrire</a>
        </p>
    </div>
</div>
@endsection
