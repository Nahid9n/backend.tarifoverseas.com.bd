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
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->text('image')->nullable();
            $table->integer('serial')->nullable();
            $table->tinyInteger('open_new_tab')->default(1);
            $table->text('redirect_link')->nullable();
            $table->string('heading_text')->nullable();
            $table->string('body_text')->nullable();
            $table->string('heading_text_color')->nullable();
            $table->string('body_text_color')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};
