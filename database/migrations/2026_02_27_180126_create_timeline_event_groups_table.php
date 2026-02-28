<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('timeline_event_groups', function (Blueprint $table) {
            $table  ->uuid('id');
            $table  ->primary('id');

            $table  ->uuid('track_id');
            $table  ->uuid('parent_id')->nullable();

            $table  ->string('name');
            $table  ->string('color');
            $table  ->timestamps();

            $table  ->foreign('track_id')
                    ->references('id')
                    ->on('timeline_tracks')
                    ->cascadeOnDelete();
        });

        // Add self-referencing FK AFTER table fully exists or it causes error
        Schema::table('timeline_event_groups', function (Blueprint $table) {
            $table  ->foreign('parent_id')
                    ->references('id')
                    ->on('timeline_event_groups')
                    ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timeline_event_groups');
    }
};