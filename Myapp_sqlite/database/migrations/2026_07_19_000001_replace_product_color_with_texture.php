<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (! Schema::hasColumn('products', 'texture')) {
            Schema::table('products', function (Blueprint $table) use ($driver) {
                $column = $table->string('texture')->nullable();

                if ($driver !== 'sqlite') {
                    $column->after('description');
                }
            });
        }

        if (Schema::hasColumn('products', 'color')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('color');
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if (! Schema::hasColumn('products', 'color')) {
            Schema::table('products', function (Blueprint $table) use ($driver) {
                $column = $table->string('color')->nullable();

                if ($driver !== 'sqlite') {
                    $column->after('description');
                }
            });
        }

        if (Schema::hasColumn('products', 'texture')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('texture');
            });
        }
    }
};
