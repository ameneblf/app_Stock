<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("
            UPDATE stock_movements sm
            INNER JOIN products p ON p.id = sm.product_id
            INNER JOIN (
                SELECT product_id, COUNT(*) AS movement_count
                FROM stock_movements
                GROUP BY product_id
            ) counts ON counts.product_id = sm.product_id
            SET
                sm.stock_before = 0,
                sm.quantity = p.quantity,
                sm.stock_after = p.quantity
            WHERE counts.movement_count = 1
              AND sm.type = 'IN'
        ");
    }

    public function down(): void
    {
        // Data repair migration; cannot safely restore rounded integer values.
    }
};
