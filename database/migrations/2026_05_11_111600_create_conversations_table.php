<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            // The accepted skill_request that enabled this chat
            $table->foreignId('skill_request_id')->constrained('skill_requests')->onDelete('cascade');
            $table->foreignId('user_one_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('user_two_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // prevent duplicate conversations for the same swap
            $table->unique('skill_request_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
