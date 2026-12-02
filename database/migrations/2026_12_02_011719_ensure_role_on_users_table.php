<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'email')) {
                $table->string('email')->unique()->after('name');
            }

            if (!Schema::hasColumn('users', 'password')) {
                $table->string('password')->after('email');
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)
                    ->default('cliente')
                    ->comment('admin|vendedor|cliente')
                    ->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};