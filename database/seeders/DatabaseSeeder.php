<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Sample data: one demo user and a few IT assets.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Abd almouhimen Shamout',
            'email' => 'abd@example.com',
            'password' => 'password',
        ]);

        $assets = [
            ['asset_tag' => 'MHD-0001', 'name' => 'Dell Latitude 7450', 'type' => 'laptop', 'status' => 'assigned', 'assigned_to' => 'Abd almouhimen Shamout'],
            ['asset_tag' => 'MHD-0002', 'name' => 'Dell UltraSharp U2724D', 'type' => 'monitor', 'status' => 'in_stock', 'assigned_to' => null],
            ['asset_tag' => 'MHD-0003', 'name' => 'iPhone 16', 'type' => 'phone', 'status' => 'repair', 'assigned_to' => 'Abd almouhimen Shamout'],
        ];

        foreach ($assets as $asset) {
            Asset::factory()->for($user)->create($asset);
        }
    }
}
