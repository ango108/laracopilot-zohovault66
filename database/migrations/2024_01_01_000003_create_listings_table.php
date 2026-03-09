<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->decimal('price', 15, 2);
            $table->string('location');
            $table->string('district')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'approved', 'rejected', 'sold', 'inactive'])->default('pending');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_negotiable')->default(true);
            $table->boolean('bidding_enabled')->default(false);
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->decimal('area_sq_ft', 10, 2)->nullable();
            $table->string('floor')->nullable();
            $table->string('facing')->nullable();
            $table->string('road_access')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_phone')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('views_count')->default(0);
            $table->timestamps();
            $table->fullText(['title', 'description', 'location']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('listings');
    }
};