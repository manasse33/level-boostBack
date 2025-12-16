<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contest; // <--- C'est cette ligne qui manquait !

class ContestSeeder extends Seeder
{
    public function run()
    {
        $contests = [
            [
                'title' => 'Top 10 Nouveaux Talents du Mois',
                'slug' => 'top-10-talents-' . now()->format('Y-m'),
                'type' => 'talent',
                'objective' => 'Découverte / Reach',
                'description' => 'Votez pour vos artistes préférés ce mois-ci',
                'rules' => [
                    'Ouvrir à tous les artistes inscrits',
                    'Vote public + jury',
                    'Top 10 sélectionnés'
                ],
                'prizes' => [
                    '1er place' => 'Pack Premium offert',
                    '2ème place' => 'Pack Standard offert',
                    '3ème place' => 'Pack Basique offert'
                ],
                'status' => 'active',
                'started_at' => now(),
                'ended_at' => now()->addMonth(),
                'voting_enabled' => true,
                'featured' => true,
            ],
            [
                'title' => 'Challenge Viral #LevelBoostLaunch',
                'slug' => 'challenge-levelboost-launch',
                'type' => 'engagement',
                'objective' => 'Engagement',
                'description' => 'Créez du contenu viral avec notre hashtag',
                'rules' => [
                    'Publier avec #LevelBoostLaunch',
                    'Mentionner @levelboost',
                    'Contenu original uniquement'
                ],
                'prizes' => [
                    'Contenu le plus viral' => '100 000 FCFA + Pack Standard'
                ],
                'status' => 'active',
                'started_at' => now(),
                'ended_at' => now()->addWeeks(2),
                'voting_enabled' => false,
                'featured' => true,
            ],
        ];

        foreach ($contests as $contest) {
            Contest::create($contest);
        }
    }
}