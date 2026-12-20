<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('moq')->default(5)->after('stock');
            $table->unsignedInteger('tier2_qty')->nullable()->after('moq');
            $table->unsignedBigInteger('tier2_price')->nullable()->after('tier2_qty');
            $table->unsignedInteger('tier3_qty')->nullable()->after('tier2_price');
            $table->unsignedBigInteger('tier3_price')->nullable()->after('tier3_qty');
            $table->string('size_range', 120)->nullable()->after('tier3_price');
            $table->string('colors', 180)->nullable()->after('size_range');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('shop_name', 150)->nullable()->after('customer_name');
            $table->unsignedInteger('total_quantity')->default(0)->after('total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shop_name', 'total_quantity']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'moq',
                'tier2_qty',
                'tier2_price',
                'tier3_qty',
                'tier3_price',
                'size_range',
                'colors',
            ]);
        });
    }
};
