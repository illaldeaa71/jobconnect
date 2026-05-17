<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CandidatureController extends Controller
{
    // ─── Soumettre une candidature ────────────────────────────────────────────
    public function store(Request $request, Offre $offre)
    {
        if (!Auth::user()->isCandidat()) {
            return back()->with('error', 'Seuls les candidats peuvent postuler.');
        }

        if (Auth::user()->aPostule($offre->id)) {
            return back()->with('error', 'Vous avez déjà postulé à cette offre.');
        }

        $validated = $request->validate([
            'lettre_motivation' => ['required', 'string', 'min:100', 'max:3000'],
            'cv'                => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $cvPath = null;

        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
        } elseif (Auth::user()->cv_path) {
            $cvPath = Auth::user()->cv_path;
        }

        Candidature::create([
            'offre_id'          => $offre->id,
            'user_id'           => Auth::id(),
            'lettre_motivation' => $validated['lettre_motivation'],
            'cv_path'           => $cvPath,
        ]);

        return redirect()->route('candidat.dashboard')
            ->with('success', 'Votre candidature a été envoyée avec succès !');
    }

    // ─── Mes candidatures (candidat) ──────────────────────────────────────────
    public function mesCandidatures()
    {
        $candidatures = Auth::user()->candidatures()
            ->with('offre.recruteur')
            ->latest()
            ->get();

        return view('candidat.dashboard', compact('candidatures'));
    }

    // ─── Candidatures reçues (recruteur) ─────────────────────────────────────
    public function candidaturesRecues(Offre $offre)
    {
        $candidatures = $offre->candidatures()
            ->with('candidat')
            ->latest()
            ->get();

        $offre->candidatures()
            ->where('statut', 'en_attente')
            ->update(['statut' => 'vue']);

        return view('recruteur.candidatures', compact('offre', 'candidatures'));
    }

    // ─── Changer statut candidature ───────────────────────────────────────────
    public function updateStatut(Request $request, Candidature $candidature)
    {
        $validated = $request->validate([
            'statut'                => ['required', 'in:vue,acceptee,refusee'],
            'commentaire_recruteur' => ['nullable', 'string', 'max:1000'],
        ]);

        $candidature->update($validated);

        return back()->with('success', 'Statut mis à jour.');
    }

    // ─── Supprimer candidature ────────────────────────────────────────────────
    public function destroy(Candidature $candidature)
    {
        if ($candidature->cv_path && $candidature->cv_path !== Auth::user()->cv_path) {
            Storage::disk('public')->delete($candidature->cv_path);
        }

        $candidature->delete();

        return back()->with('success', 'Candidature retirée.');
    }
}