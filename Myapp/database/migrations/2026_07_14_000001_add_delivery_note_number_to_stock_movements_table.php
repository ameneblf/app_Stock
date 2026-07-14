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
            if (!Schema::hasColumn('stock_movements', 'delivery_note_number')) {
                $table->string('delivery_note_number')->nullable()->after('bon_number');
            }
        });

        DB::table('stock_movements')
            ->where('type', 'OUT')
            ->whereNull('delivery_note_number')
            ->update(['delivery_note_number' => DB::raw('bon_number')]);
    }

    public function down(): void
    {
        DB::table('stock_movements')
            ->where('type', 'OUT')
            ->whereNull('bon_number')
            ->update(['bon_number' => DB::raw('delivery_note_number')]);

        Schema::table('stock_movements', function (Blueprint $table) {
            if (Schema::hasColumn('stock_movements', 'delivery_note_number')) {
                $table->dropColumn('delivery_note_number');
            }
        });
    }
};
