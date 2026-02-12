<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('home_page_banner', function (Blueprint $table) {
            $table->id();
            $table->string('main_banner_image')->nullable();
            $table->string('main_banner_image_webp')->nullable();
            $table->string('mobile_banner_image')->nullable();
            $table->string('mobile_banner_image_webp')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('home_page_banner');
    }
};
