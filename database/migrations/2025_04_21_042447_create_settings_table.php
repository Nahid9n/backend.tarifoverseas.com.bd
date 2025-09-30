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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('website_name')->nullable();
            $table->string('website_title')->nullable();
            $table->text('logo')->nullable();
            $table->text('icon')->nullable();
            $table->text('office_hour')->nullable();
            $table->string('header_phone')->nullable();
            $table->string('footer_phone')->nullable();
            $table->string('email')->nullable();
            $table->string('whatsApp')->nullable();
            $table->text('messenger')->nullable();
            $table->text('facebook')->nullable();
            $table->text('youtube')->nullable();
            $table->text('linkedIn')->nullable();
            $table->text('tiktok')->nullable();
            $table->text('twitter')->nullable();
            $table->text('instagram')->nullable();
            $table->text('address')->nullable();
            $table->text('meta_title')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_author')->nullable();
            $table->text('map')->nullable();
            $table->string('working_type')->nullable();
            $table->string('visa_processing')->nullable();
            $table->string('project_complete')->nullable();
            $table->string('visa_consulting')->nullable();
            $table->string('happy_client')->nullable();
            $table->string('win_awards')->nullable();
            $table->text('footer_copyright')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
