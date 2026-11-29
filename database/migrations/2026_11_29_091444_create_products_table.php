<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description');
            $table->jsonb('features');
            $table->string('emoji', 16);
            $table->string('image_url', 500)->nullable();
            $table->unsignedSmallInteger('hue');
            $table->unsignedInteger('price_cents');
            $table->unsignedInteger('compare_at_cents')->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->integer('stock')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('released_at')->useCurrent();
            $table->timestamps();

            $table->index(['category_id', 'price_cents']);
            $table->index('is_featured');
        });

        DB::statement('ALTER TABLE products ADD CONSTRAINT products_price_positive CHECK (price_cents > 0)');
        DB::statement('ALTER TABLE products ADD CONSTRAINT products_stock_not_negative CHECK (stock >= 0)');
        DB::statement('ALTER TABLE products ADD CONSTRAINT products_rating_range CHECK (rating BETWEEN 0 AND 5)');
        DB::statement('ALTER TABLE products ADD CONSTRAINT products_compare_at_above_price CHECK (compare_at_cents IS NULL OR compare_at_cents > price_cents)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
