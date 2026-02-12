<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::create('schedule_page_content', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('main_heading')->nullable();
            $table->string('page_title')->nullable();
            $table->longText('meta_tag')->nullable();
            $table->longText('meta_description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('schedule_page_content');
    }
};
