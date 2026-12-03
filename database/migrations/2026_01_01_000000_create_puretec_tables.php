<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->string('id', 25)->primary();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->boolean('isRead')->default(false);
            $table->dateTime('createdAt')->useCurrent();
        });

        Schema::create('customer_feedbacks', function (Blueprint $table) {
            $table->string('id', 25)->primary();
            $table->string('customerName');
            $table->text('feedback');
            $table->integer('rating')->default(5);
            $table->string('company')->nullable();
            $table->text('imageUrl')->nullable();
            $table->string('driveFileId')->nullable();
            $table->dateTime('createdAt')->useCurrent();
            $table->dateTime('updatedAt')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('free_services', function (Blueprint $table) {
            $table->string('id', 25)->primary();
            $table->string('title');
            $table->text('description');
            $table->string('icon', 10)->default('⚡');
            $table->text('imageUrl')->nullable();
            $table->string('driveFileId')->nullable();
            $table->dateTime('createdAt')->useCurrent();
            $table->dateTime('updatedAt')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('free_service_images', function (Blueprint $table) {
            $table->string('id', 25)->primary();
            $table->string('freeServiceId', 25);
            $table->text('imageUrl');
            $table->dateTime('createdAt')->useCurrent();

            $table->index('freeServiceId', 'idx_free_service_images_serviceId');
            $table->foreign('freeServiceId', 'fk_free_service_images_service')
                ->references('id')->on('free_services')->onDelete('cascade');
        });

        Schema::create('free_service_reviews', function (Blueprint $table) {
            $table->string('id', 25)->primary();
            $table->string('freeServiceId', 25);
            $table->string('customerName');
            $table->integer('rating')->default(5);
            $table->text('comment');
            $table->dateTime('createdAt')->useCurrent();

            $table->index('freeServiceId', 'idx_free_service_reviews_serviceId');
            $table->foreign('freeServiceId', 'fk_free_service_reviews_service')
                ->references('id')->on('free_services')->onDelete('cascade');
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->string('id', 25)->primary();
            $table->string('name');
            $table->text('imageUrl');
            $table->dateTime('createdAt')->useCurrent();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->string('id', 25)->primary();
            $table->string('name');
            $table->text('description');
            $table->string('category', 100)->default('General');
            $table->string('price', 100)->nullable();
            $table->text('imageUrl')->nullable();
            $table->string('driveFileId')->nullable();
            $table->dateTime('createdAt')->useCurrent();
            $table->dateTime('updatedAt')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->string('id', 25)->primary();
            $table->string('productId', 25);
            $table->text('imageUrl');
            $table->dateTime('createdAt')->useCurrent();

            $table->index('productId', 'idx_product_images_productId');
            $table->foreign('productId', 'fk_product_images_product')
                ->references('id')->on('products')->onDelete('cascade');
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->string('id', 25)->primary();
            $table->string('productId', 25);
            $table->string('customerName');
            $table->integer('rating')->default(5);
            $table->text('comment');
            $table->dateTime('createdAt')->useCurrent();

            $table->index('productId', 'idx_reviews_productId');
            $table->foreign('productId', 'fk_reviews_product')
                ->references('id')->on('products')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('free_service_reviews');
        Schema::dropIfExists('free_service_images');
        Schema::dropIfExists('free_services');
        Schema::dropIfExists('customer_feedbacks');
        Schema::dropIfExists('contact_messages');
    }
};
