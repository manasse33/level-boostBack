<?php

namespace App\Observers;

use App\Models\Profile;
class ProfileObserver
{
    public function created(Profile $profile)
    {
        // Créer un post de bienvenue automatique
        Post::create([
            'profile_id' => $profile->id,
            'user_id' => $profile->user_id,
            'type' => 'article',
            'title' => "Bienvenue {$profile->title} sur Level Boost!",
            'content' => "Nous sommes ravis de présenter {$profile->title} sur notre plateforme.",
            'status' => 'draft',
        ]);
    }

    public function updated(Profile $profile)
    {
        if ($profile->isDirty('status') && $profile->status === 'active') {
            $profile->user->notify(new ProfileActivatedNotification($profile));
        }
    }
}

// Enregistrer les observers dans AppServiceProvider
public function boot()
{
    Order::observe(OrderObserver::class);
    Profile::observe(ProfileObserver::class);
}
