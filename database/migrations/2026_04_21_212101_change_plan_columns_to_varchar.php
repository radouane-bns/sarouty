<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // Change users.plan to VARCHAR
            DB::statement('ALTER TABLE users MODIFY COLUMN plan VARCHAR(255) NOT NULL DEFAULT "gratuit"');
            // Change payments.plan to VARCHAR
            DB::statement('ALTER TABLE payments MODIFY COLUMN plan VARCHAR(255) NOT NULL DEFAULT "gratuit"');
        }
        // SQLite: colonnes déjà en VARCHAR natif – rien à faire
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN plan ENUM('gratuit', 'starter', 'pro', 'agence') NOT NULL DEFAULT 'gratuit'");
            DB::statement("ALTER TABLE payments MODIFY COLUMN plan ENUM('gratuit', 'starter', 'pro', 'agence') NOT NULL DEFAULT 'gratuit'");
        }
    }
};
