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
        Schema::create('siko_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('token')->unique();
            $table->text('link_1')->nullable();
            $table->text('link_2')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->json('proof_paths_1')->nullable();
            $table->json('proof_paths_2')->nullable();
            $table->timestamp('proof_uploaded_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siko_submissions');
    }
};
