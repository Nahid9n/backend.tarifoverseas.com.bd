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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_type_id');
            $table->string('name');
            $table->string('slug');
            $table->string('serial')->nullable();
            $table->text('image')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('long_description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->integer('add_user_id')->nullable();
            $table->integer('update_user_id')->nullable();
            $table->timestamps();
            $table->foreign('service_type_id')
                ->references('id')
                ->on('service_types')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
