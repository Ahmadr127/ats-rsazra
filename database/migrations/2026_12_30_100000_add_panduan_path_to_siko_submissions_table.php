<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siko_submissions', function (Blueprint $table) {
            $table->string('panduan_path')->nullable()->after('catatan');
        });
    }

    public function down(): void
    {
        Schema::table('siko_submissions', function (Blueprint $table) {
            $table->dropColumn('panduan_path');
        });
    }
};
