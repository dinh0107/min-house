# Min House — Website Chuyên Bán Sỉ Thời Trang (Laravel + FilamentPHP + Zalo Trực Tiếp)

Website **catalogue chuyên bán sỉ (B2B — không bán lẻ, không giỏ hàng)** chốt đơn trực tiếp qua **Zalo**, lấy cảm hứng bố cục thời trang tối giản từ `rubies.vn`, xây dựng bằng **Laravel 13 + FilamentPHP v5 (`/admin`) + HTML / Bootstrap 5 / vanilla JS**.

## Tính năng chính

- **Chuyên bán sỉ — Chốt đơn trực tiếp qua Zalo**: Không có giỏ hàng/thanh toán online. Mọi nút liên hệ trên header, từng mẫu sản phẩm, trang chi tiết và nút Zalo nổi dẫn thẳng tới `https://zalo.me/{số}` (hoặc link Zalo OA / Nhóm sỉ tuỳ chỉnh trong CMS).
- **Tự động ước tính giá sỉ 3 bậc & copy mã mẫu**: Trên trang chi tiết 3 cột, khách sỉ bấm chọn bậc số lượng (`5–19` / `20–49` / `50+` cái), chọn size/ri & màu sắc để xem ngay đơn giá sỉ và tổng ước tính; khi bấm **Nhắn Zalo lấy sỉ mẫu này**, hệ thống tự copy sẵn mã mẫu + số lượng + màu/size để khách dán gửi nhanh vào Zalo.
- **Admin FilamentPHP v5 (`/admin`)** *(ẩn hoàn toàn khỏi giao diện khách)*: Quản lý **Sản phẩm sỉ** (MOQ, 3 bậc giá sỉ, dải size/ri, màu sắc, upload ảnh), **Danh mục sỉ**, và **Nội dung & Zalo Sỉ** (`ShopSettings` đổi số Zalo, link nhóm sỉ, banner lookbook, định mức sỉ).

## Chạy dự án

```bash
cd /Users/dinh0107/.gemini/antigravity/scratch/laravel-shop-cms
php artisan migrate:fresh --seed
php artisan serve
```

- **Website chuyên sỉ**: `http://127.0.0.1:8000`
- **Admin FilamentPHP** *(truy cập trực tiếp)*: `http://127.0.0.1:8000/admin` (`admin@minhouse.vn` / `Admin@123`)

## Kiểm thử tự động

```bash
php artisan test
```
