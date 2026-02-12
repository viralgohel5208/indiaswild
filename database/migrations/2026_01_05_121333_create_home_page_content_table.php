<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::create('home_page_content', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('photowalks_heading')->nullable();
            $table->string('video_heading')->nullable();
            $table->string('video_file')->nullable();
            $table->longText('about_one')->nullable();
            $table->longText('about_two')->nullable();
            $table->string('page_title')->nullable();
            $table->longText('meta_tag')->nullable();
            $table->longText('meta_description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('home_page_content');
    }
};
