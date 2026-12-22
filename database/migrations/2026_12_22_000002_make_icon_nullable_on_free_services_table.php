<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('free_services', function (Blueprint $table) {
            $table->string('icon', 10)->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('free_services', function (Blueprint $table) {
            $table->string('icon', 10)->nullable(false)->default('⚡')->change();
        });
    }
};
