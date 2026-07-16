<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            UPDATE stock_movements
            SET
                stock_before = 0,
                quantity = (SELECT products.quantity FROM products WHERE products.id = stock_movements.product_id),
                stock_after = (SELECT products.quantity FROM products WHERE products.id = stock_movements.product_id)
            WHERE type = 'IN'
              AND (
                  SELECT COUNT(*)
                  FROM stock_movements AS movement_counts
                  WHERE movement_counts.product_id = stock_movements.product_id
              ) = 1
        ");
    }

    public function down(): void
    {
        // Data repair migration; cannot safely restore rounded integer values.
    }
};
