<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('textures')) {
            Schema::create('textures', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->boolean('status')->default(1);
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('products', 'texture_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('texture_id')->nullable()->after('category_id');
            });
        }

        if (Schema::hasColumn('products', 'texture')) {
            $textures = DB::table('products')
                ->whereNotNull('texture')
                ->where('texture', '<>', '')
                ->select('texture')
                ->distinct()
                ->pluck('texture');

            foreach ($textures as $textureName) {
                $textureId = DB::table('textures')->where('name', $textureName)->value('id');

                if (! $textureId) {
                    $textureId = DB::table('textures')->insertGetId([
                        'name' => $textureName,
                        'description' => null,
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('products')
                    ->where('texture', $textureName)
                    ->update(['texture_id' => $textureId]);
            }

            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('texture');
            });
        }
    }

    public function down(): void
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

        if (Schema::hasColumn('products', 'texture_id')) {
            DB::table('products')
                ->leftJoin('textures', 'textures.id', '=', 'products.texture_id')
                ->whereNotNull('products.texture_id')
                ->update(['products.texture' => DB::raw('textures.name')]);

            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('texture_id');
            });
        }

        Schema::dropIfExists('textures');
    }
};
