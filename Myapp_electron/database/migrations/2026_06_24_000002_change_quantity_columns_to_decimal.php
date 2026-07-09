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

        DB::statement('ALTER TABLE stock_movements MODIFY quantity DECIMAL(15, 2) NOT NULL');
        DB::statement('ALTER TABLE stock_movements MODIFY stock_before DECIMAL(15, 2) NOT NULL');
        DB::statement('ALTER TABLE stock_movements MODIFY stock_after DECIMAL(15, 2) NOT NULL');
        DB::statement('ALTER TABLE products MODIFY minimum_quantity DECIMAL(8, 2) NOT NULL DEFAULT 5');
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('ALTER TABLE stock_movements MODIFY quantity INT NOT NULL');
        DB::statement('ALTER TABLE stock_movements MODIFY stock_before INT NOT NULL');
        DB::statement('ALTER TABLE stock_movements MODIFY stock_after INT NOT NULL');
        DB::statement('ALTER TABLE products MODIFY minimum_quantity INT NOT NULL DEFAULT 5');
    }
};
