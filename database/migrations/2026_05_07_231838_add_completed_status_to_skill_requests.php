<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
{
    // For MySQL — if your status column is an ENUM:
    DB::statement("ALTER TABLE skill_requests MODIFY COLUMN status ENUM('pending','accepted','rejected','completed') DEFAULT 'pending'");

    // For SQLite (your current setup) — status is already a plain string, so no change needed.
}

public function down(): void
{
    DB::statement("ALTER TABLE skill_requests MODIFY COLUMN status ENUM('pending','accepted','rejected') DEFAULT 'pending'");
}
};
