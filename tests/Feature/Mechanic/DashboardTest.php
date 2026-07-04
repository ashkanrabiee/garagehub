<?php

namespace Tests\Feature\Mechanic;

use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function defineDatabaseMigrations(): void
    {
        $this->loadLaravelMigrations();
    }

    public function test_mechanic_owner_can_access_dashboard(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $workshop = Workshop::factory()->create(['owner_id' => $user->id]);
        $user->workshops()->attach($workshop->id, ['role' => 'owner']);

        $response = $this->actingAs($user)->get('/mechanic');

        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/mechanic');

        $response->assertStatus(302);
    }
}
