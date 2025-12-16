<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package; // <--- C'est cette ligne qui manquait !

class PackageSeeder extends Seeder
{
    public function run()
    {
        $packages = [
            [
                'name' => 'Pack Flash',
                'slug' => 'pack-flash',
                'type' => 'flash',
                'price' => 2000,
                'description' => '1 post + 1 design',
                'features' => ['1 post', '1 design professionnel'],
                'duration_days' => 7,
                'posts_count' => 1,
                'active' => true,
            ],
            [
                'name' => 'Pack Flash Boost',
                'slug' => 'pack-flash-boost',
                'type' => 'flash',
                'price' => 5000,
                'description' => '1 post + 1 design + boost publicitaire',
                'features' => ['1 post', '1 design', 'Boost publicitaire'],
                'duration_days' => 7,
                'posts_count' => 1,
                'active' => true,
            ],
            [
                'name' => 'Pack Découverte',
                'slug' => 'pack-decouverte',
                'type' => 'decouverte',
                'price' => 25000,
                'description' => 'Fiche profil + mise en avant basique',
                'features' => [
                    'Fiche profil',
                    '1 post de mise en avant',
                    '1 story',
                    'Newsletter mensuelle'
                ],
                'duration_days' => 30,
                'posts_count' => 1,
                'stories_count' => 1,
                'active' => true,
            ],
            [
                'name' => 'Pack Basique',
                'slug' => 'pack-basique',
                'type' => 'basique',
                'price' => 60000,
                'description' => 'Visibilité organique pendant 2 semaines',
                'features' => [
                    'Fiche profil enrichie',
                    '2 posts (carrousel/vidéo)',
                    '3 stories',
                    'Promotion organique 2 semaines',
                    'Rapport simple'
                ],
                'duration_days' => 14,
                'posts_count' => 2,
                'stories_count' => 3,
                'active' => true,
            ],
            [
                'name' => 'Pack Standard',
                'slug' => 'pack-standard',
                'type' => 'standard',
                'price' => 150000,
                'description' => 'Visibilité amplifiée avec mini-vidéo',
                'features' => [
                    'Tout Pack Basique',
                    '1 mini-vidéo (30-45s)',
                    'Campagne sponsorisée légère',
                    'Optimisation SEO',
                    'Rapport complet + recommandations'
                ],
                'duration_days' => 30,
                'posts_count' => 3,
                'stories_count' => 5,
                'video_included' => true,
                'ad_budget_suggested' => 50000,
                'active' => true,
            ],
            [
                'name' => 'Pack Premium',
                'slug' => 'pack-premium',
                'type' => 'premium',
                'price' => 450000,
                'description' => 'Visibilité professionnelle complète',
                'features' => [
                    'Tout Pack Standard',
                    'Vidéo professionnelle (1-2 min)',
                    'Session photo pro (1h)',
                    'Community management 1 mois',
                    'Plan média sponsorisé',
                    'Coaching pitch/media training'
                ],
                'duration_days' => 30,
                'posts_count' => 12,
                'stories_count' => 15,
                'video_included' => true,
                'photo_session_included' => true,
                'ad_budget_suggested' => 150000,
                'active' => true,
            ],
            [
                'name' => 'Pack Élite',
                'slug' => 'pack-elite',
                'type' => 'elite',
                'price' => 1500000,
                'description' => 'Gestion complète 360° (contrat 3 mois minimum)',
                'features' => [
                    'Gestion complète 360°',
                    'Production vidéo longue',
                    'Stratégie partenariat',
                    'Events promotionnels',
                    'Booking initial',
                    'Reporting hebdo',
                    'Comités stratégiques mensuels'
                ],
                'duration_days' => 90,
                'posts_count' => 50,
                'video_included' => true,
                'photo_session_included' => true,
                'ad_budget_suggested' => 500000,
                'active' => true,
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}