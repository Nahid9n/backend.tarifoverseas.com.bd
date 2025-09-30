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
        Schema::create('about_details', function (Blueprint $table) {
            $table->id();
            $table->longText('about_us')->nullable();
            $table->tinyInteger('about_us_status')->default(1);
            $table->longText('mission')->nullable();
            $table->tinyInteger('mission_status')->default(1);
            $table->longText('vision')->nullable();
            $table->tinyInteger('vision_status')->default(1);
            $table->longText('goal')->nullable();
            $table->tinyInteger('goal_status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_details');
    }
};
