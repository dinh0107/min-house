<?php

namespace Tests\Feature;

use App\Filament\Pages\ShopSettings;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::query()->create([
            'name' => 'Admin Min House',
            'email' => 'admin@minhouse.vn',
            'password' => Hash::make('Admin@123'),
            'is_admin' => true,
        ]);
    }

    public function test_guest_is_redirected_and_non_admin_is_forbidden_from_filament_panel(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $regularUser = User::query()->create([
            'name' => 'Khách',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        $this->actingAs($regularUser)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_manage_categories_products_and_zalo_settings_in_filament(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $this->get('/admin')->assertOk()->assertSee('Min House CMS');
        $this->get('/admin/categories')->assertOk();
        $this->get('/admin/products')->assertOk();
        $this->get('/admin/shop-settings')->assertOk();

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => 'Váy Dự Tiệc',
                'slug' => 'vay-du-tiec',
                'sort_order' => 1,
                'description' => 'Đầm sỉ dự tiệc cao cấp',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $category = Category::query()->where('slug', 'vay-du-tiec')->firstOrFail();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'category_id' => $category->id,
                'name' => 'Đầm Ren Cổ Tim MH99',
                'slug' => 'dam-ren-co-tim-mh99',
                'sku' => 'MH99',
                'price' => '310.000',
                'stock' => 150,
                'moq' => 5,
                'wholesale_tiers' => [
                    ['min_qty' => 20, 'price' => '280.000'],
                    ['min_qty' => 50, 'price' => '250.000'],
                ],
                'size_range' => 'S / M / L',
                'short_description' => 'Ren thêu cao cấp lót lụa',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $product = Product::query()->where('sku', 'MH99')->firstOrFail();
        $this->assertSame(5, $product->moq);
        $this->assertSame(310000, $product->price);
        $this->assertSame(280000, $product->unitPriceForQuantity(20));
        $this->assertSame(250000, $product->unitPriceForQuantity(50));

        // Also allow creating a simple 1-price wholesale product with zero extra tiers
        Livewire::test(CreateProduct::class)
            ->fillForm([
                'category_id' => $category->id,
                'name' => 'Áo Sỉ 1 Mức Giá MH100',
                'slug' => 'ao-si-1-muc-gia-mh100',
                'sku' => 'MH100',
                'price' => '190.000',
                'stock' => 80,
                'moq' => 5,
                'wholesale_tiers' => [],
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $singleTier = Product::query()->where('sku', 'MH100')->firstOrFail();
        $this->assertCount(1, $singleTier->pricingTiers());
        $this->assertSame(190000, $singleTier->unitPriceForQuantity(50));

        Livewire::test(ShopSettings::class)
            ->fillForm([
                'site_name' => 'Min House',
                'brand_badge' => 'Xưởng Sỉ',
                'announce_text' => 'Thông báo đỉnh trang mới từ CMS',
                'zalo_phone' => '0988 111 222',
                'zalo_url' => '',
                'min_order_qty' => 15,
                'min_order_amount' => 3000000,
                'hero_title' => 'Tiêu đề Hero mới từ CMS',
                'hero_metrics' => [
                    ['title' => 'Từ 3 cái', 'subtitle' => 'Lấy sỉ dễ'],
                ],
                'manifesto_title' => 'ZALO WHOLESALE UPDATED',
                'b2b_heading' => 'Quy trình 2 bước siêu gọn',
                'b2b_steps' => [
                    ['num' => '01', 'title' => 'Chọn mẫu', 'desc' => 'Xem bảng mẫu sỉ'],
                ],
                'size_chart' => [
                    ['size' => 'XXL', 'weight' => '69 – 75', 'bust' => '98 – 102', 'waist' => '80 – 84', 'hip' => '102 – 106'],
                ],
                'footer_copyright' => '© 2026 Min House Custom Copyright',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        Setting::clearCache();
        $this->get('/')
            ->assertOk()
            ->assertSee('Thông báo đỉnh trang mới từ CMS')
            ->assertSee('Tiêu đề Hero mới từ CMS')
            ->assertSee('Từ 3 cái')
            ->assertSee('Quy trình 2 bước siêu gọn')
            ->assertSee('© 2026 Min House Custom Copyright')
            ->assertSee('https://zalo.me/0988111222')
            ->assertSee('Đầm Ren Cổ Tim MH99');

        $this->get('/san-pham/dam-ren-co-tim-mh99')
            ->assertOk()
            ->assertSee('XXL')
            ->assertSee('69 – 75');
    }

    public function test_bootstrap_migration_creates_initial_admin_and_catalog_only_when_empty(): void
    {
        $migration = require database_path('migrations/2026_12_20_000005_bootstrap_initial_admin_and_catalog.php');

        $migration::bootstrapIfEmpty();

        $admin = User::query()->where('email', 'admin@minhouse.vn')->firstOrFail();
        $this->assertTrue((bool) $admin->is_admin);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));
        $this->assertGreaterThan(0, Category::query()->count());
        $this->assertGreaterThan(0, Product::query()->count());
        $this->assertSame('Min House', Setting::getValue('site_name'));

        // Running again must not reset admin password or overwrite customized settings/catalog.
        $admin->update(['password' => Hash::make('CustomPass#999')]);
        Setting::setMany(['site_name' => 'Min House Custom']);
        $countBefore = Product::query()->count();

        $migration::bootstrapIfEmpty('other@minhouse.vn', 'OtherPass');

        $this->assertSame(1, User::query()->where('is_admin', true)->count());
        $this->assertTrue(Hash::check('CustomPass#999', $admin->fresh()->password));
        $this->assertSame('Min House Custom', Setting::getValue('site_name'));
        $this->assertSame($countBefore, Product::query()->count());
    }
}
