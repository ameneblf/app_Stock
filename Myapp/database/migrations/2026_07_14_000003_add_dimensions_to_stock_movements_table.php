<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->decimal('out_length', 15, 2)->nullable()->after('quantity');
            $table->decimal('out_width', 15, 2)->nullable()->after('out_length');
            $table->decimal('piece_count', 15, 2)->nullable()->after('out_width');
        });

        DB::table('stock_movements')
            ->where('type', 'OUT')
            ->whereNull('piece_count')
            ->update(['piece_count' => DB::raw('quantity')]);
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropColumn(['out_length', 'out_width', 'piece_count']);
        });
    }
};
