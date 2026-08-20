<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ------------------------------------------------------------
     * MODIFIED from Laravel's default migration.
     *
     * Normally this file does Schema::create('users', ...) to build
     * the users table from scratch. But our `users` table already
     * exists (created by hand in Phase 0's sm_uniplan_schema.sql)
     * with id, name, email, password, created_at, updated_at.
     *
     * So instead we use Schema::table() to ALTER the existing table,
     * adding only the two columns Laravel's built-in auth (and
     * Breeze's views) expect that we don't already have:
     *   - email_verified_at (used for email verification features)
     *   - remember_token     (used for the "remember me" checkbox)
     *
     * Schema::hasColumn() guards make this safe to re-run without
     * erroring if the columns somehow already exist.
     * ------------------------------------------------------------
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'remember_token')) {
                $table->rememberToken()->after('password');
            }
        });

        // These two tables don't exist yet in sm_uniplan, so they're
        // created fresh exactly like Laravel normally would.
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migration. We only drop what THIS migration added -
     * not the whole users table, since that would wipe real data
     * that existed before Laravel was ever involved.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'remember_token')) {
                $table->dropColumn('remember_token');
            }
            if (Schema::hasColumn('users', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }
        });

        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
    }
};