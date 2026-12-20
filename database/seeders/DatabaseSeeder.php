<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@minhouse.vn'],
            [
                'name' => 'Quản trị xưởng sỉ Min House',
                'password' => Hash::make('Admin@123'),
                'is_admin' => true,
            ],
        );

        // Keep previous seeded admin emails working so existing sessions stay valid.
        User::query()->updateOrCreate(
            ['email' => 'admin@solene.vn'],
            [
                'name' => 'Quản trị viên Min House',
                'password' => Hash::make('Admin@123'),
                'is_admin' => true,
            ],
        );

        $this->seedCatalog();
    }

    public function seedCatalog(bool $seedSettings = true): void
    {
        if ($seedSettings) {
            Setting::setMany(Setting::defaults());
        }

        $categoriesData = [
            ['name' => 'Đầm Thiết Kế', 'slug' => 'dam-thiet-ke', 'description' => 'Đầm dài, đầm midi dự tiệc & công sở giá sỉ.', 'sort_order' => 1],
            ['name' => 'Áo Kiểu Nữ', 'slug' => 'ao-kieu-nu', 'description' => 'Áo lụa, áo cổ yếm, sơ mi tơ form chuẩn xưởng.', 'sort_order' => 2],
            ['name' => 'Set Bộ Cao Cấp', 'slug' => 'set-bo-cao-cap', 'description' => 'Set vest ghi lê, set tweed may lót 2 lớp.', 'sort_order' => 3],
            ['name' => 'Blazer & Khoác', 'slug' => 'blazer-khoac', 'description' => 'Blazer dựng phom, cardigan len dệt mịn.', 'sort_order' => 4],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $categories[$item['slug']] = Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }

        $products = [
            [
                'category' => 'dam-thiet-ke',
                'name' => 'Đầm Dài Lụa Xếp Ly Min House MH26DD01',
                'slug' => 'dam-dai-lua-xep-ly-min-house',
                'sku' => 'MH26DD01',
                'price' => 295000,
                'compare_price' => 650000,
                'stock' => 240,
                'moq' => 5,
                'tier2_qty' => 20,
                'tier2_price' => 265000,
                'tier3_qty' => 50,
                'tier3_price' => 235000,
                'size_range' => 'S / M / L / XL',
                'colors' => 'Kem ngà, Đỏ đô, Đen',
                'image' => 'images/fashion/dam-dai-lua.jpg',
                'short_description' => 'Lụa satin Nhật có lót habutai, chiết eo tôn dáng. Lấy sỉ tối thiểu 5 cái/mẫu.',
                'description' => "Chất liệu lụa satin cao cấp ít nhăn, đường may vắt sổ cuốn biên tiêu chuẩn hàng shop thiết kế.\n\nQuy cách đóng sỉ: Chọn trộn màu hoặc lấy nguyên ri 4 size S-M-L-XL. Hỗ trợ đổi hàng lỗi đường may trong 7 ngày.",
                'is_featured' => true,
            ],
            [
                'category' => 'dam-thiet-ke',
                'name' => 'Đầm Midi Cổ Vuông Linen Phối Nút SL26DD02',
                'slug' => 'dam-midi-co-vuong-linen-phoi-nut',
                'sku' => 'SL26DD02',
                'price' => 260000,
                'compare_price' => 580000,
                'stock' => 180,
                'moq' => 5,
                'tier2_qty' => 20,
                'tier2_price' => 235000,
                'tier3_qty' => 50,
                'tier3_price' => 210000,
                'size_range' => 'S / M / L',
                'colors' => 'Be cát, Nâu tây, Trắng kem',
                'image' => 'images/fashion/dam-midi-linen.jpg',
                'short_description' => 'Linen tưng cao cấp đã xử lý co rút, nút bọc thủ công. Chuyên sỉ cho shop thiết kế.',
                'description' => "Phom chữ A che khuyết điểm, túi sườn sâu tiện dụng. Phù hợp các shop thời trang công sở và dạo phố phân khúc trung-cao cấp.\n\nĐơn đại lý từ 50 cái hỗ trợ gắn mác dệt riêng của shop.",
                'is_featured' => true,
            ],
            [
                'category' => 'ao-kieu-nu',
                'name' => 'Áo Kiểu Cổ Yếm Xếp Tầng Venda SL26AK03',
                'slug' => 'ao-kieu-co-yem-xep-tang-venda',
                'sku' => 'SL26AK03',
                'price' => 185000,
                'compare_price' => 420000,
                'stock' => 320,
                'moq' => 5,
                'tier2_qty' => 20,
                'tier2_price' => 165000,
                'tier3_qty' => 50,
                'tier3_price' => 148000,
                'size_range' => 'S / M / L',
                'colors' => 'Kem sữa, Đen tuyền, Hồng phấn',
                'image' => 'images/fashion/ao-kieu-co-yem.jpg',
                'short_description' => 'Voan tơ 2 lớp rủ mềm, cổ yếm gài nút ngọc sau gáy. Mẫu best-seller tại xưởng.',
                'description' => "Dễ phối quần ống suông hoặc chân váy bút chì. Sản xuất liên tục tại xưởng, sẵn hàng giao chành ngay trong ngày.",
                'is_featured' => true,
            ],
            [
                'category' => 'ao-kieu-nu',
                'name' => 'Áo Sơ Mi Tơ Organza Tay Phồng SL26AK04',
                'slug' => 'ao-so-mi-to-organza-tay-phong',
                'sku' => 'SL26AK04',
                'price' => 175000,
                'compare_price' => 390000,
                'stock' => 400,
                'moq' => 10,
                'tier2_qty' => 30,
                'tier2_price' => 155000,
                'tier3_qty' => 60,
                'tier3_price' => 138000,
                'size_range' => 'S / M / L / XL',
                'colors' => 'Trắng ngà, Xanh pastel, Kem',
                'image' => 'images/fashion/ao-so-mi-to.jpg',
                'short_description' => 'Tơ organza đứng phom tay bồng, kèm áo hai dây lót cùng tông. Tối thiểu 10 cái.',
                'description' => "Dòng sản phẩm quay vòng nhanh, biên lợi nhuận bán lẻ cao cho các shop online và livestream.",
                'is_featured' => false,
            ],
            [
                'category' => 'set-bo-cao-cap',
                'name' => 'Set Vest Ghi Lê & Quần Ống Suông SL26SB05',
                'slug' => 'set-vest-ghi-le-quan-ong-suong',
                'sku' => 'SL26SB05',
                'price' => 390000,
                'compare_price' => 890000,
                'stock' => 150,
                'moq' => 5,
                'tier2_qty' => 20,
                'tier2_price' => 355000,
                'tier3_qty' => 50,
                'tier3_price' => 320000,
                'size_range' => 'S / M / L / XL',
                'colors' => 'Kem bơ, Đen, Xám khói',
                'image' => 'images/fashion/set-vest-ghile.jpg',
                'short_description' => 'Vải tuyết mưa Hàn dựng keo cổ vest chuẩn, quần cạp cao xếp ly đôi.',
                'description' => "Set 2 món đồng bộ gồm áo ghi lê lót lụa và quần suông dài tôn dáng. Đóng túi zip mờ từng bộ sẵn sàng lên kệ shop.",
                'is_featured' => true,
            ],
            [
                'category' => 'set-bo-cao-cap',
                'name' => 'Set Áo Tweed Cổ Tròn & Chân Váy A SL26SB06',
                'slug' => 'set-ao-tweed-co-tron-chan-vay-a',
                'sku' => 'SL26SB06',
                'price' => 420000,
                'compare_price' => 950000,
                'stock' => 120,
                'moq' => 5,
                'tier2_qty' => 20,
                'tier2_price' => 385000,
                'tier3_qty' => 50,
                'tier3_price' => 350000,
                'size_range' => 'S / M / L',
                'colors' => 'Trắng kem viền đen, Đỏ rượu vang',
                'image' => 'images/fashion/set-tweed-chan-vay.jpg',
                'short_description' => 'Dạ tweed dệt sợi kim tuyến nhẹ, lót lụa toàn thân, cúc kim loại mạ vàng.',
                'description' => "Mẫu chủ lực mùa lễ hội & cuối năm. Đường viền bện tay tinh tế, form chân váy chữ A dễ bán cho nhiều dáng người.",
                'is_featured' => false,
            ],
            [
                'category' => 'blazer-khoac',
                'name' => 'Áo Khoác Blazer Dáng Suông 2 Hàng Cúc SL26BL07',
                'slug' => 'ao-khoac-blazer-dang-suong-2-hang-cuc',
                'sku' => 'SL26BL07',
                'price' => 360000,
                'compare_price' => 820000,
                'stock' => 210,
                'moq' => 5,
                'tier2_qty' => 20,
                'tier2_price' => 325000,
                'tier3_qty' => 50,
                'tier3_price' => 295000,
                'size_range' => 'S / M / L / XL',
                'colors' => 'Đỏ đô, Đen, Kem cát',
                'image' => 'images/fashion/ao-khoac-blazer.jpg',
                'short_description' => 'Vải chéo Ý đứng phom cầu vai mềm, lót lụa 100%, túi nắp thật 2 bên.',
                'description' => "Blazer thiết kế chuẩn xưởng may gia công xuất dư, không xù lông. Nhận đơn đặt may thêm màu theo bảng vải từ 50 sản phẩm.",
                'is_featured' => false,
            ],
            [
                'category' => 'blazer-khoac',
                'name' => 'Áo Cardigan Len Mỏng Phối Viền Đen SL26BL08',
                'slug' => 'ao-cardigan-len-mong-phoi-vien-den',
                'sku' => 'SL26BL08',
                'price' => 210000,
                'compare_price' => 480000,
                'stock' => 280,
                'moq' => 10,
                'tier2_qty' => 30,
                'tier2_price' => 188000,
                'tier3_qty' => 60,
                'tier3_price' => 168000,
                'size_range' => 'Freesize',
                'colors' => 'Kem viền đen, Đen viền kem, Đỏ đô',
                'image' => 'images/fashion/ao-cardigan-len.jpg',
                'short_description' => 'Len viscose dệt kim mịn mát, không bai nhão. Lấy sỉ tối thiểu 10 cái.',
                'description' => "Dòng knitwear cơ bản bán chạy quanh năm, đóng kiện gọn nhẹ thuận tiện gửi chành xe đi tỉnh.",
                'is_featured' => false,
            ],
        ];

        foreach ($products as $item) {
            $categorySlug = $item['category'];
            unset($item['category']);

            $tiers = [];
            if (! empty($item['tier2_qty']) && ! empty($item['tier2_price'])) {
                $tiers[] = ['min_qty' => $item['tier2_qty'], 'price' => $item['tier2_price']];
            }
            if (! empty($item['tier3_qty']) && ! empty($item['tier3_price'])) {
                $tiers[] = ['min_qty' => $item['tier3_qty'], 'price' => $item['tier3_price']];
            }

            Product::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'category_id' => $categories[$categorySlug]->id,
                    'wholesale_tiers' => $tiers,
                    'is_active' => true,
                ]),
            );
        }
    }
}
