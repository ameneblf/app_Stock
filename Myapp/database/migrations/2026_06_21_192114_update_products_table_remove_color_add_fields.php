<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('color');

            $table->string('block_number')->nullable()->after('reference');
            $table->decimal('length', 8, 2)->nullable()->after('quantity');
            $table->decimal('width', 8, 2)->nullable()->after('length');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('color')->nullable();
            $table->dropColumn(['block_number', 'length', 'width']);
        });
    }
};