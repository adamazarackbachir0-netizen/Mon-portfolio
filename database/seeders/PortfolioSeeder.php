<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Parcours;
use App\Models\Projet;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Parcours::truncate();
        Experience::truncate();
        Projet::truncate();

        $parcours = [
            ['annee' => '2024', 'diplome' => 'Baccalauréat scientifique', 'etablissement' => 'Lycée Franco-Arabe d’Abéché', 'description' => 'Formation axée sur les mathématiques, les sciences physiques et les fondamentaux scientifiques.', 'image' => 'images/lycee-abeche.jpg', 'ordre' => 1],
            ['annee' => 'Octobre 2025 – Juin 2027', 'diplome' => 'DUT Génie Informatique — en cours', 'etablissement' => 'École Supérieure de Technologie d’Essaouira (ESTE)', 'description' => 'Programmation orientée objet, développement web et mobile, bases de données et réseaux informatiques.', 'image' => 'images/este-essaouira.jpg', 'ordre' => 2],
        ];

        foreach ($parcours as $item) {
            Parcours::create($item);
        }

        $experiences = [
            ['poste' => 'Stagiaire en informatique', 'entreprise' => 'ZMG Solutions SARL', 'periode' => 'Juin 2026 – Juillet 2026', 'lieu' => 'Fès', 'description' => 'Conception et développement d’une application de facturation avec Laravel. Création de pages de gestion des clients, des factures et des paiements, puis réalisation de tests fonctionnels, d’optimisations et du déploiement.', 'type' => 'Stage'],
            ['poste' => 'Agent cartographe', 'entreprise' => 'INSEED', 'periode' => 'Mars 2025 – Septembre 2025', 'lieu' => 'N’Djamena, Tchad', 'description' => 'Collecte et organisation de données géographiques sur le terrain, respect des consignes et des normes de qualité, puis analyse et coordination des informations pour la production de cartes.', 'type' => 'Expérience professionnelle', 'image' => 'images/inseed.jpg'],
        ];

        foreach ($experiences as $item) {
            Experience::create($item);
        }

        Projet::create([
            'titre' => 'Plateforme de location immobilière',
            'technologies' => 'Next.js, React, TypeScript, Tailwind CSS, Node.js, Express, PostgreSQL, Supabase',
            'description' => 'Projet personnel permettant de découvrir, réserver et publier des logements à Essaouira et Ghazoua, avec gestion des comptes, des réservations et des propriétés.',
            'lien_demo' => 'https://location-essaouira.vercel.app',
        ]);
        Projet::create([
            'titre' => 'Gestion sécurisée des accès',
            'technologies' => 'PHP, Laravel, Blade, HTML5, CSS3, JavaScript, Bootstrap, MySQL, Git, GitHub',
            'description' => 'Projet académique attribuant des droits d’accès selon les rôles des utilisateurs afin de sécuriser les ressources et les fonctionnalités.',
        ]);
    }
}
