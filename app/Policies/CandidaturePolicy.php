<?php

namespace App\Policies;

use App\Models\Candidature;
use App\Models\User;

class CandidaturePolicy
{
    // Seul le recruteur de l'offre ou l'admin peut modifier le statut
    public function update(User $user, Candidature $candidature): bool
    {
        return $user->id === $candidature->offre->user_id || $user->isAdmin();
    }

    // Seul le candidat lui-même peut supprimer sa candidature
    public function delete(User $user, Candidature $candidature): bool
    {
        return $user->id === $candidature->user_id;
    }
}
