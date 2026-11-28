<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTokenAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_bearer_token_can_read_current_user(): void
    {
        $user = User::factory()->create(['peran' => 'operator_logistik']);
        $plainToken = 'cargo-trace-test-token';
        $user->forceFill(['api_token_hash' => hash('sha256', $plainToken)])->save();

        $this->withHeader('Authorization', 'Bearer '.$plainToken)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('data.peran', 'operator_logistik');
    }

    public function test_missing_bearer_token_is_rejected(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_invalid_bearer_token_is_rejected(): void
    {
        $this->withHeader('Authorization', 'Bearer invalid-token')
            ->getJson('/api/user')
            ->assertUnauthorized();
    }
}
