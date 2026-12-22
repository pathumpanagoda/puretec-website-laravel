<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('free_services', function (Blueprint $table) {
            $table->text('downloadUrl')->nullable()->after('imageUrl');
            $table->text('downloadFile')->nullable()->after('downloadUrl');
            $table->string('downloadFileName', 255)->nullable()->after('downloadFile');
        });
    }

    public function down(): void
    {
        Schema::table('free_services', function (Blueprint $table) {
            $table->dropColumn(['downloadUrl', 'downloadFile', 'downloadFileName']);
        });
    }
};
