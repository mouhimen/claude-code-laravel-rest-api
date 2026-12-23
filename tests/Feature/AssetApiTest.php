<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AssetApiTest extends TestCase
{
    use RefreshDatabase;

    private function laptop(array $overrides = []): array
    {
        return array_merge([
            'asset_tag' => 'MHD-0001',
            'name' => 'Dell Latitude 7450',
            'type' => 'laptop',
            'status' => 'assigned',
            'assigned_to' => 'Abd almouhimen Shamout',
        ], $overrides);
    }

    public function test_guest_gets_401(): void
    {
        $this->getJson('/api/assets')->assertUnauthorized();
        $this->postJson('/api/assets', $this->laptop())->assertUnauthorized();
    }

    public function test_user_can_create_asset(): void
    {
        $user = Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/assets', $this->laptop())
            ->assertCreated()
            ->assertJsonPath('data.asset_tag', 'MHD-0001')
            ->assertJsonPath('data.assigned_to', 'Abd almouhimen Shamout');

        $this->assertDatabaseHas('assets', ['asset_tag' => 'MHD-0001', 'user_id' => $user->id]);
    }

    public function test_empty_body_returns_422_with_field_errors(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/assets', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['asset_tag', 'name', 'type']);
    }

    public function test_duplicate_asset_tag_returns_422(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Asset::factory()->create(['asset_tag' => 'MHD-0001']);

        $this->postJson('/api/assets', $this->laptop())
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['asset_tag']);
    }

    public function test_bad_type_returns_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/assets', $this->laptop(['type' => 'toaster']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type']);
    }

    public function test_user_lists_only_own_assets(): void
    {
        $user = Sanctum::actingAs(User::factory()->create());
        Asset::factory()->count(2)->for($user)->create();
        Asset::factory()->count(3)->create();

        $this->getJson('/api/assets')->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_user_can_view_own_asset(): void
    {
        $user = Sanctum::actingAs(User::factory()->create());
        $asset = Asset::factory()->for($user)->create();

        $this->getJson("/api/assets/{$asset->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $asset->id)
            ->assertJsonMissingPath('data.user_id');
    }

    public function test_user_can_update_own_asset(): void
    {
        $user = Sanctum::actingAs(User::factory()->create());
        $asset = Asset::factory()->for($user)->create();

        $this->putJson("/api/assets/{$asset->id}", ['status' => 'repair'])
            ->assertOk()
            ->assertJsonPath('data.status', 'repair');
    }

    public function test_user_can_delete_own_asset(): void
    {
        $user = Sanctum::actingAs(User::factory()->create());
        $asset = Asset::factory()->for($user)->create();

        $this->deleteJson("/api/assets/{$asset->id}")->assertNoContent();
        $this->assertModelMissing($asset);
    }

    public function test_user_cannot_view_another_users_asset(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $asset = Asset::factory()->create();

        $this->getJson("/api/assets/{$asset->id}")->assertForbidden();
    }

    public function test_user_cannot_update_another_users_asset(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $asset = Asset::factory()->create(['status' => 'in_stock']);

        $this->putJson("/api/assets/{$asset->id}", ['status' => 'repair'])->assertForbidden();
        $this->assertSame('in_stock', $asset->fresh()->status);
    }

    public function test_user_cannot_delete_another_users_asset(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $asset = Asset::factory()->create();

        $this->deleteJson("/api/assets/{$asset->id}")->assertForbidden();
        $this->assertModelExists($asset);
    }
}
