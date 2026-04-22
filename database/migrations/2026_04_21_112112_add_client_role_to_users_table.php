<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute 'client' aux valeurs autorisées du champ 'role'.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'agent', 'particulier', 'client') NOT NULL DEFAULT 'particulier'");
    }

    /**
     * Retire 'client' des valeurs autorisées (rollback).
     */
    public function down(): void
    {
        // Mettre à jour d'abord les utilisateurs 'client' avant de retirer la valeur
        DB::table('users')->where('role', 'client')->update(['role' => 'particulier']);
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'agent', 'particulier') NOT NULL DEFAULT 'particulier'");
    }
};
