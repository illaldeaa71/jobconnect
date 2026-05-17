<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Offre;
use App\Models\Candidature;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ─── Tableau de bord admin ────────────────────────────────────────────────
    public function dashboard()
    {
        $stats = [
            'users'        => User::count(),
            'candidats'    => User::where('role', 'candidat')->count(),
            'recruteurs'   => User::where('role', 'recruteur')->count(),
            'offres'       => Offre::count(),
            'offres_actives' => Offre::active()->count(),
            'candidatures' => Candidature::count(),
        ];

        $offresRecentes   = Offre::with('recruteur')->latest()->take(5)->get();
        $usersRecents     = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'offresRecentes', 'usersRecents'));
    }

    // ─── Gestion des utilisateurs ─────────────────────────────────────────────
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    // ─── Changer le rôle d'un utilisateur ─────────────────────────────────────
    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:admin,recruteur,candidat']);
        $user->update(['role' => $request->role]);

        return back()->with('success', "Rôle de {$user->name} mis à jour.");
    }

    // ─── Supprimer un utilisateur ─────────────────────────────────────────────
    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }

    // ─── Gestion des offres ───────────────────────────────────────────────────
    public function offres(Request $request)
    {
        $offres = Offre::with('recruteur')
            ->when($request->filled('q'), fn($q) => $q->where('titre', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.offres', compact('offres'));
    }

    // ─── Activer/désactiver une offre ─────────────────────────────────────────
    public function toggleOffre(Offre $offre)
    {
        $offre->update(['is_active' => !$offre->is_active]);
        $msg = $offre->is_active ? 'Offre activée.' : 'Offre désactivée.';
        return back()->with('success', $msg);
    }

    // ─── Supprimer une offre ──────────────────────────────────────────────────
    public function destroyOffre(Offre $offre)
    {
        $offre->delete();
        return back()->with('success', 'Offre supprimée.');
    }
}
