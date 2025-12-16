<?php  // <--- CETTE LIGNE EST INDISPENSABLE

return [
    
    // Tarifs des services à la carte
    'service_prices' => [
        'visual' => 10000,
        'mini_video' => 60000,
        'long_video' => 180000,
        'photo_session' => 50000,
        'ad_setup' => 40000,
        'community_management' => 100000,
        'article' => 40000,
        'landing_page' => 50000,
        'website' => 150000,
        'dynamic_website' => 250000,
        'audit' => 50000,
        'translation' => 5000,
    ],

    // Remises abonnements
    'subscription_discounts' => [
        'monthly' => 0,
        'quarterly' => 10,
        'yearly' => 20,
    ],

    // Limites
    'limits' => [
        'max_profiles_per_user' => 5,
        'max_posts_per_day' => 10,
        'max_file_size' => 50 * 1024 * 1024, // 50MB
    ],

    // Métriques seuils
    'metrics_thresholds' => [
        'low_engagement_rate' => 2.0,
        'low_reach' => 5000,
        'low_posts_count' => 10,
    ],

    // Canaux sociaux
    'social_platforms' => [
        'facebook',
        'instagram',
        'linkedin',
        'tiktok',
        'youtube',
        'twitter',
    ],

    // Statuts de workflow
    'order_statuses' => [
        'pending' => 'En attente',
        'in_progress' => 'En cours',
        'completed' => 'Terminé',
        'cancelled' => 'Annulé',
    ],

    // Types de rapports
    'report_types' => [
        'weekly' => 'Hebdomadaire',
        'monthly' => 'Mensuel',
        'campaign' => 'Campagne',
        'final' => 'Final',
    ],
];