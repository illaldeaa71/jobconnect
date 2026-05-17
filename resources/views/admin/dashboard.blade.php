@extends('layouts.app')
@section('title', 'Administration')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <h1 class="text-3xl font-bold text-gray-900 mb-8">Tableau de bord Administration</h1>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-10">
        @foreach([
            ['👥', $stats['users'], 'Utilisateurs', 'text-blue-600', 'bg-blue-50'],
            ['🧑‍💼', $stats['candidats'], 'Candidats', 'text-indigo-600', 'bg-indigo-50'],
            ['🏢', $stats['recruteurs'], 'Recruteurs', 'text-purple-600', 'bg-purple-50'],
            ['📋', $stats['offres'], 'Offres total', 'text-orange-600', 'bg-orange-50'],
            ['✅', $stats['offres_actives'], 'Offres actives', 'text-green-600', 'bg-green-50'],
            ['📨', $stats['candidatures'], 'Candidatures', 'text-red-600', 'bg-red-50'],
        ] as [$icon, $val, $label, $color, $bg])
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm text-center">
            <div class="text-xl {{ $bg }} rounded-lg w-9 h-9 flex items-center justify-center mx-auto mb-2">{{ $icon }}</div>
            <div class="text-2xl font-extrabold {{ $color }}">{{ $val }}</div>
            <div class="text-xs text-gray-500 mt-0.5">{{ $label }}</div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- Dernières offres --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
                <h2 class="font-bold text-gray-900">Dernières offres</h2>
                <a href="{{ route('admin.offres') }}" class="text-sm text-primary hover:underline">Gérer →</a>
            </div>
            @foreach($offresRecentes as $offre)
            <div class="px-6 py-4 border-b border-gray-50 last:border-b-0">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-sm text-gray-900">{{ $offre->titre }}</p>
                        <p class="text-xs text-gray-400">{{ $offre->entreprise }} • {{ $offre->recruteur->name }}</p>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $offre->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $offre->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Derniers utilisateurs --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
                <h2 class="font-bold text-gray-900">Nouveaux inscrits</h2>
                <a href="{{ route('admin.users') }}" class="text-sm text-primary hover:underline">Gérer →</a>
            </div>
            @foreach($usersRecents as $user)
            <div class="px-6 py-4 border-b border-gray-50 last:border-b-0 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary text-sm font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium text-sm text-gray-900">{{ $user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $user->email }}</p>
                    </div>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full capitalize
                    {{ $user->role === 'admin' ? 'bg-red-100 text-red-700' : ($user->role === 'recruteur' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700') }}">
                    {{ $user->role }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
