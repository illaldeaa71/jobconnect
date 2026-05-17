<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'telephone', 'ville', 'bio', 'cv_path', 'logo', 'entreprise',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relations
    public function offres()
    {
        return $this->hasMany(Offre::class);
    }

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }

    // Helpers de rôle
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isRecruteur(): bool
    {
        return $this->role === 'recruteur';
    }

    public function isCandidat(): bool
    {
        return $this->role === 'candidat';
    }

    // Vérifie si le candidat a déjà postulé à une offre
    public function aPostule(int $offreId): bool
    {
        return $this->candidatures()->where('offre_id', $offreId)->exists();
    }
}
