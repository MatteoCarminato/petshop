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
       Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->nullable();
            $table->string('weight', 50)->nullable();
            $table->string('size', 50)->nullable();
            $table->string('gender', 2)->nullable();
            $table->string('notes', 200)->nullable();
            $table->string('status', 1)->nullable()->default('A');
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->foreignId('breed_id')->nullable()->constrained('breeds')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
