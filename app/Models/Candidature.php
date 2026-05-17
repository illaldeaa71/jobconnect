<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = [
        'offre_id', 'user_id', 'lettre_motivation',
        'cv_path', 'statut', 'commentaire_recruteur',
    ];

    // Relations
    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }

    public function candidat()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Badge statut
    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">En attente</span>',
            'vue'        => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">Vue</span>',
            'acceptee'   => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Acceptée</span>',
            'refusee'    => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Refusée</span>',
            default      => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">Inconnue</span>',
        };
    }
}
