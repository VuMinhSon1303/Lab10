<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_category_product', function (Blueprint $table) {
            $table->id('category_id');
            $table->string('category_product_name');
            $table->string('slug_category_product')->unique();
            $table->text('category_product_desc')->nullable();
            $table->string('category_product_keywords')->nullable();
            $table->boolean('category_product_status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_category_product');
    }
};
