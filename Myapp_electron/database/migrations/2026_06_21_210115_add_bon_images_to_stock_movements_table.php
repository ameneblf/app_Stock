<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->string('image_bon_entree')->nullable()->after('bon_number');
            $table->string('image_bon_sortie')->nullable()->after('image_bon_entree');
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropColumn(['image_bon_entree', 'image_bon_sortie']);
        });
    }
};
