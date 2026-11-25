<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_listings', function (Blueprint $table) {
            $table->index(['listing_type', 'status', 'published_at'], 'car_listings_type_status_published_idx');
            $table->index(['listing_type', 'status', 'ends_at'], 'car_listings_type_status_ends_idx');
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->index(['maker_id', 'model_id', 'city_id'], 'cars_maker_model_city_idx');
            $table->index('price');
        });
    }

    public function down(): void
    {
        Schema::table('car_listings', function (Blueprint $table) {
            $table->dropIndex('car_listings_type_status_published_idx');
            $table->dropIndex('car_listings_type_status_ends_idx');
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->dropIndex('cars_maker_model_city_idx');
            $table->dropIndex('cars_price');
        });
    }
};