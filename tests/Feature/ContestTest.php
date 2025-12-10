<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
class ContestTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_participate_in_contest()
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);
        $contest = Contest::factory()->create(['status' => 'active']);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/contests/{$contest->slug}/participate", [
                'profile_id' => $profile->id,
                'submission_data' => [
                    'content' => 'Ma participation',
                    'media_url' => 'https://example.com/media.jpg',
                ],
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('contest_participants', [
            'contest_id' => $contest->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_vote_for_participant()
    {
        $user = User::factory()->create();
        $contest = Contest::factory()->create(['status' => 'active', 'voting_enabled' => true]);
        $participant = ContestParticipant::factory()->create(['contest_id' => $contest->id]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/contests/{$contest->slug}/participants/{$participant->id}/vote");

        $response->assertStatus(200);
        
        $this->assertEquals(1, $participant->fresh()->votes_count);
    }
}