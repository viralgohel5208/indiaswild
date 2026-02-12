<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::table('schedule', function (Blueprint $table) {
            $table->string('mobile_banner')->after('main_banner')->nullable();
        });
    }

    public function down(): void {
        Schema::table('schedule', function (Blueprint $table) {
            $table->dropColumn('mobile_banner');
        });
    }
};
