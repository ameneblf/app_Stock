<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->string('block_number')->nullable()->after('bon_number');
            $table->date('date_entre_stock')->nullable()->after('image_bon_sortie');
            $table->date('date_sortee_stock')->nullable()->after('date_entre_stock');
            $table->decimal('price_total', 15, 2)->nullable()->after('date_sortee_stock');
            $table->decimal('price_paid', 15, 2)->nullable()->after('price_total');
            $table->decimal('price_rest', 15, 2)->nullable()->after('price_paid');
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropColumn([
                'block_number',
                'date_entre_stock',
                'date_sortee_stock',
                'price_total',
                'price_paid',
                'price_rest',
            ]);
        });
    }
};
