<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change users.plan to VARCHAR
        DB::statement('ALTER TABLE users MODIFY COLUMN plan VARCHAR(255) NOT NULL DEFAULT "gratuit"');
        
        // Change payments.plan to VARCHAR
        DB::statement('ALTER TABLE payments MODIFY COLUMN plan VARCHAR(255) NOT NULL DEFAULT "gratuit"');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to ENUM (Warning: This may cause data loss if there are plans other than the original ones)
        DB::statement("ALTER TABLE users MODIFY COLUMN plan ENUM('gratuit', 'starter', 'pro', 'agence') NOT NULL DEFAULT 'gratuit'");
        DB::statement("ALTER TABLE payments MODIFY COLUMN plan ENUM('gratuit', 'starter', 'pro', 'agence') NOT NULL DEFAULT 'gratuit'");
    }
};
