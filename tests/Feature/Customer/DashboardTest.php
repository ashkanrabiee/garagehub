<?php

namespace Tests\Feature\Customer;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_customer_can_access_dashboard(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $response = $this->actingAs($user)->get('/customer');

        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_access_customer_dashboard(): void
    {
        $response = $this->get('/customer');

        $response->assertStatus(302);
    }
}
