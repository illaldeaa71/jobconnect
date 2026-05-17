<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OffreController extends Controller
{
    // ─── Liste publique des offres (avec filtres) ─────────────────────────────
    public function index(Request $request)
    {
        $query = Offre::with('recruteur')->active()->recent();

        // Filtres de recherche
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('titre', 'like', "%$q%")
                    ->orWhere('description', 'like', "%$q%")
                    ->orWhere('entreprise', 'like', "%$q%");
            });
        }

        if ($request->filled('lieu')) {
            $query->where('lieu', 'like', '%' . $request->lieu . '%');
        }

        if ($request->filled('type_contrat')) {
            $query->where('type_contrat', $request->type_contrat);
        }

        if ($request->filled('secteur')) {
            $query->where('secteur', 'like', '%' . $request->secteur . '%');
        }

        $offres = $query->paginate(9)->withQueryString();

        return view('offres.index', compact('offres'));
    }

    // ─── Détail d'une offre ───────────────────────────────────────────────────
    public function show(Offre $offre)
    {
        $offre->load('recruteur', 'candidatures');
        $dejaPostule = Auth::check() ? Auth::user()->aPostule($offre->id) : false;

        return view('offres.show', compact('offre', 'dejaPostule'));
    }

    // ─── Formulaire de création (recruteur) ───────────────────────────────────
    public function create()
    {
        return view('offres.create');
    }

    // ─── Enregistrer une nouvelle offre ──────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'             => ['required', 'string', 'max:255'],
            'description'       => ['required', 'string', 'min:50'],
            'entreprise'        => ['required', 'string', 'max:255'],
            'lieu'              => ['required', 'string', 'max:255'],
            'type_contrat'      => ['required', 'in:CDI,CDD,Stage,Freelance,Alternance'],
            'salaire_min'       => ['nullable', 'numeric', 'min:0'],
            'salaire_max'       => ['nullable', 'numeric', 'gte:salaire_min'],
            'secteur'           => ['required', 'string', 'max:100'],
            'niveau_experience' => ['required', 'string', 'max:100'],
            'date_limite'       => ['nullable', 'date', 'after:today'],
        ]);

        $offre = Auth::user()->offres()->create($validated);

        return redirect()->route('offres.show', $offre)
            ->with('success', 'L\'offre a été publiée avec succès !');
    }

    // ─── Formulaire d'édition ─────────────────────────────────────────────────
    public function edit(Offre $offre)
    {
        $this->authorize('update', $offre);
        return view('offres.edit', compact('offre'));
    }

    // ─── Mettre à jour une offre ──────────────────────────────────────────────
    public function update(Request $request, Offre $offre)
    {
        $this->authorize('update', $offre);

        $validated = $request->validate([
            'titre'             => ['required', 'string', 'max:255'],
            'description'       => ['required', 'string', 'min:50'],
            'entreprise'        => ['required', 'string', 'max:255'],
            'lieu'              => ['required', 'string', 'max:255'],
            'type_contrat'      => ['required', 'in:CDI,CDD,Stage,Freelance,Alternance'],
            'salaire_min'       => ['nullable', 'numeric', 'min:0'],
            'salaire_max'       => ['nullable', 'numeric', 'gte:salaire_min'],
            'secteur'           => ['required', 'string', 'max:100'],
            'niveau_experience' => ['required', 'string', 'max:100'],
            'date_limite'       => ['nullable', 'date'],
            'is_active'         => ['boolean'],
        ]);

        $offre->update($validated);

        return redirect()->route('offres.show', $offre)
            ->with('success', 'L\'offre a été mise à jour.');
    }

    // ─── Supprimer une offre ──────────────────────────────────────────────────
    public function destroy(Offre $offre)
    {
        $this->authorize('delete', $offre);
        $offre->delete();

        return redirect()->route('recruteur.dashboard')
            ->with('success', 'L\'offre a été supprimée.');
    }
}
