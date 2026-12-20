# Min House — Website Chuyên Bán Sỉ Thời Trang (Laravel + FilamentPHP + Zalo Trực Tiếp)

Website **catalogue chuyên bán sỉ (B2B — không bán lẻ, không giỏ hàng)** chốt đơn trực tiếp qua **Zalo**, xây dựng bằng **Laravel 13 + FilamentPHP v5 (`/admin`) + HTML / Bootstrap 5 / vanilla JS**.

## Tính năng chính

- **Chuyên bán sỉ — Chốt đơn trực tiếp qua Zalo**: Mọi nút liên hệ trên header, thẻ sản phẩm, trang chi tiết và nút nổi Hotline / Zalo dẫn thẳng tới `https://zalo.me/{số}` (hoặc link Zalo OA / Nhóm sỉ tuỳ chỉnh trong CMS).
- **Ước tính giá sỉ theo bậc số lượng & copy mã mẫu**: Trên trang chi tiết 3 cột, khách sỉ chọn bậc số lượng và size để xem ngay đơn giá sỉ cùng tổng ước tính; khi bấm **Nhắn Zalo lấy sỉ mẫu này**, hệ thống tự copy sẵn mã SKU + số lượng + size để dán nhanh vào Zalo.
- **Admin FilamentPHP v5 (`/admin`)** *(ẩn hoàn toàn khỏi giao diện khách)*: Quản lý **Sản phẩm sỉ** (giá sỉ cơ bản, MOQ, repeater bậc chiết khấu + nút tự tính nhanh, size, upload ảnh), **Danh mục sỉ**, **Vị trí khách truy cập** (lưu tọa độ GPS & link Google Maps), và **Nội dung Website & Zalo** (`ShopSettings` 5 tab chỉnh 100% nội dung web).

## Chạy dự án local

```bash
cd /Users/dinh0107/min-house
php artisan migrate:fresh --seed
php artisan serve
```

- **Website chuyên sỉ**: `http://127.0.0.1:8000`
- **Admin FilamentPHP** *(truy cập trực tiếp)*: `http://127.0.0.1:8000/admin` (`admin@minhouse.vn` / `Admin@123`)

## Deploy lên Wasmer Edge

Dự án đã có sẵn `wasmer.toml`, `app.yaml`, `server.php` và `.wasmerignore` để chạy PHP 8.3 WASI trên Wasmer Edge.

### 1. Cài Wasmer CLI và đăng nhập

```bash
curl https://get.wasmer.io -sSfL | sh
wasmer login
```

### 2. Cập nhật chủ sở hữu trong `app.yaml`

Mở `app.yaml` và thay `<your-wasmer-username>` bằng username tài khoản Wasmer của bạn.

### 3. Cài dependency production & publish assets Filament trước khi đóng gói

```bash
composer install --no-dev --optimize-autoloader
php artisan filament:optimize
```

*(Nếu chạy thử local bằng Wasmer WASI trước khi deploy: `wasmer run .` rồi mở `http://localhost:8080`.)*

### 4. Deploy và cấu hình biến môi trường (Secrets)

```bash
wasmer deploy
```

Sau khi tạo app trên Wasmer Edge, khai báo các biến nhạy cảm bằng `wasmer app secrets create` hoặc trên **Wasmer Dashboard → App → Settings → Secrets**:

- **Bắt buộc**: `APP_KEY` (tạo bằng `php artisan key:generate --show`), `APP_URL=https://<tên-app>.wasmer.app`
- **Database ngoài (bắt buộc để lưu dữ liệu bền vững trên Edge — không dùng SQLite local)**: `DB_CONNECTION=mysql` (hoặc `pgsql`), `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, sau đó chạy `php artisan migrate --force --seed` vào DB ngoài.
- **Lưu ảnh upload bền vững (tuỳ chọn — Cloudflare R2 / AWS S3)**: Cài thêm `composer require league/flysystem-aws-s3-v3`, đổi `MEDIA_DISK: "s3"` trong `app.yaml` và thêm secrets `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_URL`, `AWS_ENDPOINT`.

## Kiểm thử tự động

```bash
php artisan test
```
