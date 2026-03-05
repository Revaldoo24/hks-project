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
        Schema::table('products', function (Blueprint $table) {
            $table->string('category')->nullable()->after('slug')->index();
            $table->string('price_label')->nullable()->after('description');
            $table->string('warranty_info')->nullable()->after('price_label');
            $table->json('feature_highlights')->nullable()->after('warranty_info');
            $table->json('technical_specs')->nullable()->after('feature_highlights');
            $table->json('gallery_images')->nullable()->after('technical_specs');
            $table->boolean('is_featured')->default(false)->after('gallery_images')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'price_label',
                'warranty_info',
                'feature_highlights',
                'technical_specs',
                'gallery_images',
                'is_featured',
            ]);
        });
    }
};
