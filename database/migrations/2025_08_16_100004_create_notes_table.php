<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same guarded pattern as subjects/tasks/study_sessions. The
     * `summary` column stays empty for now - Phase 7's AI Notes
     * Summarizer is what actually fills it in later.
     */
    public function up(): void
    {
        if (Schema::hasTable('notes')) {
            return;
        }

        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('subject_id');
            $table->string('title', 150);
            $table->text('content')->comment('original lecture content pasted by student');
            $table->text('summary')->nullable()->comment('AI-generated structured summary, filled in during Phase 7');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('subject_id')->references('id')->on('subjects')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
