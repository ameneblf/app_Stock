<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('stock_movements')
            ->where('type', 'IN')
            ->whereNull('piece_count')
            ->update(['piece_count' => DB::raw('quantity')]);
    }

    public function down(): void
    {
        DB::table('stock_movements')
            ->where('type', 'IN')
            ->update(['piece_count' => null]);
    }
};
