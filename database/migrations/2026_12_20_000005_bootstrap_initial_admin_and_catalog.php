<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        self::bootstrapIfEmpty();
    }

    public static function bootstrapIfEmpty(?string $email = null, ?string $password = null): void
    {
        if (User::query()->where('is_admin', true)->doesntExist()) {
            $envEmail = getenv('ADMIN_EMAIL');
            $envPassword = getenv('ADMIN_PASSWORD');
            $adminEmail = trim((string) ($email ?? ($envEmail !== false ? $envEmail : ''))) ?: 'admin@minhouse.vn';
            $adminPassword = (string) ($password ?? ($envPassword !== false ? $envPassword : '')) ?: 'Admin@123';

            User::query()->updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => 'Quản trị xưởng sỉ Min House',
                    'password' => Hash::make($adminPassword),
                    'is_admin' => true,
                ],
            );
        }

        if (Setting::query()->doesntExist()) {
            Setting::setMany(Setting::defaults());
        }

        if (Category::query()->doesntExist() && Product::query()->doesntExist()) {
            (new DatabaseSeeder())->seedCatalog(seedSettings: false);
        }
    }

    public function down(): void
    {
        // Keep seeded production admin and catalog data intact on rollback.
    }
};
