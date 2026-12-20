<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WholesaleCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_shows_wholesale_catalog_and_direct_zalo_links_without_cart_or_admin(): void
    {
        Setting::setMany([
            'site_name' => 'Min House',
            'zalo_phone' => '0901 234 567',
        ]);

        $cat = Category::query()->create(['name' => 'Đầm Thiết Kế', 'slug' => 'dam-thiet-ke']);
        Product::query()->create([
            'category_id' => $cat->id,
            'name' => 'Đầm Lụa Xếp Ly MH01',
            'slug' => 'dam-lua-xep-ly-mh01',
            'sku' => 'MH01',
            'price' => 295000,
            'stock' => 100,
            'moq' => 5,
            'tier2_qty' => 20,
            'tier2_price' => 265000,
            'tier3_qty' => 50,
            'tier3_price' => 235000,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Min House')
            ->assertSee('Đầm Lụa Xếp Ly MH01')
            ->assertSee('https://zalo.me/0901234567')
            ->assertSee('Nhắn Zalo lấy sỉ')
            ->assertDontSee('/gio-hang')
            ->assertDontSee('/cart')
            ->assertDontSee('/admin')
            ->assertDontSee('Kho xưởng &amp; Liên hệ', false);

        $this->get('/san-pham/dam-lua-xep-ly-mh01')
            ->assertOk()
            ->assertSee('MH01')
            ->assertSee('295.000₫')
            ->assertSee('265.000₫')
            ->assertSee('235.000₫')
            ->assertSee('https://zalo.me/0901234567')
            ->assertSee('Nhắn Zalo lấy sỉ mẫu này');

        // Cart page no longer exists
        $this->get('/gio-hang')->assertNotFound();
    }

    public function test_custom_zalo_group_or_oa_url_overrides_phone_link(): void
    {
        Setting::setMany([
            'zalo_phone' => '0901 234 567',
            'zalo_url' => 'https://zalo.me/g/minhouse-si',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('https://zalo.me/g/minhouse-si');
    }

    public function test_product_tiered_wholesale_pricing_math(): void
    {
        $product = Product::query()->create([
            'name' => 'Set Vest Sỉ',
            'slug' => 'set-vest-si',
            'sku' => 'MH-VEST-1',
            'price' => 390000,
            'stock' => 100,
            'moq' => 5,
            'tier2_qty' => 20,
            'tier2_price' => 355000,
            'tier3_qty' => 50,
            'tier3_price' => 320000,
            'is_active' => true,
        ]);

        $this->assertSame(390000, $product->unitPriceForQuantity(5));
        $this->assertSame(355000, $product->unitPriceForQuantity(20));
        $this->assertSame(320000, $product->unitPriceForQuantity(50));
    }

    public function test_media_url_resolves_bundled_external_and_configured_media_disk_paths(): void
    {
        $this->assertSame('https://cdn.example.com/a.jpg', Product::mediaUrl('https://cdn.example.com/a.jpg'));
        $this->assertStringEndsWith('/images/fashion/hero-lookbook.jpg', Product::mediaUrl('images/fashion/hero-lookbook.jpg'));

        config()->set('filesystems.media_disk', 'public');
        // Bundled repo images stay local even when media_disk switches away from public_root.
        $this->assertStringEndsWith('/images/fashion/hero-lookbook.jpg', Product::mediaUrl('images/fashion/hero-lookbook.jpg'));
        $this->assertStringEndsWith('/storage/uploads/products/test.jpg', Product::mediaUrl('uploads/products/test.jpg'));
    }
}
