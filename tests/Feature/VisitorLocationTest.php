<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VisitorLocation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VisitorLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_location_endpoint_validates_and_persists_coordinates(): void
    {
        $this->postJson('/visitor-location', [
            'latitude' => 999,
            'longitude' => 106.7,
        ])->assertUnprocessable();

        $this->postJson('/visitor-location', [
            'latitude' => 10.776889,
            'longitude' => 106.700806,
            'accuracy' => 35,
            'page_url' => '/',
        ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('latitude', 10.776889)
            ->assertJsonPath('longitude', 106.700806);

        $location = VisitorLocation::query()->first();
        $this->assertNotNull($location);
        $this->assertSame(35, $location->accuracy);
        $this->assertSame('https://www.google.com/maps?q=10.776889,106.700806', $location->mapsUrl());
    }

    public function test_admin_can_view_visitor_locations_in_filament(): void
    {
        VisitorLocation::query()->create([
            'ip_address' => '127.0.0.1',
            'latitude' => 10.776889,
            'longitude' => 106.700806,
            'accuracy' => 25,
            'address' => 'Quận 1, TP. Hồ Chí Minh',
            'page_url' => '/',
        ]);

        $admin = User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@minhouse.vn',
            'password' => Hash::make('Admin@123'),
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin/visitor-locations')
            ->assertOk()
            ->assertSee('Quận 1, TP. Hồ Chí Minh')
            ->assertSee('10.77689, 106.70081');
    }
}
