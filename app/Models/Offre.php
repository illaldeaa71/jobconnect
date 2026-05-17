<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Offre extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'titre', 'description', 'entreprise', 'lieu',
        'type_contrat', 'salaire_min', 'salaire_max', 'secteur',
        'niveau_experience', 'date_limite', 'is_active',
    ];

    protected $casts = [
        'date_limite' => 'date',
        'is_active'   => 'boolean',
    ];

    // Relations
    public function recruteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // Accesseur pour le libellé du salaire
    public function getSalaireLibelleAttribute(): string
    {
        if ($this->salaire_min && $this->salaire_max) {
            return number_format($this->salaire_min, 0, ',', ' ') . ' – ' . number_format($this->salaire_max, 0, ',', ' ') . ' MAD';
        }
        if ($this->salaire_min) {
            return 'À partir de ' . number_format($this->salaire_min, 0, ',', ' ') . ' MAD';
        }
        return 'À négocier';
    }

    // Badge couleur pour le type de contrat
    public function getBadgeColorAttribute(): string
    {
        return match($this->type_contrat) {
            'CDI'        => 'bg-green-100 text-green-800',
            'CDD'        => 'bg-blue-100 text-blue-800',
            'Stage'      => 'bg-yellow-100 text-yellow-800',
            'Freelance'  => 'bg-purple-100 text-purple-800',
            'Alternance' => 'bg-orange-100 text-orange-800',
            default      => 'bg-gray-100 text-gray-800',
        };
    }
}
