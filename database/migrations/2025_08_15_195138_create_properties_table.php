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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('full_title');
            $table->unsignedInteger('bedrooms')->nullable()->default(0);
            $table->unsignedInteger('bathrooms')->nullable()->default(0);
            $table->unsignedInteger('suite')->nullable()->default(0);
            $table->unsignedInteger('parking_spaces')->nullable()->default(0);
            $table->decimal('price', 14, 2)->nullable();
            $table->decimal('condo_fee', 14, 2)->nullable();
            $table->decimal('iptu', 14, 2)->nullable();
            $table->decimal('area_total', 10, 2)->nullable();
            $table->decimal('area_usable', 10, 2)->nullable();
            $table->string('address')->nullable();
            $table->string('city');
            $table->string('state', 2);
            $table->string('zip')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['draft','active','paused','sold','rented'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
