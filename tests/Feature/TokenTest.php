<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_credentials_return_a_token_that_works(): void
    {
        User::factory()->create(['email' => 'abd@example.com', 'password' => 'secret-password']);

        $token = $this->postJson('/api/tokens', [
            'email' => 'abd@example.com',
            'password' => 'secret-password',
            'device_name' => 'api-client',
        ])->assertCreated()->json('token');

        $this->withToken($token)->getJson('/api/assets')->assertOk();
    }

    public function test_wrong_password_returns_422(): void
    {
        User::factory()->create(['email' => 'abd@example.com', 'password' => 'secret-password']);

        $this->postJson('/api/tokens', [
            'email' => 'abd@example.com',
            'password' => 'wrong',
            'device_name' => 'api-client',
        ])->assertUnprocessable()->assertJsonValidationErrors(['email']);
    }
}
