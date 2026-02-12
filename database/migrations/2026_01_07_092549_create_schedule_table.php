<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::create('schedule', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('main_heading')->nullable();
            $table->string('slug')->nullable();
            $table->string('schedule_status')->nullable();
            $table->string('schedule_tag')->nullable();
            $table->string('schedule_city')->nullable();
            $table->string('schedule_date')->nullable();
            $table->string('schedule_time')->nullable();
            $table->string('duration')->nullable();
            $table->string('cost')->nullable();
            $table->string('meeting_point')->nullable();
            $table->string('list_image')->nullable();
            $table->string('main_banner')->nullable();
            $table->longText('main_description')->nullable();
            $table->string('section_one_img')->nullable();
            $table->longText('section_one_left_content')->nullable();
            $table->longText('section_one_right_content')->nullable();
            $table->string('section_two_img')->nullable();
            $table->longText('section_two_content')->nullable();
            $table->longText('map_iframe')->nullable();
            $table->string('page_title')->nullable();
            $table->longText('meta_tag')->nullable();
            $table->longText('meta_description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('schedule');
    }
};
