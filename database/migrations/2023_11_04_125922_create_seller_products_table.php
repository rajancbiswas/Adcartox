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
        Schema::create('seller_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('code');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('subcategory_id');
            $table->integer('childcategory_id')->nullable();
            $table->integer('brand_id')->nullable();
            $table->integer('warehouse')->nullable();
            $table->integer('pickup_point_id')->nullable();
            $table->string('purchase_price')->nullable();
            $table->string('selling_price')->nullable();
            $table->string('discount_price')->nullable();
            $table->string('discount_percentage')->nullable();
            $table->string('size')->nullable();
            $table->string('color')->nullable();
            $table->string('tags')->nullable();
            $table->string('point_score')->nullable();
            $table->string('unit')->nullable();
            $table->string('stock_quantity')->nullable();
            $table->string('weight')->nullable();
            $table->string('sku')->nullable();
            $table->string('embed_video')->nullable();
            $table->text('description')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_image')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('hover')->nullable();
            $table->string('images')->nullable();
            $table->integer('cash_on_delivery')->nullable();
            $table->integer('features_sale')->nullable();
            $table->integer('flash_sale')->nullable();
            $table->integer('shop_sale')->nullable();
            $table->integer('today_sale')->nullable();
            $table->integer('trendy_sale')->nullable();
            $table->integer('slider_sale')->nullable();
            $table->integer('campaign_one')->nullable();
            $table->integer('campaign_two')->nullable();
            $table->integer('campaign_three')->nullable();
            $table->integer('campaign_four')->nullable();
            $table->integer('product_view')->nullable();
            $table->integer('status')->nullable();
            $table->string('shipping_day')->nullable();
            $table->string('shipping_charge')->nullable();
            $table->string('shipping_charge_two')->nullable();
            $table->string('tax')->nullable();
            $table->string('vat')->nullable();
            $table->unsignedBigInteger('seller_id');
            $table->timestamps();

            $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_products');
    }
};
