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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type', 16);
            $table->unsignedSmallInteger('value')->nullable();
            $table->unsignedInteger('min_subtotal_cents')->nullable();
            $table->string('label');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::statement("ALTER TABLE coupons ADD CONSTRAINT coupons_type_valid CHECK (type IN ('percent', 'shipping'))");
        DB::statement("ALTER TABLE coupons ADD CONSTRAINT coupons_percent_has_value CHECK (type <> 'percent' OR (value IS NOT NULL AND value BETWEEN 1 AND 100))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
