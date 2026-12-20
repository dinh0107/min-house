<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('wholesale_tiers')->nullable()->after('tier3_price');
        });

        // Backfill existing tier2/tier3 rows into the new flexible wholesale_tiers JSON list.
        DB::table('products')->orderBy('id')->chunkById(100, function ($rows): void {
            foreach ($rows as $row) {
                $tiers = [];
                if (! empty($row->tier2_qty) && ! empty($row->tier2_price)) {
                    $tiers[] = ['min_qty' => (int) $row->tier2_qty, 'price' => (int) $row->tier2_price];
                }
                if (! empty($row->tier3_qty) && ! empty($row->tier3_price)) {
                    $tiers[] = ['min_qty' => (int) $row->tier3_qty, 'price' => (int) $row->tier3_price];
                }
                if ($tiers !== []) {
                    DB::table('products')->where('id', $row->id)->update([
                        'wholesale_tiers' => json_encode($tiers),
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('wholesale_tiers');
        });
    }
};
