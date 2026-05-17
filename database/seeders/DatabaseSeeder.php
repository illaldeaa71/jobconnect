<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Offre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ─────────────────────────────────────────────────────────────
        $admin = User::create([
            'name'       => 'Admin JobConnect',
            'email'      => 'admin@jobconnect.ma',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
            'ville'      => 'Casablanca',
        ]);

        // ── Recruteurs ────────────────────────────────────────────────────────
        $recruteurs = [
            ['name' => 'Karim Benali',   'email' => 'karim@techcorp.ma',  'entreprise' => 'TechCorp Maroc'],
            ['name' => 'Sara Oulad',     'email' => 'sara@mediagroup.ma', 'entreprise' => 'MediaGroup SA'],
            ['name' => 'Youssef Amrani', 'email' => 'y.amrani@btp.ma',    'entreprise' => 'Atlas BTP'],
        ];

        foreach ($recruteurs as $data) {
            User::create(array_merge($data, [
                'password' => Hash::make('password'),
                'role'     => 'recruteur',
                'ville'    => 'Casablanca',
            ]));
        }

        // ── Candidats ─────────────────────────────────────────────────────────
        $candidats = [
            ['name' => 'Fatima Zahra Idrissi', 'email' => 'fz.idrissi@gmail.com'],
            ['name' => 'Mehdi Tazi',            'email' => 'mehdi.tazi@outlook.com'],
            ['name' => 'Nadia Berrada',          'email' => 'nadia.berrada@gmail.com'],
        ];

        foreach ($candidats as $data) {
            User::create(array_merge($data, [
                'password' => Hash::make('password'),
                'role'     => 'candidat',
                'ville'    => 'Agadir',
            ]));
        }

        // ── Offres ────────────────────────────────────────────────────────────
        $recruteurUsers = User::where('role', 'recruteur')->get();

        $offresData = [
            [
                'titre'             => 'Développeur Full Stack Laravel / Vue.js',
                'description'       => "Nous recherchons un développeur Full Stack passionné pour rejoindre notre équipe dynamique.\n\nMissions :\n- Développement de nouvelles fonctionnalités sur notre plateforme web\n- Maintenance et optimisation du code existant\n- Participation aux revues de code et aux réunions d'équipe\n- Collaboration étroite avec les équipes design et produit\n\nCompétences requises :\n- Maîtrise de Laravel (PHP)\n- Expérience avec Vue.js ou React\n- Connaissance de MySQL et des bases NoSQL\n- Bonne compréhension de Git et des méthodes Agile\n\nNous offrons un environnement de travail moderne, des défis techniques stimulants et des perspectives d'évolution.",
                'entreprise'        => 'TechCorp Maroc',
                'lieu'              => 'Casablanca',
                'type_contrat'      => 'CDI',
                'salaire_min'       => 8000,
                'salaire_max'       => 15000,
                'secteur'           => 'Informatique / IT',
                'niveau_experience' => '2-3 ans',
                'user_id'           => $recruteurUsers[0]->id,
            ],
            [
                'titre'             => 'Chargé(e) de Marketing Digital',
                'description'       => "MediaGroup SA recrute un(e) Chargé(e) de Marketing Digital pour renforcer son équipe.\n\nMissions :\n- Gestion des réseaux sociaux (Facebook, Instagram, LinkedIn)\n- Création et optimisation de campagnes SEA/SEO\n- Analyse des performances et reporting mensuel\n- Rédaction de contenus pour le blog et les newsletters\n\nProfil recherché :\n- Formation Bac+3 minimum en marketing\n- Maîtrise des outils Google Analytics, Google Ads\n- Esprit créatif et analytique\n- Excellente maîtrise du français et de l'arabe",
                'entreprise'        => 'MediaGroup SA',
                'lieu'              => 'Rabat',
                'type_contrat'      => 'CDI',
                'salaire_min'       => 6000,
                'salaire_max'       => 9000,
                'secteur'           => 'Marketing / Communication',
                'niveau_experience' => '1-2 ans',
                'user_id'           => $recruteurUsers[1]->id,
            ],
            [
                'titre'             => 'Ingénieur Génie Civil – Stage PFE',
                'description'       => "Atlas BTP propose un stage de fin d'études (PFE) pour les étudiants en Génie Civil.\n\nVous serez intégré(e) à notre équipe de chantier et participerez à :\n- Le suivi de l'avancement des travaux\n- La vérification de la conformité aux plans\n- La rédaction de rapports de chantier\n- Les réunions de coordination avec les sous-traitants\n\nCe stage peut déboucher sur une embauche en CDI pour les profils exceptionnels.",
                'entreprise'        => 'Atlas BTP',
                'lieu'              => 'Agadir',
                'type_contrat'      => 'Stage',
                'salaire_min'       => 2000,
                'salaire_max'       => 3000,
                'secteur'           => 'BTP / Construction',
                'niveau_experience' => 'Débutant',
                'user_id'           => $recruteurUsers[2]->id,
            ],
            [
                'titre'             => 'Data Analyst',
                'description'       => "TechCorp Maroc cherche un Data Analyst pour analyser et valoriser nos données.\n\nMissions :\n- Collecte, nettoyage et analyse de données\n- Création de tableaux de bord avec Power BI\n- Détection de tendances et d'opportunités business\n- Présentation des insights aux équipes métier\n\nStack technique : Python, SQL, Power BI, Excel avancé.",
                'entreprise'        => 'TechCorp Maroc',
                'lieu'              => 'Casablanca',
                'type_contrat'      => 'CDI',
                'salaire_min'       => 9000,
                'salaire_max'       => 14000,
                'secteur'           => 'Informatique / Data',
                'niveau_experience' => '3-5 ans',
                'user_id'           => $recruteurUsers[0]->id,
            ],
            [
                'titre'             => 'Community Manager Freelance',
                'description'       => "MediaGroup SA recherche un(e) Community Manager Freelance pour gérer la présence en ligne de plusieurs de nos clients.\n\nMissions :\n- Animation des communautés sur les réseaux sociaux\n- Création de contenu visuel (Canva, Photoshop)\n- Modération et engagement avec la communauté\n- Reporting hebdomadaire\n\nDisponibilité : 20h/semaine minimum.",
                'entreprise'        => 'MediaGroup SA',
                'lieu'              => 'Télétravail',
                'type_contrat'      => 'Freelance',
                'salaire_min'       => 4000,
                'salaire_max'       => 6000,
                'secteur'           => 'Marketing / Réseaux sociaux',
                'niveau_experience' => '1-2 ans',
                'user_id'           => $recruteurUsers[1]->id,
            ],
        ];

        foreach ($offresData as $data) {
            Offre::create($data);
        }
    }
}
