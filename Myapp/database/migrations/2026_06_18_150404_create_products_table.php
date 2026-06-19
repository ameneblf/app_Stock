<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('reference')->unique();

            $table->string('name');

            $table->string('color')->nullable();

            $table->decimal('thickness', 8, 2)->nullable();

            $table->decimal('length', 8, 2)->nullable();

            $table->decimal('width', 8, 2)->nullable();

            $table->integer('quantity')->default(0);

            $table->integer('minimum_quantity')->default(5);

            $table->string('location')->nullable();

            $table->string('image')->nullable();

            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
