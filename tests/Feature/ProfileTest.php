<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_profile()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/profiles', [
                'type' => 'artist',
                'title' => 'Mon Profil Artiste',
                'description' => 'Description de mon profil artiste avec plus de 50 caractères pour respecter la validation.',
                'category' => 'Musique',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'id',
                'title',
                'slug',
                'status',
            ]);

        $this->assertDatabaseHas('profiles', [
            'user_id' => $user->id,
            'title' => 'Mon Profil Artiste',
        ]);
    }

    public function test_profile_increments_views_on_show()
    {
        $profile = Profile::factory()->create(['status' => 'active', 'views_count' => 0]);

        $response = $this->getJson("/api/profiles/{$profile->slug}");

        $response->assertStatus(200);
        
        $this->assertEquals(1, $profile->fresh()->views_count);
    }
}

