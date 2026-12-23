<?php

namespace Database\Factories;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Asset>
 */
class AssetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'asset_tag' => 'MHD-'.fake()->unique()->numerify('####'),
            'name' => fake()->randomElement(['Dell Latitude 7450', 'Lenovo ThinkPad T14', 'Dell UltraSharp U2724D', 'iPhone 16']),
            'type' => fake()->randomElement(Asset::TYPES),
            'status' => 'in_stock',
            'assigned_to' => null,
        ];
    }
}
