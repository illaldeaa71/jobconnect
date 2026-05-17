<?php

namespace App\Policies;

use App\Models\Offre;
use App\Models\User;

class OffrePolicy
{
    public function update(User $user, Offre $offre): bool
    {
        return $user->id === $offre->user_id || $user->isAdmin();
    }

    public function delete(User $user, Offre $offre): bool
    {
        return $user->id === $offre->user_id || $user->isAdmin();
    }

    public function view(User $user, Offre $offre): bool
    {
        return $user->id === $offre->user_id || $user->isAdmin();
    }
}
