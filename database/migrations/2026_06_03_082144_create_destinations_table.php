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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('date')->nullable();
            $table->integer('duration_days')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            $table->string('region')->nullable();
            $table->longText('description')->nullable();
            $table->string('highlight_1')->nullable();
            $table->string('highlight_1_desc')->nullable();
            $table->string('highlight_1_img')->nullable();
            $table->string('highlight_2')->nullable();
            $table->string('highlight_2_desc')->nullable();
            $table->string('highlight_2_img')->nullable();
            $table->string('highlight_3')->nullable();
            $table->string('highlight_3_desc')->nullable();
            $table->string('highlight_3_img')->nullable();
            $table->decimal('price_standard', 8, 2)->nullable();
            $table->decimal('price_family',8,2)->nullable();
            $table->decimal('price_business',8,2)->nullable();
            $table->integer('standard_days')->nullable();
            $table->integer('family_days')->nullable();
            $table->integer('business_days')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
