<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ------------------------------------------------------------
     * Just like the users migration in Phase 4, the `subjects`
     * table already exists (built by hand in Phase 0's
     * sm_uniplan_schema.sql). We don't want to recreate it - we
     * just want Laravel's migration history to KNOW about it, so
     * this file documents the schema and exits immediately if the
     * table is already there.
     *
     * If you ever set up this project on a brand new database
     * (no Phase 0 SQL run yet), this migration will create the
     * table from scratch instead - matching the exact structure
     * from Phase 0 (integer, not bigint, to match users.id).
     * ------------------------------------------------------------
     */
    public function up(): void
    {
        if (Schema::hasTable('subjects')) {
            return;
        }

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id'); // matches users.id (regular INT from Phase 0)
            $table->string('name', 150);
            $table->string('code', 30)->nullable();
            $table->string('instructor', 100)->nullable();
            $table->text('description')->nullable();
            $table->date('exam_date')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
