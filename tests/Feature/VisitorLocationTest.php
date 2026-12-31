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

    public function test_storefront_exposes_relative_visitor_location_endpoint(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('window.VISITOR_LOCATION_URL = "\/visitor-location";', false);
    }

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

        // Same IP should not create a duplicate row
        $this->postJson('/visitor-location', [
            'latitude' => 21.028511,
            'longitude' => 105.804817,
            'accuracy' => 15,
            'page_url' => '/san-pham/test',
        ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('skipped', true)
            ->assertJsonPath('id', $location->id);

        $this->assertSame(1, VisitorLocation::query()->count());

        // Different IP should be persisted normally
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->postJson('/visitor-location', [
                'latitude' => 21.028511,
                'longitude' => 105.804817,
                'accuracy' => 15,
                'page_url' => '/',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->assertSame(2, VisitorLocation::query()->count());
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
