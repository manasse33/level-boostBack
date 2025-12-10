<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_order()
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);
        $package = Package::factory()->create(['price' => 150000]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/orders', [
                'profile_id' => $profile->id,
                'package_id' => $package->id,
                'notes' => 'Test order',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'id',
                'order_number',
                'total_amount',
                'status',
            ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'profile_id' => $profile->id,
            'package_id' => $package->id,
        ]);
    }

    public function test_order_calculates_total_correctly()
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);
        $package = Package::factory()->create(['price' => 150000]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/orders', [
                'profile_id' => $profile->id,
                'package_id' => $package->id,
                'add_ons' => ['extra_visual', 'photo_session'],
            ]);

        $expectedTotal = 150000 + 10000 + 50000; // package + visual + photo

        $response->assertStatus(201)
            ->assertJson([
                'total_amount' => $expectedTotal,
            ]);
    }

    public function test_unauthorized_user_cannot_view_other_orders()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user1->id]);

        $response = $this->actingAs($user2, 'sanctum')
            ->getJson("/api/orders/{$order->id}");

        $response->assertStatus(403);
    }
}
