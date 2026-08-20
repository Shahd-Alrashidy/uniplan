<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same guarded pattern as subjects/tasks - table already exists
     * from Phase 0, so this is a no-op unless run against a fresh
     * database with no Phase 0 SQL applied yet.
     */
    public function up(): void
    {
        if (Schema::hasTable('study_sessions')) {
            return;
        }

        Schema::create('study_sessions', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('subject_id');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->integer('duration')->comment('duration in minutes');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('subject_id')->references('id')->on('subjects')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_sessions');
    }
};
